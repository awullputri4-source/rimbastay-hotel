# RimbaStay — Boutique Eco-Resort & Glamping Reservation System

Aplikasi web reservasi **Boutique Eco-Resort & Glamping Cabin** berbasis **Laravel**, **Tailwind CSS**, **Alpine.js**, dan **MySQL** untuk Tugas Akhir Pemrograman Web 2 (Topik No. 3: Web Hotel).

## Fitur Unggulan
- **Smart Availability Search (Anti Double-Booking):** Menyaring unit kabin yang benar-benar tersedia pada rentang tanggal *Check-in* & *Check-out* yang dipilih tamu.
- **Dynamic Add-On Experiences & Kalkulator Harga Real-Time:** Tamu dapat memilih layanan tambahan (*Floating Organic Breakfast, Private BBQ & Bonfire Kit, Honeymoon Decor, Eco-Shuttle, Extra Bed*) dengan perhitungan total langsung di layar via Alpine.js.
- **Sistem Kode Promo / Voucher Diskon:** Validasi kode voucher secara live (`RIMBA15`, `ECO200`, `WELCOME10`) dengan dukungan diskon persentase maupun nominal tetap serta kuota pemakaian.
- **Alur Transaksi Lengkap + E-Voucher QR Code Siap Cetak:** `Menunggu Pembayaran` → `Upload Bukti Transfer` → `Verifikasi Admin` → `Terkonfirmasi (E-Voucher + QR Code)` → `Checked-In` → `Checked-Out`.
- **Verified Guest Reviews:** Rating & ulasan hanya dapat dikirim oleh tamu yang telah menyelesaikan status menginap (`checked_out`).
- **Eco-Impact Tracker:** Menghitung otomatis jumlah pohon yang ditanam dari setiap malam menginap terkonfirmasi (*1 malam = 1 pohon*).
- **Panel Admin & Laporan Omzet:** Dashboard KPI, CRUD Kabin (dengan upload gambar), CRUD Add-On, CRUD Voucher, Manajemen Status Booking, dan Laporan Pendapatan per periode siap cetak.

## Struktur Database (7 Tabel)
1. `users` (Admin & Tamu)
2. `cabins` (Unit kabin/vila eco-resort)
3. `addons` (Layanan tambahan)
4. `vouchers` (Kode promo)
5. `bookings` (Transaksi reservasi utama)
6. `booking_addons` (Detail layanan tambahan per transaksi)
7. `reviews` (Ulasan terverifikasi tamu)

## Akun Demo (Seeder)
| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@rimbastay.com` | `password` |
| **Tamu (Guest)** | `budi@example.com` | `password` |

**Kode Voucher Demo:** `RIMBA15` (15% off), `ECO200` (Rp 200.000 off), `WELCOME10` (10% off).

## Cara Menjalankan Secara Lokal (Laragon / XAMPP)
```bash
git clone <URL_REPO_GITHUB_ANDA>
cd rimbastay
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```
1. Buat database MySQL bernama `rimbastay`, lalu sesuaikan `DB_DATABASE=rimbastay`, `DB_USERNAME=root`, `DB_PASSWORD=` di file `.env`.
2. Jalankan migrasi, seeder, dan storage link:
```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```
3. Buka browser di `http://127.0.0.1:8000`.

## Pengujian Otomatis
```bash
php artisan test
```
