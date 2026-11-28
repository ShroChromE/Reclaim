# Reclaim — Sistem Lost & Found Sekolah

Reclaim adalah aplikasi web berbasis Laravel yang membantu warga sekolah menemukan kembali barang yang hilang. Alih-alih mengandalkan mading fisik atau grup chat yang berantakan, Reclaim mengumpulkan semua laporan barang hilang dan ditemukan dalam satu papan digital yang mudah dicari, sehingga proses pengembalian barang ke pemiliknya menjadi lebih cepat dan terorganisir.

## Deskripsi Masalah & Solusi

Di lingkungan sekolah, barang yang hilang biasanya dilaporkan lewat cara yang tidak terpusat seperti mading, grup WhatsApp kelas, atau dari TU. Cara ini membuat laporan mudah terlewat, sulit dilacak statusnya, dan tidak ada riwayat yang jelas kapan suatu barang akhirnya dikembalikan.

Reclaim menjawab masalah ini dengan:
- Satu papan terpusat untuk semua laporan barang hilang & ditemukan
- Pencarian dan filter berdasarkan nama barang, lokasi, atau kategori
- Riwayat status tiap barang (Dilaporkan -> Dicocokkan -> Diklaim -> Selesai) beserta siapa yang mengubah dan kapan
- Sistem klaim: siswa mengirim bukti kepemilikan, admin yang memverifikasi
- Panel khusus admin/petugas untuk mengelola barang dan memproses klaim

## Anggota Tim & Peran

| Nama | Peran |
|---|---|
| Owen Christian | Front-End Developer |
| Kenzo Rivaldo | Front-End Developer |
| William Tjandera | UI/UX Designer |

## Fitur Utama

- **Beranda** — menampilkan ringkasan jumlah laporan hilang/ditemukan/dikembalikan
- **Lost & Found** — daftar semua barang dengan pencarian, filter kategori/status, dan tab (Semua, Hilang, Ditemukan, Sudah Dikembalikan)
- **Detail Barang** — informasi lengkap satu barang, foto, riwayat status (timeline), dan form klaim untuk barang temuan
- **Report Item** — form untuk melaporkan barang hilang atau ditemukan (dengan foto opsional); tampilan berubah warna sesuai jenis laporan
- **Edit Barang** — pelapor atau admin dapat mengubah laporan, mengganti, atau menghapus foto
- **My Reports & Claims** — daftar laporan dan klaim milik pengguna yang sedang login, lengkap dengan status (Menunggu/Disetujui/Ditolak)
- **Admin Dashboard** *(admin)* — statistik sistem (total barang, laporan hilang, barang ditemukan, dikembalikan, klaim menunggu), grafik laporan 7 hari terakhir, dan grafik status barang
- **Manage Items & Claims** *(admin)* — kelola semua barang dan klaim yang masuk dalam satu halaman bertab (Semua Barang, Barang Hilang, Barang Ditemukan, Klaim Masuk), dengan aksi Detail / Edit / Hapus dan persetujuan klaim
- **Autentikasi & peran** — registrasi dan login menggunakan Laravel Breeze (login dengan email); halaman admin dilindungi middleware `admin`

## Teknologi yang Digunakan

- **Backend:** Laravel 13.26.1
- **Frontend:** Blade Templating, Tailwind CSS, Chart.js (grafik admin)
- **Autentikasi:** Laravel Breeze
- **Database:** MySQL
- **Build tool:** Vite
- **Penyimpanan foto:** disk lokal Laravel (`storage/app/public/items`)
- **Version control:** Git & GitHub

## Status Proyek

Aplikasi sudah terhubung ke database sungguhan: migrasi, model Eloquent (`Item`, `ItemStatusLog`, `Claim`, `User`), autentikasi, serta pembagian peran siswa dan admin sudah berfungsi. Seluruh halaman memerlukan login, dan halaman admin hanya dapat diakses oleh pengguna dengan role `admin`.

Di luar cakupan versi ini: notifikasi email/SMS, pencocokan otomatis barang hilang dan ditemukan, API publik, dan aplikasi mobile.

## Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/ShroChromE/Reclaim.git
   cd Reclaim
   ```

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Install dependency JavaScript**
   ```bash
   npm install
   ```

4. **Salin file environment**
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Konfigurasi database** di file `.env`

   MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=reclaim
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Pastikan juga zona waktu diatur agar waktu laporan sesuai:
   ```env
   APP_TIMEZONE=Asia/Jakarta
   ```

7. **Jalankan migrasi dan seeder** (membuat tabel dan data contoh)
   ```bash
   php artisan migrate --seed
   ```

8. **Hubungkan folder penyimpanan foto** (cukup sekali; tanpa ini foto barang tidak tampil)
   ```bash
   php artisan storage:link
   ```

9. **Jalankan aplikasi**
   ```bash
   composer run dev
   ```
   Perintah ini otomatis menjalankan server Laravel, Vite (untuk Tailwind CSS), queue listener, dan log viewer sekaligus dalam satu terminal.

   Untuk tanpa Vite dev server, jalankan `npm run build` sekali lalu `php artisan serve`.

10. Buka `http://127.0.0.1:8000` di browser.

## Membuat Akun Admin

Semua akun yang mendaftar otomatis berperan **siswa**. Untuk menjadikan sebuah akun admin, daftar dulu lewat `/register`, lalu jalankan:

```bash
php artisan tinker
>>> App\Models\User::where('email', 'email-kamu@example.com')->update(['role' => 'admin']);
```

Logout dan login kembali agar menu admin muncul di sidebar.

## Penggunaan

1. **Registrasi akun** melalui halaman `/register`, atau langsung **login** di `/login` jika sudah punya akun. Semua halaman utama hanya dapat diakses setelah login.
2. Setelah login, gunakan **sidebar** di sisi kiri untuk berpindah antar halaman:
   - **Home** — ringkasan jumlah laporan
   - **Lost & Found** — melihat dan mencari semua laporan barang; klik sebuah barang untuk melihat detail, riwayat status, dan mengajukan klaim
   - **Report Item** — melaporkan barang hilang/ditemukan baru
   - **My Reports & Claims** — melihat, mengedit, menghapus laporan sendiri, serta memantau klaim
3. Pengguna dengan peran **admin** memiliki akses tambahan ke:
   - **Admin Dashboard** — statistik dan grafik aktivitas sistem
   - **Manage Items & Claims** — mengelola seluruh barang dan memverifikasi klaim yang masuk
   - Mengubah status barang pada halaman detail (Dilaporkan -> Dicocokkan -> Diklaim -> Selesai)

## Struktur Route Utama

| Route | Deskripsi | Akses |
|---|---|---|
| `/` | Beranda | Publik |
| `/login`, `/register` | Autentikasi | Tamu |
| `/items` | Daftar Lost & Found | Login |
| `/items/create` | Form laporkan barang | Login |
| `/items/{item}` | Detail barang, riwayat, dan klaim | Login |
| `/items/{item}/edit` | Edit laporan | Pelapor / Admin |
| `/my-reports` | Laporan & klaim milik pengguna | Login |
| `/admin/dashboard` | Dashboard admin | Admin |
| `/admin/items` | Kelola barang & klaim | Admin |

## Kontribusi & Alur Kerja Git

Proyek ini menggunakan branch `main` sebagai basis utama, dengan branch terpisah untuk setiap fitur yang sedang dikerjakan. Setiap perubahan dikerjakan pada branch fitur masing-masing sebelum digabungkan ke `main`.
