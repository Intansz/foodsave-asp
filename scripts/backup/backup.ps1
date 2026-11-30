<#
.SYNOPSIS
    Backup database FoodSave (mysqldump) ke berkas .sql.gz berstempel waktu.

.DESCRIPTION
    - Kredensial dibaca dari berkas konfigurasi (default: scripts/backup/my.cnf), tidak ditulis di skrip.
    - mysqldump memakai --single-transaction sehingga backup konsisten tanpa mengunci tabel (InnoDB).
    - Hasil ditulis lewat --result-file (bukan redirection PowerShell, yang bisa merusak encoding).
    - Berkas dikompres gzip, dicek kelengkapannya, lalu hanya N salinan terbaru yang disimpan.
    - Setiap eksekusi dicatat di <BackupDir>/backup.log. Exit code 0 = berhasil, 1 = gagal.

.EXAMPLE
    powershell -NoProfile -File scripts\backup\backup.ps1
.EXAMPLE
    powershell -NoProfile -File scripts\backup\backup.ps1 -BackupDir D:\backup-foodsave -Keep 14
#>
param(
    [string]$Database   = 'foodsave_asp',
    [string]$BackupDir  = 'C:\xampp\foodsave-backups',   # di LUAR htdocs supaya tidak bisa diunduh lewat Apache
    [string]$ConfigFile = (Join-Path $PSScriptRoot 'my.cnf'),
    [string]$MysqlBin   = 'C:\xampp\mysql\bin',
    [int]$Keep          = 7
)

$ErrorActionPreference = 'Stop'

function Write-Log([string]$Message) {
    $line = '{0}  {1}' -f (Get-Date -Format 'yyyy-MM-dd HH:mm:ss'), $Message
    Write-Host $line
    Add-Content -Path $script:LogFile -Value $line
}

New-Item -ItemType Directory -Force -Path $BackupDir | Out-Null
$BackupDir = (Resolve-Path $BackupDir).Path
$script:LogFile = Join-Path $BackupDir 'backup.log'

$sqlFile = $null
try {
    $mysqldump = Join-Path $MysqlBin 'mysqldump.exe'
    if (-not (Test-Path $mysqldump))  { throw "mysqldump tidak ditemukan di $mysqldump (atur -MysqlBin)." }
    if (-not (Test-Path $ConfigFile)) { throw "Berkas konfigurasi $ConfigFile belum ada. Salin my.cnf.example menjadi my.cnf." }
    $ConfigFile = (Resolve-Path $ConfigFile).Path

    $stamp   = Get-Date -Format 'yyyy-MM-dd_HHmmss'
    $sqlFile = Join-Path $BackupDir ("{0}_{1}.sql" -f $Database, $stamp)
    $gzFile  = "$sqlFile.gz"

    Write-Log "MULAI backup $Database -> $gzFile"
    $started = Get-Date

    # --defaults-extra-file WAJIB menjadi argumen pertama.
    & $mysqldump "--defaults-extra-file=$ConfigFile" `
        --single-transaction --routines --triggers --events --hex-blob `
        --default-character-set=utf8mb4 `
        "--result-file=$sqlFile" $Database
    if ($LASTEXITCODE -ne 0) { throw "mysqldump gagal (exit code $LASTEXITCODE). Periksa MySQL sudah menyala dan isi my.cnf." }

    # Cek kelengkapan: mysqldump menulis baris '-- Dump completed' di akhir berkas yang utuh.
    $tail = Get-Content -Path $sqlFile -Tail 3
    if (-not ($tail -match 'Dump completed')) { throw 'Berkas dump tidak lengkap (penanda "Dump completed" tidak ada).' }

    # Kompres gzip.
    $in  = [System.IO.File]::OpenRead($sqlFile)
    $out = [System.IO.File]::Create($gzFile)
    $gz  = New-Object System.IO.Compression.GZipStream($out, [System.IO.Compression.CompressionMode]::Compress)
    try { $in.CopyTo($gz) } finally { $gz.Dispose(); $out.Dispose(); $in.Dispose() }
    Remove-Item $sqlFile
    $sqlFile = $null

    $sizeKb  = [math]::Round((Get-Item $gzFile).Length / 1KB, 1)
    $seconds = [math]::Round(((Get-Date) - $started).TotalSeconds, 1)
    Write-Log "SELESAI $([System.IO.Path]::GetFileName($gzFile)) ($sizeKb KB, $seconds detik)"

    # Rotasi: simpan hanya $Keep salinan terbaru.
    $old = Get-ChildItem -Path $BackupDir -Filter "${Database}_*.sql.gz" |
        Sort-Object LastWriteTime -Descending | Select-Object -Skip $Keep
    foreach ($f in $old) {
        Remove-Item $f.FullName
        Write-Log "HAPUS salinan lama $($f.Name)"
    }
    exit 0
}
catch {
    if ($sqlFile -and (Test-Path $sqlFile)) { Remove-Item $sqlFile -ErrorAction SilentlyContinue }
    Write-Log "GAGAL $($_.Exception.Message)"
    exit 1
}
