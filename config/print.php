<?php

return [

    /*--------------------------------------------------------------------------
    | Ukuran kertas & formulir
    |--------------------------------------------------------------------------
    |
    | paper_size  : ukuran kertas yang dipakai cetak (A4 = 210×297 mm)
    | form_size   : ukuran formulir fisik "Bukti Uang Masuk/Keluar" (210×105 mm)
    | form_origin : posisi kiri-atas formulir di atas kertas A4 (mm dari kiri/atas kertas)
    |               - portrait  : form 105×210 (diputar 90°) di tengah A4 portrait
    |                 origin x = (210-105)/2 = 52.5, origin y = (297-210)/2 = 43.5
    |               - universal : form 210×105 di kiri-atas A4 landscape
    |                 origin (0, 0)
    |               - custom    : cetak langsung ke ukuran form (driver custom size)
    |
    */
    'paper_size' => [
        'width' => 210,
        'height' => 297,
    ],
    'form_size' => [
        'width' => 210,
        'height' => 105,
    ],
    'form_origin' => [
        'portrait' => ['x' => 52.5, 'y' => 43.5],
        'universal' => ['x' => 0, 'y' => 0],
        'custom' => ['x' => 0, 'y' => 0],
    ],

    'default_slot' => 'menyetujui',
    'default_size' => 15,

    /*
    |--------------------------------------------------------------------------
    | Label nama di bawah QR Code
    |--------------------------------------------------------------------------
    |
    | Menampilkan nama penyetuju (approver) dalam huruf kecil di bawah QR.
    | font_size   : ukuran huruf (pt)
    | offset_y    : jarak dari bawah QR (mm), 0 = menempel
    | overlap_mm  : tarik nama sedikit ke dalam margin putih QR agar gap terlihat tipis
    | safe_bottom : sisa ruang aman di bawah nama (mm) supaya tidak terpotong printer
    |               Jika tidak cukup, tinggi QR otomatis dikecilkan (tetap sentris).
    |
    */
    'label' => [
        'enabled' => true,
        'font_size' => 6.0,
        'offset_y' => 0.0,
        'overlap_mm' => 0.8,
        'safe_bottom_mm' => 3.0,
        'min_qr_mm' => 10.0,
    ],

    /*
    |--------------------------------------------------------------------------
    | Preset posisi QR (relatif terhadap formulir, bukan kertas)
    |--------------------------------------------------------------------------
    |
    | x dan y adalah titik kiri atas QR dalam milimeter dari sudut kiri atas FORMULIR.
    | Gunakan mode kalibrasi (cetak ke kertas kosong) untuk menyamakan dengan printer.
    | Nilai ini berdasarkan orientasi LANDSCAPE formulir (lebar 210, tinggi 105).
    |
    */
    'presets' => [
        'menerima' => [
            'label' => 'Yang Menerima',
            'x' => 18,
            'y' => 87,
        ],
        'menyetujui' => [
            'label' => 'Menyetujui',
            'x' => 53,
            'y' => 87,
        ],
        'mengetahui_1' => [
            'label' => 'Mengetahui 1',
            'x' => 88,
            'y' => 87,
        ],
        'mengetahui_2' => [
            'label' => 'Mengetahui 2',
            'x' => 127,
            'y' => 87,
        ],
        'menyerahkan' => [
            'label' => 'Yang Menyerahkan',
            'x' => 168,
            'y' => 91,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Batas maksimum posisi X / Y per mode cetak (relatif terhadap formulir)
    |--------------------------------------------------------------------------
    */
    'mode_limits' => [
        'portrait' => [
            'x' => 210,
            'y' => 105,
        ],
        'universal' => [
            'x' => 210,
            'y' => 105,
        ],
        'custom' => [
            'x' => 210,
            'y' => 105,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Mode cetak
    |--------------------------------------------------------------------------
    |
    | 'universal' : PDF A4 landscape (297×210 mm).
    |               Formulir 210×105 mm di kiri-atas A4 landscape.
    |               PAPIL: Memuat kertas LANDSCAPE (samping/kiri-ke-kanan).
    |
    | 'custom'    : PDF ukuran form 210×105 mm, cetak langsung ke custom size di driver printer.
    |               PAPIL: Memuat kertas LANDSCAPE, ukuran 21×10,5 cm.
    |
    | 'portrait'  : PDF A4 portrait (210×297 mm).
    |               Formulir 105×210 mm (diputar 90°) di tengah A4 portrait.
    |               PAPIL: Memuat kertas PORTRAIT (tegak/atas-ke-bawah).
    |
    */
    'mode' => 'portrait',

];
