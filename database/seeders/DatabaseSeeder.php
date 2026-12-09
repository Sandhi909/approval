<?php

namespace Database\Seeders;

use App\Enums\ApprovalStatus;
use App\Models\ApprovalAttachment;
use App\Models\ApprovalLog;
use App\Models\ApprovalRequest;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\DocumentCategory;
use App\Models\Position;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\ApprovalService;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    private array $users = [];

    private array $categories = [];

    /**
     * Seed production-safe master data by default. Demo transactions,
     * attachments, and demo users only run when SEED_DEMO_DATA=true.
     */
    public function run(): void
    {
        if (filter_var(env('SEED_DEMO_DATA', false), FILTER_VALIDATE_BOOLEAN)) {
            $this->seedDemoData();

            return;
        }

        $this->seedProductionData();
    }

    private function seedProductionData(): void
    {
        $this->call(QrTemplateAndPrinterProfileSeeder::class);

        $this->seedSettings(demo: false);
        $roles = $this->seedRoles();
        $this->seedDepartments();
        $this->seedPositions();
        $this->seedCategories();
        $this->seedAdmin($roles);

        $this->command?->info('Seed data master selesai. Admin: '.$this->adminEmail());
        $this->command?->line('Data demo tidak dibuat. Untuk data demo, jalankan: SEED_DEMO_DATA=true php artisan db:seed');
    }

    private function seedDemoData(): void
    {
        $this->call(QrTemplateAndPrinterProfileSeeder::class);

        Storage::disk('local')->deleteDirectory('approval-attachments');

        $this->seedSettings(demo: true);
        $roles = $this->seedRoles();
        $departments = $this->seedDepartments();
        $positions = $this->seedPositions();
        $this->seedUsers($roles, $departments, $positions);
        $this->seedCategories();

        $this->seedRequests(app(ApprovalService::class), app(AuditService::class));

        $this->markOldNotificationsAsRead();

        AuditLog::query()->updateOrCreate(
            ['description' => 'Memperbarui identitas organisasi dan pengaturan dokumen.'],
            [
                'user_id' => $this->users['admin']->id,
                'action' => 'settings_updated',
                'module' => 'settings',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder',
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(6),
            ]
        );
    }

    private function seedSettings(bool $demo): void
    {
        $organization = $demo
            ? [
                'name' => 'PT Nusantara Cakrawala',
                'short_name' => 'Nusantara',
                'address' => 'Jl. Jenderal Sudirman Kav. 52-53, Jakarta Selatan 12190',
                'email' => 'corporate@nusantara.co.id',
                'phone' => '+62 21 5140 2200',
            ]
            : [
                'name' => (string) env('ORGANIZATION_NAME', 'Nama Organisasi'),
                'short_name' => (string) env('ORGANIZATION_SHORT_NAME', 'Organisasi'),
                'address' => (string) env('ORGANIZATION_ADDRESS', ''),
                'email' => (string) env('ORGANIZATION_EMAIL', ''),
                'phone' => (string) env('ORGANIZATION_PHONE', ''),
            ];

        Setting::put('organization_name', $organization['name'], 'organization');
        Setting::put('organization_short_name', $organization['short_name'], 'organization');
        Setting::put('organization_address', $organization['address'], 'organization');
        Setting::put('organization_email', $organization['email'], 'organization');
        Setting::put('organization_phone', $organization['phone'], 'organization');
        Setting::put('verification_note', 'Dokumen ini telah mendapatkan persetujuan melalui sistem SIAP.', 'organization');
        Setting::put('proof_disclaimer', 'Dokumen ini merupakan bukti persetujuan elektronik internal. QR Code berfungsi sebagai sarana verifikasi dan bukan merupakan tanda tangan elektronik tersertifikasi.', 'documents');
    }

    private function seedAdmin(array $roles): void
    {
        $email = $this->adminEmail();
        $password = (string) (env('ADMIN_PASSWORD') ?: 'password');

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => (string) env('ADMIN_NAME', 'Administrator'),
                'password' => Hash::make($password),
                'role_id' => $roles['admin']->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (! $admin->wasRecentlyCreated) {
            $admin->forceFill([
                'role_id' => $roles['admin']->id,
                'is_active' => true,
            ])->save();
        }

        if ($password === 'password') {
            $this->command?->warn('ADMIN_PASSWORD belum diatur. Segera ubah password admin setelah login pertama.');
        }
    }

    private function adminEmail(): string
    {
        return (string) env('ADMIN_EMAIL', 'admin@siap.id');
    }

    private function seedRoles(): array
    {
        return [
            'admin' => Role::updateOrCreate(
                ['slug' => 'admin'],
                [
                    'name' => 'Administrator',
                    'description' => 'Akses penuh untuk mengelola sistem, pengguna, dan seluruh data persetujuan.',
                    'permissions' => array_keys(Role::PERMISSIONS),
                    'is_system' => true,
                ]
            ),
            'requester' => Role::updateOrCreate(
                ['slug' => 'requester'],
                [
                    'name' => 'Requester',
                    'description' => 'Membuat dan memantau pengajuan persetujuan dokumen.',
                    'permissions' => [
                        'create-request',
                        'view-own-request',
                        'cancel-request',
                        'download-proof',
                    ],
                    'is_system' => true,
                ]
            ),
            'approver' => Role::updateOrCreate(
                ['slug' => 'approver'],
                [
                    'name' => 'Approver',
                    'description' => 'Memeriksa, menyetujui, atau menolak pengajuan yang ditujukan kepadanya.',
                    'permissions' => [
                        'view-assigned-request',
                        'approve-request',
                        'reject-request',
                        'download-proof',
                        'view-own-request',
                        'cancel-request',
                    ],
                    'is_system' => true,
                ]
            ),
        ];
    }

    private function seedDepartments(): array
    {
        $data = [
            ['name' => 'Direktorat Keuangan', 'code' => 'FIN', 'description' => 'Keuangan, akuntansi, dan pengendalian anggaran perusahaan.'],
            ['name' => 'Divisi Procurement', 'code' => 'PRC', 'description' => 'Pengadaan barang dan jasa serta pengelolaan vendor.'],
            ['name' => 'Divisi Human Capital', 'code' => 'HCM', 'description' => 'Pengembangan organisasi, talenta, dan administrasi karyawan.'],
            ['name' => 'Divisi Operasional', 'code' => 'OPS', 'description' => 'Operasional kantor dan fasilitas perusahaan.'],
            ['name' => 'Divisi Legal & Compliance', 'code' => 'LGL', 'description' => 'Perizinan, kontrak, dan kepatuhan perusahaan.'],
            ['name' => 'Divisi Teknologi Informasi', 'code' => 'ITD', 'description' => 'Infrastruktur teknologi dan transformasi digital.'],
            ['name' => 'Divisi Marketing & Communication', 'code' => 'MKT', 'description' => 'Pemasaran, komunikasi korporat, dan hubungan pelanggan.'],
        ];

        $departments = [];
        foreach ($data as $item) {
            $departments[$item['code']] = Department::updateOrCreate(
                ['code' => $item['code']],
                [...$item, 'is_active' => true]
            );
        }

        return $departments;
    }

    private function seedPositions(): array
    {
        $data = [
            ['name' => 'Direktur Utama', 'level' => 10],
            ['name' => 'Direktur Keuangan', 'level' => 9],
            ['name' => 'Legal Counsel', 'level' => 8],
            ['name' => 'Manager Procurement', 'level' => 7],
            ['name' => 'Head of Human Capital', 'level' => 7],
            ['name' => 'IT Manager', 'level' => 7],
            ['name' => 'Finance Manager', 'level' => 7],
            ['name' => 'Auditor Internal', 'level' => 5],
            ['name' => 'Staff Keuangan', 'level' => 2],
            ['name' => 'Staff Procurement', 'level' => 2],
            ['name' => 'Staff Human Capital', 'level' => 2],
            ['name' => 'Staff Marketing', 'level' => 2],
        ];

        $positions = [];
        foreach ($data as $item) {
            $positions[$item['name']] = Position::updateOrCreate(
                ['name' => $item['name']],
                [...$item, 'is_active' => true]
            );
        }

        return $positions;
    }

    private function seedUsers(array $roles, array $departments, array $positions): void
    {
        $data = [
            'admin' => ['Rangga Prasetyo', 'admin@siap.id', 'admin', 'ITD', 'IT Manager', '0812 1000 1100'],
            'dewi' => ['Dewi Lestari', 'dewi@siap.id', 'approver', 'FIN', 'Direktur Keuangan', '0812 2000 2201'],
            'bima' => ['Bima Saputra', 'bima@siap.id', 'approver', 'PRC', 'Manager Procurement', '0812 2000 2202'],
            'sandra' => ['Sandra Wijaya', 'sandra@siap.id', 'approver', 'LGL', 'Legal Counsel', '0812 2000 2203'],
            'alya' => ['Alya Putri', 'alya@siap.id', 'requester', 'FIN', 'Staff Keuangan', '0812 3000 3301'],
            'fajar' => ['Fajar Nugraha', 'fajar@siap.id', 'requester', 'PRC', 'Staff Procurement', '0812 3000 3302'],
            'nabila' => ['Nabila Rahma', 'nabila@siap.id', 'requester', 'HCM', 'Staff Human Capital', '0812 3000 3303'],
        ];

        foreach ($data as $key => [$name, $email, $role, $dept, $position, $phone]) {
            $this->users[$key] = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'role_id' => $roles[$role]->id,
                    'department_id' => $departments[$dept]->id,
                    'position_id' => $positions[$position]->id,
                    'phone' => $phone,
                    'is_active' => true,
                    'last_login_at' => now()->subHours(rand(1, 30)),
                ]
            );
        }
    }

    private function seedCategories(): void
    {
        $data = [
            ['Surat Permohonan', 'Permohonan resmi yang membutuhkan persetujuan pimpinan.'],
            ['Pengajuan Anggaran', 'Usulan anggaran untuk kegiatan, proyek, atau kebutuhan operasional.'],
            ['Pengajuan Pembelian', 'Permintaan pembelian barang atau perangkat pendukung operasional.'],
            ['Pengajuan Pembayaran', 'Permohonan pembayaran kepada vendor, mitra, atau pihak ketiga.'],
            ['Surat Tugas', 'Penugasan perjalanan dinas atau kegiatan representasi perusahaan.'],
            ['Pengajuan Kegiatan', 'Rencana pelaksanaan kegiatan internal maupun eksternal.'],
            ['Persetujuan Kerja Sama', 'Dokumen kerja sama dengan mitra, vendor, atau institusi lain.'],
            ['Dokumen Administrasi', 'Dokumen administratif yang memerlukan pengesahan pejabat berwenang.'],
            ['Lainnya', 'Pengajuan lain yang tidak masuk ke dalam kategori yang tersedia.'],
        ];

        foreach ($data as $index => [$name, $description]) {
            $this->categories[$name] = DocumentCategory::updateOrCreate(
                ['name' => $name],
                [
                    'slug' => Str::slug($name),
                    'description' => $description,
                    'is_active' => true,
                    'sort_order' => $index,
                ]
            );
        }
    }

    private function seedRequests(ApprovalService $service, AuditService $audit): void
    {
        if (ApprovalRequest::query()->exists()) {
            $this->command?->warn('Data pengajuan sudah ada. Seed demo dilewati agar tidak menduplikasi data.');

            return;
        }

        $requests = [
            ['Pengajuan Anggaran Pelatihan Kepemimpinan Q4 2026', 'alya', 'dewi', 'Pengajuan Anggaran', 48500000, 'FIN/PRG/2026/092', 'approved', 122, 3, 'normal', 'Kebutuhan pengembangan kapasitas manajerial bagi 24 karyawan pada level supervisor dan manager. Anggaran mencakup fasilitator, materi, akomodasi, serta konsumsi selama tiga hari pelaksanaan.'],
            ['Persetujuan Pembayaran Vendor Cloud Infrastructure', 'alya', 'dewi', 'Pengajuan Pembayaran', 72750000, 'FIN/PAY/2026/184', 'approved', 108, 2, 'high', 'Pembayaran invoice bulanan penyedia infrastruktur cloud untuk mendukung aplikasi inti perusahaan. Nilai telah diverifikasi oleh tim Finance sesuai kontrak dan berita acara penerimaan layanan.'],
            ['Pengadaan Laptop Tim Product Design', 'fajar', 'bima', 'Pengajuan Pembelian', 126000000, 'PRC/PO/2026/073', 'approved', 96, 4, 'normal', 'Pengadaan 7 unit laptop spesifikasi kreatif untuk kebutuhan tim Product Design. Perangkat lama telah melewati umur ekonomis dan tidak lagi mendukung perangkat lunak desain terbaru.'],
            ['Perpanjangan Kerja Sama Asuransi Kesehatan Karyawan', 'nabila', 'dewi', 'Persetujuan Kerja Sama', 215000000, 'HCM/AGR/2026/021', 'approved', 84, 3, 'high', 'Perpanjangan polis asuransi kesehatan karyawan dan keluarga untuk periode Januari sampai Desember 2027. Nilai kontrak mencakup manfaat rawat inap, rawat jalan, dan pemeriksaan berkala.'],
            ['Surat Tugas Kunjungan Kerja Regional Jakarta', 'nabila', 'sandra', 'Surat Tugas', null, 'HCM/ST/2026/118', 'approved', 71, 1, 'normal', 'Kunjungan kerja ke kantor regional Jakarta untuk koordinasi program pengembangan organisasi dan sinkronisasi kebijakan human capital kuartal IV.'],
            ['Pengajuan Anggaran Marketing Campaign Q1 2027', 'alya', 'dewi', 'Pengajuan Anggaran', 185000000, 'FIN/PRG/2026/101', 'approved', 63, 5, 'normal', 'Anggaran kampanye pemasaran digital dan aktivasi brand untuk kuartal pertama 2027. Rencana mencakup produksi konten, media placement, serta pengukuran performa kampanye.'],
            ['Persetujuan Pembayaran Jasa Konsultan Pajak', 'alya', 'dewi', 'Pengajuan Pembayaran', 34500000, 'FIN/PAY/2026/197', 'approved', 51, 2, 'normal', 'Pembayaran jasa konsultan pajak untuk pendampingan rekonsiliasi fiskal dan penyusunan dokumen perpajakan tahun buku 2026.'],
            ['Pengadaan Furnitur Ruang Rapat Lantai 8', 'fajar', 'bima', 'Pengajuan Pembelian', 57200000, 'PRC/PO/2026/088', 'approved', 43, 3, 'low', 'Pengadaan meja rapat modular, kursi ergonomis, dan storage untuk ruang rapat lantai 8. Pengadaan mengikuti hasil evaluasi kebutuhan fasilitas dan standar ergonomi kantor.'],
            ['Kerja Sama Layanan Katering Kantor', 'nabila', 'bima', 'Persetujuan Kerja Sama', 96000000, 'HCM/AGR/2026/029', 'approved', 34, 4, 'normal', 'Perjanjian layanan katering harian untuk kebutuhan rapat dan aktivitas kantor selama periode 12 bulan. Evaluasi vendor dilakukan berdasarkan kualitas, sertifikasi higienitas, dan harga.'],
            ['Pengajuan Anggaran Perjalanan Dinas Audit Internal', 'alya', 'dewi', 'Pengajuan Kegiatan', 28750000, 'FIN/PRG/2026/109', 'approved', 23, 2, 'low', 'Anggaran perjalanan dinas tim audit internal untuk pemeriksaan operasional cabang Surabaya dan Semarang. Estimasi mencakup transportasi, akomodasi, dan biaya harian.'],
            ['Persetujuan Pembayaran Jasa Audit Eksternal', 'alya', 'dewi', 'Pengajuan Pembayaran', 88000000, 'FIN/PAY/2026/211', 'revoked', 39, 3, 'normal', 'Pembayaran tahap akhir jasa audit eksternal atas laporan keuangan tahun buku 2025. Seluruh deliverable telah diterima sesuai ruang lingkup penugasan.'],
            ['Persetujuan Kontrak Tahunan Penyedia Keamanan', 'fajar', 'bima', 'Persetujuan Kerja Sama', 360000000, 'PRC/AGR/2026/041', 'pending', 2, null, 'high', 'Kontrak tahunan layanan keamanan fisik untuk area kantor pusat dan gudang operasional. Evaluasi vendor telah dilakukan dan saat ini menunggu persetujuan kontrak.'],
            ['Pengajuan Pembayaran Invoice Digital Agency', 'alya', 'dewi', 'Pengajuan Pembayaran', 45000000, 'FIN/PAY/2026/218', 'pending', 4, null, 'normal', 'Pembayaran termin kedua jasa digital agency untuk pengelolaan kanal komunikasi korporat periode November 2026. Invoice dan laporan aktivitas telah dilampirkan.'],
            ['Surat Tugas Workshop Arsitektur Data', 'nabila', 'sandra', 'Surat Tugas', null, 'HCM/ST/2026/124', 'pending', 1, null, 'normal', 'Penugasan dua perwakilan tim data untuk mengikuti workshop arsitektur data dan tata kelola informasi di Jakarta selama dua hari.'],
            ['Pengadaan Perangkat VR untuk Training', 'fajar', 'bima', 'Pengajuan Pembelian', 210000000, 'PRC/PO/2026/094', 'rejected', 58, 2, 'normal', 'Pengadaan perangkat virtual reality untuk mendukung modul pelatihan teknis. Usulan mencakup headset, aksesori, dan lisensi perangkat lunak pendukung.'],
            ['Pengajuan Sponsorship Community Event', 'nabila', 'dewi', 'Pengajuan Kegiatan', 75000000, 'HCM/PRG/2026/033', 'rejected', 46, 1, 'low', 'Sponsorship kegiatan komunitas profesional untuk meningkatkan employer branding perusahaan. Paket sponsorship mencakup booth, sesi talkshow, dan publikasi media.'],
            ['Pengajuan Anggaran Riset Pasar Produk Baru', 'alya', 'dewi', 'Pengajuan Anggaran', 95000000, 'FIN/PRG/2026/117', 'draft', null, null, 'normal', 'Rencana riset pasar untuk memvalidasi kebutuhan produk baru pada segmen enterprise. Anggaran mencakup riset kualitatif, kuantitatif, dan penyusunan laporan rekomendasi.'],
            ['Request for Proposal Implementasi ERP', 'fajar', 'bima', 'Dokumen Administrasi', null, 'PRC/RFP/2026/009', 'draft', null, null, 'normal', 'Penyusunan dokumen RFP untuk implementasi modul finance dan procurement pada platform ERP terpadu. Dokumen masih dalam tahap finalisasi ruang lingkup.'],
            ['Pengajuan Pembayaran Vendor Catering', 'alya', 'dewi', 'Pengajuan Pembayaran', 18500000, 'FIN/PAY/2026/203', 'cancelled', 66, null, 'normal', 'Pembayaran layanan katering untuk kegiatan internal. Pengajuan dibatalkan karena terjadi perubahan jadwal dan vendor telah sepakat untuk melakukan penagihan pada periode berikutnya.'],
            ['Pengadaan Monitor Ergonomis untuk Tim Engineering', 'fajar', 'bima', 'Pengajuan Pembelian', 89500000, 'PRC/PO/2026/102', 'pending', 5, null, 'normal', 'Pengadaan 25 unit monitor ergonomis untuk tim engineering. Spesifikasi telah disesuaikan dengan kebutuhan kerja dan hasil asesmen kesehatan okupasi.'],
        ];

        $rejectionReasons = [
            'Pengadaan Perangkat VR untuk Training' => 'Nilai investasi belum sebanding dengan frekuensi penggunaan yang diusulkan. Tim diminta mengevaluasi opsi penyewaan perangkat atau menggunakan fasilitas training partner sebelum mengajukan kembali.',
            'Pengajuan Sponsorship Community Event' => 'Kegiatan belum sejalan dengan prioritas kampanye kuartal IV dan indikator dampaknya belum terukur. Silakan ajukan kembali dengan rencana evaluasi yang lebih terukur.',
        ];

        foreach ($requests as $index => $row) {
            [$title, $requesterKey, $approverKey, $categoryName, $amount, $documentNumber, $status, $submittedDays, $decisionOffset, $priority, $description] = $row;

            $requester = $this->users[$requesterKey];
            $approver = $this->users[$approverKey];
            $submittedAt = $submittedDays ? now()->copy()->subDays($submittedDays)->setTime(rand(8, 15), rand(0, 59)) : null;
            $createdAt = $submittedAt ? $submittedAt->copy()->subHours(rand(2, 26)) : now()->copy()->subDays($index === 16 ? 1 : 2)->setTime(rand(9, 16), rand(0, 59));

            $approvalRequest = ApprovalRequest::create([
                'title' => $title,
                'requester_id' => $requester->id,
                'category_id' => $this->categories[$categoryName]->id,
                'approver_id' => $approver->id,
                'document_number' => $documentNumber,
                'document_date' => $createdAt->copy()->subDays(rand(1, 5)),
                'description' => $description,
                'amount' => $amount,
                'notes' => 'Seluruh dokumen pendukung telah dilampirkan untuk pemeriksaan.',
                'status' => ApprovalStatus::Draft->value,
                'priority' => $priority,
                'current_step' => 1,
                'total_steps' => 1,
            ]);

            $approvalRequest->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();
            $service->assignRequestNumber($approvalRequest);
            $approvalRequest->refresh();

            $this->attachDemoDocument($approvalRequest);

            $audit->record($requester, 'created', 'requests', 'Membuat pengajuan '.$approvalRequest->request_number.'.', $approvalRequest);

            if ($status !== 'draft' && $submittedAt) {
                $approvalRequest = $service->submit($approvalRequest, $requester, $submittedAt);

                $decisionAt = $decisionOffset !== null ? $submittedAt->copy()->addDays($decisionOffset)->setTime(rand(9, 16), rand(0, 59)) : null;

                if ($status === 'approved' && $decisionAt) {
                    $service->approve($approvalRequest, $approver, 'Disetujui setelah seluruh informasi dan dokumen pendukung diperiksa.', $decisionAt);
                } elseif ($status === 'rejected' && $decisionAt) {
                    $service->reject($approvalRequest, $approver, $rejectionReasons[$title], $decisionAt);
                } elseif ($status === 'cancelled') {
                    $service->cancel($approvalRequest, $requester, 'Pengajuan dibatalkan karena perubahan jadwal kegiatan.');
                    $approvalRequest->forceFill([
                        'cancelled_at' => $submittedAt->copy()->addDays(2),
                    ])->save();
                } elseif ($status === 'revoked' && $decisionAt) {
                    $service->approve($approvalRequest, $approver, 'Disetujui sesuai kontrak dan berita acara penerimaan pekerjaan.', $decisionAt);

                    $admin = $this->users['admin'];
                    $service->revoke($approvalRequest->fresh(), $admin, 'Ditemukan koreksi nilai kontrak setelah persetujuan diberikan. Persetujuan dicabut untuk dilakukan peninjauan ulang.');

                    $approvalRequest->forceFill([
                        'revoked_at' => now()->subDays(9)->setTime(14, 20),
                    ])->save();

                    if ($approvalRequest->qrVerification) {
                        $approvalRequest->qrVerification->forceFill([
                            'revoked_at' => now()->subDays(9)->setTime(14, 20),
                        ])->save();
                    }
                }
            } else {
                ApprovalLog::create([
                    'approval_request_id' => $approvalRequest->id,
                    'user_id' => $requester->id,
                    'action' => 'created',
                    'notes' => 'Draft pengajuan dibuat.',
                    'ip_address' => '127.0.0.1',
                ]);
            }

            $approvalRequest->refresh();
            if ($submittedAt) {
                $approvalRequest->logs()->where('action', 'submitted')->update(['created_at' => $submittedAt, 'updated_at' => $submittedAt]);
            }
        }
    }

    private function attachDemoDocument(ApprovalRequest $approvalRequest): void
    {
        $approvalRequest->load(['requester.department', 'requester.position', 'approver.position', 'category']);

        $pdf = Pdf::loadView('pdf.attachment-demo', ['approval' => $approvalRequest])
            ->setPaper('a4')
            ->setOptions(['defaultFont' => 'DejaVu Sans'])
            ->output();

        $path = 'approval-attachments/'.$approvalRequest->id.'/Dokumen-Pendukung-'.$approvalRequest->id.'.pdf';
        Storage::disk('local')->put($path, $pdf);

        ApprovalAttachment::create([
            'approval_request_id' => $approvalRequest->id,
            'uploaded_by' => $approvalRequest->requester_id,
            'file_name' => 'Dokumen Pendukung - '.$approvalRequest->category->name.'.pdf',
            'file_path' => $path,
            'mime_type' => 'application/pdf',
            'file_size' => strlen($pdf),
        ]);
    }

    private function markOldNotificationsAsRead(): void
    {
        foreach ($this->users as $user) {
            $keep = $user->appNotifications()->latest()->limit(4)->pluck('id');

            $user->appNotifications()
                ->whereNotIn('id', $keep)
                ->whereNull('read_at')
                ->update(['read_at' => now()->subDays(rand(1, 5))]);
        }
    }
}
