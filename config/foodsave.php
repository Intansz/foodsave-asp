<?php

return [
    // Tarif komisi FoodSave (persen) dari subtotal pesanan selesai.
    'commission_rate' => 5.00,

    // Tanggal jatuh tempo tagihan di bulan berikutnya. Mulai tanggal ini tagihan dianggap terlambat.
    'due_day' => 7,

    // Rekening tujuan transfer service fee. CONTOH: ganti dengan rekening FoodSave asli dari Mila.
    'bank' => [
        'nama' => 'BRI',
        'rekening' => '1234567890',
        'atas_nama' => 'FoodSave (contoh)',
    ],
];
