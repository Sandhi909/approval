<?php

namespace Database\Seeders;

use App\Models\PrinterProfile;
use App\Models\QrTemplate;
use Illuminate\Database\Seeder;

class QrTemplateAndPrinterProfileSeeder extends Seeder
{
    public function run(): void
    {
        // Default QR Template
        QrTemplate::updateOrCreate(
            ['name' => 'default'],
            [
                'label' => 'Template Default',
                'is_active' => true,
                'form_size' => ['width' => 210, 'height' => 105],
                'qr_size' => ['width' => 15, 'height' => 15],
                'background_image' => 'images/form-keluar-masuk.jpg',
                'positions' => [
                    'menerima' => ['x' => 18, 'y' => 87],
                    'menyetujui' => ['x' => 53, 'y' => 87],
                    'mengetahui_1' => ['x' => 88, 'y' => 87],
                    'mengetahui_2' => ['x' => 127, 'y' => 87],
                    'menyerahkan' => ['x' => 168, 'y' => 91],
                ],
                'notes' => 'Template default untuk formulir Bukti Uang Masuk/Keluar 210×105 mm',
            ]
        );

        // Default Printer Profile
        PrinterProfile::updateOrCreate(
            ['name' => 'default'],
            [
                'label' => 'Default A4 Overlay',
                'paper_size' => 'A4',
                'offset' => ['x' => 0, 'y' => 0],
                'scale' => 1.0,
                'print_method' => 'overlay',
                'a4_form_position' => [
                    'x' => 0,
                    'y' => 0,
                    'rotation' => 0,
                ],
                'is_default' => true,
                'notes' => 'Profil default untuk cetak overlay di A4',
            ]
        );

        // Epson L3110 Profile
        PrinterProfile::updateOrCreate(
            ['name' => 'epson-l3110'],
            [
                'label' => 'Epson L3110',
                'paper_size' => 'A4',
                'offset' => ['x' => 0, 'y' => 0],
                'scale' => 1.0,
                'print_method' => 'overlay',
                'a4_form_position' => [
                    'x' => 0,
                    'y' => 0,
                    'rotation' => 0,
                ],
                'is_default' => false,
                'notes' => 'Profil kalibrasi untuk Epson L3110',
            ]
        );
    }
}
