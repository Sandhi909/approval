# SIAP — Document Approval & QR Verification System

SIAP adalah aplikasi persetujuan dokumen berbasis Laravel dan MySQL untuk organisasi **PT Nusantara Cakrawala** (data demo). Alur dibuat ringkas: pengajuan dikirim, approver memutuskan, lalu sistem menerbitkan **satu QR Code unik** untuk setiap persetujuan. QR Code dapat diunduh sebagai **PNG atau JPG** dan diarahkan ke halaman verifikasi publik.

> Persetujuan pada SIAP merupakan **persetujuan elektronik internal organisasi**, bukan tanda tangan elektronik tersertifikasi PSrE. QR Code digunakan untuk verifikasi internal, bukan klaim sertifikasi.

## Fitur Utama

- Autentikasi Laravel dengan pembatasan akun aktif dan rate limiting login.
- RBAC untuk **Administrator**, **Requester**, dan **Approver**.
- Pengajuan dokumen: kategori, judul, nomor dokumen, tanggal, deskripsi, nominal Rupiah, approver, prioritas, lampiran, dan catatan.
- Lampiran privat hanya dapat dipratinjau melalui route terotorisasi.
- Persetujuan dengan konfirmasi, penolakan wajib alasan, pembatalan oleh pemohon, dan pencabutan persetujuan oleh administrator.
- Satu QR Code unik per persetujuan, dapat diunduh sebagai PNG (latar transparan) atau JPG (latar putih), dengan pilihan mencantumkan nama approver di bawah QR atau tanpa nama.
- **Cetak QR presisi ke formulir Bukti Uang Masuk/Keluar (210×105 mm)**: QR 15×15 mm (dapat diatur), inisial approver di tengah QR, nama approver di bawah QR, serta label otomatis mengecil agar tidak terpotong printer.
- Template QR dan profil printer (A4 overlay atau direct 210×105 mm) dengan mode kalibrasi dan kompensasi offset.
- Halaman verifikasi publik `/verify/{token}` dengan data *Disetujui oleh* tanpa membuka lampiran atau data pribadi.
- Status: `DRAFT`, `PENDING APPROVAL`, `APPROVED`, `REJECTED`, `CANCELLED`, `REVOKED`.
- Dashboard analitik, antrean approver, arsip dokumen disetujui/ditolak, notifikasi, dan profil.
- Administrasi pengguna, role & permission, kategori, unit kerja, jabatan, laporan Excel/PDF, audit log, dan pengaturan organisasi.
- Struktur `approval_steps`, `current_step`, dan `total_steps` telah disiapkan untuk pengembangan persetujuan multi-level.
- UI responsif desktop, laptop, tablet, dan smartphone dengan Blade + Tailwind CSS v4 + Alpine.js + Chart.js.

## Kebutuhan

- PHP 8.2+
- Composer 2
- MySQL / MariaDB (XAMPP MySQL 10.4+)
- Node.js 18+ dan npm
- Ekstensi PHP: `pdo_mysql`, `gd`, `zip`, `mbstring`, `openssl`

## Instalasi

```bash
cd document-approval-system
composer install
copy .env.example .env
php artisan key:generate
```

Sesuaikan `.env`:

```env
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=document_approval
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `document_approval`, lalu jalankan migrasi dan data awal:

```bash
php artisan migrate:fresh --seed
npm install
npm run build
php artisan optimize:clear
php artisan serve --host=127.0.0.1 --port=8000
```

Buka <http://127.0.0.1:8000>.

`migrate:fresh --seed` membuat **data master bersih**: role & permission, departemen, posisi, kategori dokumen, pengaturan organisasi, template QR, profil printer, dan **satu akun admin** dari `ADMIN_EMAIL` / `ADMIN_PASSWORD`. Tidak ada pengajuan, lampiran, atau user demo.

## Data Demo (Opsional)

Untuk mengisi data demo (20 pengajuan pada semua status, user demo, lampiran PDF, QR, notifikasi, audit log):

```bash
SEED_DEMO_DATA=true php artisan db:seed
```

Di PowerShell: `$env:SEED_DEMO_DATA='true'; php artisan db:seed; Remove-Item Env:\SEED_DEMO_DATA`.
Atau set `SEED_DEMO_DATA=true` di `.env` lalu jalankan `php artisan db:seed`. Seed demo otomatis dilewati jika sudah ada data pengajuan, jadi tidak menduplikasi.

## Akun Demo (Opsional)

Hanya dibuat jika `SEED_DEMO_DATA=true`. Akun demo memakai email `@siap.id` dengan password **`password`** — lihat daftar lengkap di `database/seeders/DatabaseSeeder.php`. Jangan aktifkan di production.

Data demo mencakup 20 pengajuan pada seluruh status, lampiran PDF, QR verification, notifikasi, dan audit log.

## Checklist Production

Sebelum dipakai untuk production/testing:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com
LOG_LEVEL=warning
SESSION_SECURE_COOKIE=true
ADMIN_EMAIL=admin@domain-anda.com
ADMIN_PASSWORD=password-yang-kuat
SEED_DEMO_DATA=false
```

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan key:generate --force   # hanya saat pertama kali
php artisan migrate --force
php artisan db:seed --force        # data master + akun admin
php artisan optimize
php artisan storage:link
```

- Pastikan folder `storage/` dan `bootstrap/cache/` dapat ditulis oleh web server.
- Ganti password admin setelah login pertama.
- Set `APP_URL` ke domain HTTPS agar QR Code berisi URL yang bisa dibuka dari HP.
- Jangan mengaktifkan `SEED_DEMO_DATA` di production.
- Ingin mulai benar-benar bersih? Jalankan `php artisan migrate:fresh --seed --force` (menghapus seluruh data).

## Verifikasi Dokumen

1. Buka pengajuan yang sudah disetujui.
2. Unduh QR Code persetujuan sebagai **PNG** (latar transparan, siap ditempel ke formulir) atau **JPG** (latar putih). Pilih **Dengan nama** untuk mencetak nama approver di bawah QR, atau **Tanpa nama** bila hanya QR dan inisial yang dibutuhkan.
3. Pindai QR Code atau buka tautan `/verify/{token}`.
4. Halaman publik menampilkan status, data dokumen yang aman ditampilkan, *Disetujui oleh*, dan peringatan bahwa verifikasi bersifat internal.

QR Code juga dapat diunduh langsung dari halaman verifikasi. Token yang tidak valid menampilkan halaman 404 khusus. Persetujuan yang dicabut menampilkan status **Persetujuan Dokumen Dicabut** beserta alasannya.

## Cetak QR ke Formulir

1. Buka pengajuan yang sudah disetujui, lalu pilih **Print ke Keluar/Masuk**.
2. Pilih slot tanda tangan (Menerima, Menyetujui, Mengetahui 1/2, Menyerahkan), posisi X/Y, dan ukuran QR.
3. QR menampilkan **inisial approver** di tengah (contoh: `Dewi Lestari` → **DL**) dan **nama lengkap** di bawah QR.
4. Bila ruang bawah formulir tidak cukup, tinggi QR otomatis dikecilkan (tetap sentris) agar nama tetap di dalam formulir dan tidak terpotong margin printer.
5. Unduh PDF: mode **A4 overlay** (tempel formulir pada kotak kalibrasi) atau **direct 210×105 mm** sesuai profil printer. Cetak dengan skala 100%.

## Pengujian

```bash
php artisan test
vendor\bin\pint --test
```

Test mencakup login dan akun nonaktif, RBAC, pembuatan/pengiriman pengajuan, lampiran, persetujuan, penolakan, pembatalan, pencabutan, unduhan QR PNG/JPG, verifikasi publik, ekspor laporan, pengelolaan admin, dan smoke test seluruh halaman utama.

## Struktur Penting

```text
app/Enums/ApprovalStatus.php              Status dan label persetujuan
app/Http/Controllers/                     Controller publik, requester, approver, admin
app/Models/ApprovalRequest.php            Model pengajuan, scope, timeline, status helper
app/Services/ApprovalService.php          Transaksi submit/approve/reject/cancel/revoke
app/Services/QrCodeService.php            Generator QR PNG/JPG/data URI (inisial + label)
app/Support/LabelPlacement.php            Auto-fit QR agar nama approver tidak terpotong
app/Services/AuditService.php             Pencatatan audit log
app/Services/NotificationService.php      Notifikasi in-app
resources/views/                          Blade UI
resources/css/app.css                     Design system Tailwind
database/seeders/DatabaseSeeder.php       Data demo
routes/web.php                            Daftar route dan middleware
```

## Catatan Keamanan

- Lampiran disimpan pada disk `local` dan hanya disajikan melalui controller terotorisasi.
- Halaman verifikasi publik tidak menampilkan lampiran, deskripsi internal, catatan, atau nomor telepon pemohon.
- QR Code hanya memuat tautan verifikasi; tidak ada data sensitif yang ditanamkan di dalam gambar.
- Keputusan persetujuan tidak dapat diubah; koreksi dilakukan melalui proses pencabutan oleh administrator yang tercatat di audit log.
- Jangan mengklaim sertifikasi PSrE atau tanda tangan elektronik tersertifikasi atas sistem ini.
