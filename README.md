# Portal Publik SPD

Portal Sistem Informasi Organisasi **SPD (Satuan Penegak Disiplin)** di Politeknik Statistika STIS. Aplikasi dibangun dengan Laravel 13, Blade, Tailwind CSS 4, Alpine.js, dan Laravel Breeze untuk autentikasi.

## Fitur dan alur penggunaan

### Portal publik

- **Beranda (`/`)** menampilkan pengenalan SPD, proker yang memiliki aset foto, berita/dokumentasi, dan pengumuman publik yang sudah diterbitkan.
- **Profil dan struktur (`/struktur`)** menampilkan divisi yang memiliki foto di `storage/app/public/images`. Kartu berisi foto, nama, dan deskripsi divisi.
- **Proker dan berita (`/proker`)** menyediakan pencarian dan filter status. Kartu hanya ditampilkan jika foto asetnya tersedia; klik kartu untuk membuka detail.
- **Pendaftaran (`/daftar`)** menerima identitas, email STIS, password akun, pilihan dua divisi, CV/portofolio opsional, serta motivasi.

### Pendaftaran dan login

1. Pendaftar mengisi formulir dengan email berakhiran `@stis.ac.id`. Email di luar domain tersebut, email/NIM duplikat, serta pilihan divisi yang sama ditolak.
2. Sistem membuat akun ber-role `applicant` dan data pendaftaran dalam satu transaksi. Password disimpan dalam bentuk hash; file CV disimpan di disk `public`.
3. Setelah berhasil, pendaftar diarahkan ke `/login` dengan email terisi dan pesan konfirmasi. Pendaftar masuk menggunakan email dan password yang dibuat saat mendaftar.
4. Login mengarahkan `admin` ke dashboard admin, sedangkan `applicant` dan `member` ke dashboard calon anggota.

### Dashboard calon anggota

- Menampilkan status seleksi (`pending`, `review`, `interview`, `accepted`, atau `rejected`), progres tahapan, catatan admin, ringkasan pendaftaran, dan pengumuman sesuai audiens.
- CV hanya dapat diunduh oleh pemilik pendaftaran yang sedang login.

### Dashboard admin

- Ringkasan metrik dan daftar pendaftar dengan pencarian nama/NIM/email serta filter status.
- Nama pendaftar dapat dibuka untuk melihat informasi sesuai formulir, termasuk pilihan divisi, motivasi, dan tautan unduh CV/portofolio.
- Admin dapat memperbarui status dan catatan seleksi. Status `accepted` mengubah role menjadi `member`; status lainnya mengembalikan role ke `applicant`.
- CRUD pengumuman mendukung audiens publik, calon anggota, dan anggota yang diterima.

### Divisi

- **DIKPER** — Pendidikan, Pelatihan, dan Personalia.
- **AOPP** — Absensi, Operasi, Pengamanan, dan Pelaporan.
- **PROK** — Keprotokolan.
- **AKLH** — Administrasi, Keuangan, Logistik, dan Hubungan Masyarakat.
- **DKE** — Dewan Kode Etik.
- **KOMANDO** — koordinasi tugas lapangan dan pelaksanaan arahan organisasi.

## Menjalankan secara lokal (PowerShell)

Persyaratan: PHP 8.3+, Composer, Node.js/npm, dan ekstensi PHP yang dibutuhkan Laravel.

```powershell
composer install
if (-not (Test-Path '.env')) { Copy-Item .env.example .env }
php artisan key:generate
if (-not (Test-Path 'database\database.sqlite')) { New-Item -ItemType File 'database\database.sqlite' }
npm ci
php artisan migrate
```

Atur `SPD_ADMIN_EMAIL` (harus menggunakan `@stis.ac.id`) dan `SPD_ADMIN_PASSWORD` pada `.env`, lalu buat data awal. Untuk akun calon anggota uji lokal, atur juga `SPD_TEST_APPLICANT_EMAIL` dan `SPD_TEST_APPLICANT_PASSWORD`. Jangan membagikan atau mengomit nilai password tersebut.

```powershell
php artisan db:seed
php artisan storage:link
npm run build
php artisan serve
```

Seeder membuat akun hanya jika kredensialnya disediakan melalui environment, serta membuat enam divisi. Akun calon anggota uji hanya dibuat pada environment `local` atau `testing`; tidak ada kredensial login bawaan yang disimpan di repository.

## Pengujian

```powershell
php artisan test --compact
npm run build
```

## Dokumentasi screenshot

Simpan tangkapan layar fitur di **[`docs/screenshots/`](docs/screenshots/README.md)**. Panduan tersebut memuat nama file yang disarankan dan daftar halaman yang perlu didokumentasikan. Samarkan data pribadi, email pengguna, dan dokumen CV sebelum menyimpan atau membagikan screenshot.

## Data dan deployment

- `.env`, database SQLite, dependency `vendor`/`node_modules`, hasil build lokal, dan file unggahan selain aset di folder `images` tidak dimaksudkan untuk dikomit.
- Aset publik yang digunakan portal berada di `storage/app/public/images`; jalankan `php artisan storage:link` agar dapat diakses melalui web.
- Untuk production, gunakan database persisten dan penyimpanan file persisten untuk CV. Jangan mengandalkan SQLite lokal atau filesystem sementara pada platform serverless.
- Rahasia production (`APP_KEY`, kredensial database, `SPD_ADMIN_PASSWORD`, dan konfigurasi layanan penyimpanan) harus diatur melalui environment hosting dan tidak boleh dimasukkan ke repository.
