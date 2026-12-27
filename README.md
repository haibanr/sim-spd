# Portal Publik dan Rekrutmen SPD

Website **Sistem Informasi Organisasi SPD (Satuan Penegak Disiplin)** Politeknik Statistika STIS. Portal menyediakan informasi organisasi untuk publik, formulir rekrutmen calon anggota, dashboard pemantauan seleksi, serta sarana administrasi bagi pengurus.

## Teknologi

- Laravel 13 dan PHP 8.3+
- Blade, Tailwind CSS 4, Alpine.js, dan Vite
- Laravel Breeze untuk login dan logout
- Eloquent ORM; SQLite dapat dipakai untuk pengembangan lokal

## Peran pengguna

| Peran | Akses utama |
| --- | --- |
| Pengunjung | Beranda, profil/divisi, proker/berita, formulir pendaftaran, dan login |
| `applicant` | Dashboard calon anggota, status pendaftaran, pengumuman yang relevan, dan file pendaftarannya |
| `member` | Dashboard anggota; akses pengumuman anggota yang diterima |
| `admin` | Dashboard admin, data dan keputusan seleksi, file pendaftar, serta CRUD pengumuman |

Rute dashboard dilindungi autentikasi dan middleware role. Akun `admin` hanya dapat masuk ke area admin, sedangkan `applicant` dan `member` diarahkan ke dashboard calon anggota.

## Peta halaman

| Halaman | URL | Keterangan |
| --- | --- | --- |
| Beranda | `/` | Pengenalan SPD, proker pilihan, berita, dan pengumuman publik |
| Profil dan divisi | `/struktur` | Profil organisasi dan divisi yang aset fotonya tersedia |
| Daftar proker | `/proker` | Pencarian, filter status, dan daftar program |
| Detail proker | `/proker/{slug}` | Informasi salah satu program |
| Pendaftaran | `/daftar` | Formulir calon anggota |
| Login | `/login` | Login akun SPD |
| Dashboard calon anggota | `/applicant/dashboard` | Status seleksi, data pendaftaran, CV, dan pengumuman |
| Dashboard admin | `/admin/dashboard` | Metrik dan pendaftar terbaru |
| Daftar pendaftar | `/admin/applicants` | Pencarian, filter status, dan pagination |
| Detail pendaftar | `/admin/applicants/{id}` | Data form, motivasi, CV, dan keputusan seleksi |
| Pengumuman admin | `/admin/announcements` | Buat, edit, terbitkan, sembunyikan, dan hapus pengumuman |

## Alur website secara bertahap

### 1. Pengunjung mengenal SPD

Pengunjung membuka beranda untuk melihat pengenalan organisasi, kegiatan, berita, dan pengumuman yang sudah dipublikasikan untuk umum. Navbar menghubungkan pengunjung ke profil/divisi, proker/berita, pendaftaran, dan login.

#### Profil dan divisi

Halaman `/struktur` menjelaskan SPD sebagai UKK Politeknik Statistika STIS dan menampilkan divisi tanpa filter periode atau bagian BPH. Kartu divisi berisi foto, nama, dan ringkasan tugas. Saat ini ada enam divisi:

- **DIKPER** — Pendidikan, Pelatihan, dan Personalia.
- **AOPP** — Absensi, Operasi, Pengamanan, dan Pelaporan.
- **PROK** — Keprotokolan.
- **AKLH** — Administrasi, Keuangan, Logistik, dan Hubungan Masyarakat.
- **DKE** — Dewan Kode Etik.
- **KOMANDO** — koordinasi tugas lapangan dan pelaksanaan arahan organisasi.

Konten divisi dan proker mengambil foto dari `storage/app/public/images`. Kartu yang aset fotonya tidak tersedia tidak ditampilkan. Informasi proker/berita saat ini berupa data contoh di `PublicPortalController`; pengumuman dikelola melalui database.

![Halaman profil dan divisi SPD](docs/screenshots/02-profile-divisions.jpeg)

#### Proker dan berita

Pada `/proker`, pengunjung dapat mencari berdasarkan nama, kategori, atau kegiatan serta menyaring status **Akan Datang**, **Berjalan**, atau **Selesai**. Memilih kartu membuka `/proker/{slug}` untuk membaca detail program. Beranda hanya menampilkan beberapa proker dan berita/dokumentasi dengan aset yang tersedia.

![Daftar proker dan filter](docs/screenshots/03-proker-list.jpeg)

![Detail salah satu proker](docs/screenshots/04-proker-detail.jpeg)

### 2. Calon anggota mengirim pendaftaran

Pengunjung membuka `/daftar`, membaca alur dan persyaratan, lalu mengirim form yang berisi nama, NIM/ID, email, password dan konfirmasi, dua pilihan divisi, motivasi, serta CV/portofolio opsional.

Sebelum data disimpan, validasi memastikan:

- Email valid dan berakhiran `@stis.ac.id`; email dinormalisasi ke huruf kecil.
- Email akun dan NIM/ID belum pernah digunakan untuk pendaftaran.
- Password minimal 8 karakter dan konfirmasinya cocok.
- Dua pilihan divisi valid dan tidak boleh sama.
- File opsional berupa PDF, DOC, atau DOCX, dengan ukuran maksimum 10 MB.
- Motivasi berisi 20–2.000 karakter.

Jika lolos validasi, sistem membuat akun ber-role `applicant` dan record pendaftaran ber-status `pending` dalam satu transaksi database. Password disimpan sebagai hash. File yang diunggah disimpan di `storage/app/public/registrations`. Jika penyimpanan database gagal setelah file diunggah, file tersebut dihapus agar tidak tertinggal.

Pendaftaran **tidak langsung membuat sesi login**. Setelah berhasil, calon anggota diarahkan ke `/login`, dengan email terisi dan pesan bahwa pendaftaran berhasil.

### 3. Pengguna login

Login menggunakan email `@stis.ac.id` dan password yang dibuat saat mendaftar. Form menyediakan opsi **Ingat saya**. Percobaan login dibatasi oleh rate limiter: maksimal lima kegagalan sebelum permintaan berikutnya ditahan sementara.

Setelah autentikasi berhasil, sesi diregenerasi dan pengguna diarahkan menurut role:

1. `admin` menuju `/admin/dashboard`.
2. `applicant` dan `member` menuju `/applicant/dashboard`.
3. Role lain diarahkan kembali ke beranda publik.

Logout dilakukan dengan mengirim form `POST /logout`; sesi diakhiri dan token CSRF diperbarui.

### 4. Calon anggota memantau seleksi

Dashboard `/applicant/dashboard` hanya memuat pendaftaran milik pengguna yang sedang login. Halaman ini menunjukkan status, catatan tahapan dari admin, ringkasan data yang dikirim, pilihan divisi, motivasi, dan tautan CV/portofolio jika ada.

Status yang dapat dilihat:

| Status | Makna di dashboard |
| --- | --- |
| `pending` | Pendaftaran diterima dan menunggu pemeriksaan |
| `review` | Berkas sedang diverifikasi |
| `interview` | Calon anggota berada pada tahap wawancara/seleksi |
| `accepted` | Calon anggota diterima sebagai anggota |
| `rejected` | Calon anggota belum diterima; catatan admin dapat menjelaskan hasil |

Stepper menampilkan **Pendaftaran masuk → Verifikasi berkas → Wawancara/seleksi → Pengumuman akhir**. Perubahan status dan catatan yang ditulis admin akan terlihat setelah calon anggota membuka atau memuat ulang dashboard.

Pengumuman yang tampil mengikuti audiens: `all` dan `applicants` tersedia bagi calon anggota; `accepted_only` baru tersedia ketika pendaftaran diterima atau akun ber-role `member`. Hanya pengumuman yang dipublikasikan dan tanggal terbitnya sudah tiba yang ditampilkan.

### 5. Admin meninjau pendaftar

Admin membuka dashboard untuk melihat jumlah seluruh pendaftar, pendaftar yang menunggu review (`pending` dan `review`), yang diterima, yang ditolak, jumlah pengumuman aktif, serta pendaftar terbaru.

1. Dari `/admin/applicants`, admin mencari berdasarkan nama, NIM/ID, atau email, lalu memfilter status. Hasil ditampilkan bertahap melalui pagination.
2. Admin membuka nama atau detail pendaftar untuk memeriksa email, pilihan divisi, motivasi, status akun, dan file CV/portofolio.
3. Admin memilih status terbaru dan menulis catatan tahapan yang akan terlihat oleh calon anggota.
4. Saat disimpan, sistem mencatat admin peninjau dan waktu peninjauan. Perubahan pendaftaran dilakukan dalam transaksi.
5. Status `accepted` mengubah role akun menjadi `member`. Status lainnya mengembalikan role menjadi `applicant` (kecuali akun admin).

Tautan unduhan CV pada dashboard calon anggota hanya mengambil file untuk pemilik akun tersebut. Area admin dilindungi role `admin`.

### 6. Admin mengelola pengumuman

Di `/admin/announcements`, admin dapat membuat, mengubah, memublikasikan/menyembunyikan, dan menghapus pengumuman. Setiap pengumuman berisi judul, isi, target audiens, dan tanggal terbit. Slug dibuat dari judul dan dibuat unik oleh aplikasi.

| Audiens | Lokasi yang menampilkan |
| --- | --- |
| `all` | Beranda publik dan dashboard calon anggota/anggota |
| `applicants` | Dashboard calon anggota |
| `accepted_only` | Dashboard pendaftar yang diterima atau anggota |

Pengumuman yang disembunyikan atau memiliki tanggal terbit di masa depan tidak ditampilkan. Pengumuman `all` yang sudah aktif juga menjadi highlight di beranda.

![Halaman pengelolaan pengumuman admin](docs/screenshots/11-admin-announcements.jpeg)

## Dokumentasi screenshot dan privasi

Screenshot portal publik ditampilkan pada bagian fitur di atas. Screenshot formulir, login, dashboard calon anggota, dan halaman admin yang saat ini berada di `docs/screenshots/` memuat nama, email, atau nomor identitas, sehingga sengaja tidak ditampilkan di README. **Samarkan data pribadi dan isian autofill pada file-file tersebut sebelum memublikasikan repository**; panduan penyimpanan ada di [`docs/screenshots/README.md`](docs/screenshots/README.md).

## Menjalankan secara lokal (PowerShell)

Persyaratan: PHP 8.3+, Composer, Node.js/npm, ekstensi PHP yang dibutuhkan Laravel, dan database yang dikonfigurasi. Untuk konfigurasi awal SQLite:

```powershell
composer install
if (-not (Test-Path '.env')) { Copy-Item .env.example .env }
php artisan key:generate
if (-not (Test-Path 'database\database.sqlite')) { New-Item -ItemType File 'database\database.sqlite' }
npm ci
php artisan migrate
```

Isi `.env` lokal dengan `SPD_ADMIN_EMAIL` (domain `@stis.ac.id`) dan `SPD_ADMIN_PASSWORD` untuk membuat akun admin melalui seeder. Untuk akun uji calon anggota, sediakan `SPD_TEST_APPLICANT_EMAIL` dan `SPD_TEST_APPLICANT_PASSWORD`; akun uji hanya dibuat pada environment `local` atau `testing`. Seeder tidak menyediakan password bawaan. Jangan commit `.env` atau membagikan nilainya.

```powershell
php artisan db:seed
php artisan storage:link
npm run build
php artisan serve
```

Buka URL yang ditampilkan oleh `php artisan serve`. Login admin menggunakan akun yang kredensialnya diset secara lokal; pendaftar biasa membuat akunnya sendiri melalui `/daftar`.

## Pengujian

```powershell
php artisan test --compact
npm run build
```

## Lokasi kode penting

| Area | Lokasi |
| --- | --- |
| Route publik, applicant, dan admin | `routes/web.php` |
| Login dan logout | `routes/auth.php`, `app/Http/Controllers/Auth/` |
| Konten publik dan pendaftaran | `app/Http/Controllers/PublicPortalController.php` |
| Dashboard calon anggota | `app/Http/Controllers/ApplicantDashboardController.php` |
| Seleksi dan dashboard admin | `app/Http/Controllers/AdminDashboardController.php` |
| CRUD pengumuman | `app/Http/Controllers/AdminAnnouncementController.php` |
| Validasi form | `app/Http/Requests/` |
| Model dan relasi | `app/Models/` |
| Role middleware | `app/Http/Middleware/EnsureRole.php`, terdaftar di `bootstrap/app.php` |
| Seeder admin/divisi | `database/seeders/SpdPortalSeeder.php` |

## Catatan deployment

- Jangan commit `.env`, database lokal, CV/portofolio pendaftar, atau kredensial akun. Rahasia production harus disediakan melalui environment platform hosting.
- Aset portal berada di `storage/app/public/images`; `php artisan storage:link` membuat aset tersedia melalui web.
- Gunakan database dan penyimpanan file persisten untuk production. SQLite lokal dan filesystem sementara tidak cocok untuk penyimpanan jangka panjang pada platform serverless.
