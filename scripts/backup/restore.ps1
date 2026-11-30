<#
.SYNOPSIS
    Memulihkan backup FoodSave (.sql.gz atau .sql) ke database TUJUAN yang terpisah.

.DESCRIPTION
    Dipakai untuk uji restore dan simulasi insiden P15 ("database hilang, pulihkan dalam 15 menit").
    - Default memulihkan backup TERBARU ke database baru 'foodsave_restore', BUKAN ke foodsave_asp.
    - Menolak menimpa database yang sudah ada, kecuali diberi -Recreate (database tujuan dihapus lalu dibuat ulang).
    - Menolak memulihkan ke database aplikasi (foodsave_asp), kecuali diberi -AllowLiveDatabase.
    - Setelah selesai, menampilkan durasi dan jumlah baris per tabel sebagai bukti.

.EXAMPLE
    powershell -NoProfile -File scripts\backup\restore.ps1
.EXAMPLE
    powershell -NoProfile -File scripts\backup\restore.ps1 -BackupFile C:\xampp\foodsave-backups\foodsave_asp_2026-11-30_230000.sql.gz -TargetDatabase foodsave_restore -Recreate
#>
param(
    [string]$BackupFile,
    [string]$TargetDatabase = 'foodsave_restore',
    [string]$BackupDir      = 'C:\xampp\foodsave-backups',
    [string]$ConfigFile     = (Join-Path $PSScriptRoot 'my.cnf'),
    [string]$MysqlBin       = 'C:\xampp\mysql\bin',
    [string]$LiveDatabase   = 'foodsave_asp',
    [switch]$Recreate,
    [switch]$AllowLiveDatabase
)

$ErrorActionPreference = 'Stop'
$tempSql  = $null
$exitCode = 1

try {
    $mysql = Join-Path $MysqlBin 'mysql.exe'
    if (-not (Test-Path $mysql))      { throw "mysql tidak ditemukan di $mysql (atur -MysqlBin)." }
    if (-not (Test-Path $ConfigFile)) { throw "Berkas konfigurasi $ConfigFile belum ada. Salin my.cnf.example menjadi my.cnf." }
    $ConfigFile = (Resolve-Path $ConfigFile).Path

    if ($TargetDatabase -notmatch '^[A-Za-z0-9_]+$') { throw "Nama database tujuan tidak valid: $TargetDatabase" }
    if ($TargetDatabase -eq $LiveDatabase -and -not $AllowLiveDatabase) {
        throw "Menolak memulihkan ke database aplikasi '$LiveDatabase'. Pakai database lain, atau -AllowLiveDatabase jika memang disengaja."
    }

    # Tentukan berkas backup (default: yang terbaru).
    if (-not $BackupFile) {
        $latest = Get-ChildItem -Path $BackupDir -Filter '*.sql.gz' -ErrorAction SilentlyContinue |
            Sort-Object LastWriteTime -Descending | Select-Object -First 1
        if (-not $latest) { throw "Tidak ada berkas backup di $BackupDir. Jalankan backup.ps1 dulu." }
        $BackupFile = $latest.FullName
    }
    if (-not (Test-Path $BackupFile)) { throw "Berkas backup tidak ditemukan: $BackupFile" }
    $BackupFile = (Resolve-Path $BackupFile).Path

    $started = Get-Date
    Write-Host "Berkas backup : $BackupFile"
    Write-Host "Database tujuan: $TargetDatabase"

    # Cek apakah database tujuan sudah ada.
    $exists = & $mysql "--defaults-extra-file=$ConfigFile" -N -B -e "SHOW DATABASES LIKE '$TargetDatabase'"
    if ($LASTEXITCODE -ne 0) { throw 'Tidak bisa terhubung ke MySQL. Periksa MySQL sudah menyala dan isi my.cnf.' }
    if ($exists) {
        if (-not $Recreate) { throw "Database '$TargetDatabase' sudah ada. Tambahkan -Recreate untuk menghapus dan membuatnya ulang." }
        & $mysql "--defaults-extra-file=$ConfigFile" -e "DROP DATABASE ``$TargetDatabase``"
        if ($LASTEXITCODE -ne 0) { throw "Gagal menghapus database $TargetDatabase." }
    }
    & $mysql "--defaults-extra-file=$ConfigFile" -e "CREATE DATABASE ``$TargetDatabase`` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
    if ($LASTEXITCODE -ne 0) { throw "Gagal membuat database $TargetDatabase." }

    # Ekstrak .gz ke berkas sementara.
    $sqlPath = $BackupFile
    if ($BackupFile.EndsWith('.gz')) {
        # Berkas sementara ditaruh di folder backup (path tanpa spasi, aman untuk perintah 'source').
        $tempSql = Join-Path (Split-Path $BackupFile -Parent) ("_restore_tmp_{0}.sql" -f [guid]::NewGuid().ToString('N'))
        $in  = [System.IO.File]::OpenRead($BackupFile)
        $gz  = New-Object System.IO.Compression.GZipStream($in, [System.IO.Compression.CompressionMode]::Decompress)
        $out = [System.IO.File]::Create($tempSql)
        try { $gz.CopyTo($out) } finally { $out.Dispose(); $gz.Dispose(); $in.Dispose() }
        $sqlPath = $tempSql
    }

    # Impor lewat perintah 'source' milik mysql (tanpa redirection PowerShell).
    $sourcePath = $sqlPath -replace '\\', '/'
    & $mysql "--defaults-extra-file=$ConfigFile" --default-character-set=utf8mb4 $TargetDatabase -e "source $sourcePath"
    if ($LASTEXITCODE -ne 0) { throw "Impor gagal (exit code $LASTEXITCODE)." }

    $seconds = [math]::Round(((Get-Date) - $started).TotalSeconds, 1)
    Write-Host ''
    Write-Host "RESTORE BERHASIL dalam $seconds detik. Jumlah baris per tabel:"

    # Bukti: jumlah baris setiap tabel (dan view) di database hasil restore.
    $tables = & $mysql "--defaults-extra-file=$ConfigFile" -N -B -e "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = '$TargetDatabase' ORDER BY TABLE_TYPE, TABLE_NAME"
    $parts = foreach ($t in $tables) { "SELECT '$t' AS tabel, COUNT(*) AS jumlah FROM ``$t``" }
    & $mysql "--defaults-extra-file=$ConfigFile" -t $TargetDatabase -e (($parts -join ' UNION ALL ') + ';')
    $exitCode = 0
}
catch {
    Write-Host "RESTORE GAGAL: $($_.Exception.Message)" -ForegroundColor Red
}
finally {
    if ($tempSql -and (Test-Path $tempSql)) { Remove-Item $tempSql -ErrorAction SilentlyContinue }
}
exit $exitCode
