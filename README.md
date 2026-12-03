# Project Rayon — Sistem Informasi Rayon Cicurug 8

Aplikasi web manajemen rayon untuk **SMK Wikrama Bogor**. Dibangun dengan Laravel 13, Tailwind CSS 4, Vite, dan MySQL, mencakup pengelolaan siswa, kehadiran, jadwal piket, kas rayon, pengumuman, dokumentasi, serta profil pengguna dengan multi-role (**Admin Guru**, **Admin Siswa / Ketua Rayon**, **Pembimbing Siswa / PS**, dan **Siswa**).

## Fitur

### Autentikasi & Multi-role
- Login dengan username atau email, opsi *ingat saya*, dan tautan lupa password.
- Registrasi akun siswa (dapat menautkan NISN ke profil siswa); setelah registrasi pengguna diarahkan ke halaman login, bukan langsung masuk.
- Otorisasi berbasis role:
  - **Admin Guru**: mengelola master rayon, PS, siswa, kehadiran, jadwal piket, kas, pengumuman, dokumentasi, dan log audit.
  - **Admin Siswa (Ketua Rayon)**: mencatat kas masuk/keluar dan menandai kehadiran piket harian (Senin–Jumat), serta menambah dokumentasi.
  - **PS**: mengelola data operasional seperti sebelumnya, tanpa master rayon/PS.
  - **Siswa**: hanya membaca data dan dokumentasi.

### Dashboard
- Sapaan personal sesuai role dan nama profil.
- Kartu ringkasan siswa, rayon/PS, kehadiran hari ini, dan saldo kas.
- Agenda terdekat dan pengumuman terbaru.
- Status piket hari ini.
- Aksi cepat sesuai role.

### Data Siswa
- CRUD siswa dengan pencarian, filter kelas/rombel, dan filter status kehadiran hari ini.
- Data tanggal (tanggal, bulan, tahun) siswa ditampilkan dan ikut diekspor.
- Menampilkan email, rayon, serta status kehadiran terkini.
- Export PDF (mengikuti filter aktif).

### Kehadiran
- CRUD catatan kehadiran (Hadir, Sakit, Izin, Alpa) oleh Admin Guru dan PS.
- Rekap kehadiran bulanan per siswa dengan filter kelas dan bulan.
- Persentase kehadiran, label kedisiplinan, dan progress bar.
- Export rekap bulanan ke PDF.

### Jadwal Piket
- CRUD jadwal piket per siswa dan area tanggung jawab.
- Papan piket pekan berjalan (Senin–Jumat) dengan status hadir/belum.
- Admin Guru, PS, dan Ketua Rayon dapat menandai kehadiran piket.
- Export PDF.

### Kas Rayon
- Pencatatan pemasukan dan pengeluaran oleh Admin Guru, PS, dan Ketua Rayon.
- Kartu total saldo kas aktif dan ringkasan pemasukan/pengeluaran.
- Saldo rayon disinkronkan otomatis melalui trigger database.
- Export PDF.

### Pengumuman & Agenda
- CRUD pengumuman (Admin Guru/PS), dapat disematkan (*pinned*).
- Tanggal kegiatan dan lokasi pertemuan tampil sebagai agenda.
- Siswa hanya dapat membaca.

### Dokumentasi
- Galeri foto kegiatan rayon di bawah menu Pengumuman.
- Admin Guru dan Ketua Rayon dapat menambah/menghapus foto.
- PS dan Siswa hanya dapat melihat.

### Profil
- Edit username, email, dan nomor HP.
- Siswa dapat memperbarui rombel, rayon, dan nomor HP.
- Ganti password dengan verifikasi password lama.
- Ringkasan data siswa (NISN, kelas, rayon) pada halaman profil.

### Audit
- Log trigger & transaksi database untuk memantau perubahan penting.

## Teknologi

- PHP 8.3+ / Laravel 13
- Tailwind CSS 4 + Vite 8
- barryvdh/laravel-dompdf (export PDF)
- MySQL 8 dengan trigger saldo kas
- SQLite in-memory untuk pengujian otomatis

## Persyaratan

- PHP 8.3 atau lebih baru beserta ekstensi standar Laravel
- Composer
- Node.js 20+ dan npm

## Instalasi

```bash
composer install
copy .env.example .env      # Windows
php artisan key:generate
# Sesuaikan DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env
php artisan migrate --seed
php artisan storage:link    # agar foto dokumentasi dapat diakses
npm install
npm run build
```

Jalankan server pengembangan:

```bash
php artisan serve
```

Buka <http://127.0.0.1:8000>.

Akun demo dibuat oleh seeder (password sama untuk semua):

| Role | Username | Email | Password |
| --- | --- | --- | --- |
| Admin Guru | `guru` | guru@cicurug8.sch.id | `password` |
| Admin Siswa (Ketua Rayon) | `ketua` | ketua@cicurug8.sch.id | `password` |
| Pembimbing Siswa (PS) | `ps` | ps@cicurug8.sch.id | `password` |
| Siswa | `siswa` | siswa@cicurug8.sch.id | `password` |

> Data contoh mencakup 4 rayon, 9 siswa, catatan kehadiran, jadwal piket, transaksi kas, dan pengumuman. Seeder bersifat idempoten sehingga aman dijalankan ulang.

## Pengujian & Gaya Kode

```bash
php artisan test          # seluruh test fitur
vendor/bin/pint           # perapian gaya kode (Laravel Pint)
npm run build             # build aset produksi
```

## Struktur Data Utama

| Tabel | Keterangan |
| --- | --- |
| `users` | Akun dan role (`guru`, `ketua`, `ps`, `siswa`) |
| `students` | Profil siswa, terhubung ke `users` dan `rayons`, termasuk tanggal |
| `ps` | Profil Pembimbing Siswa |
| `rayons` | Data rayon dan saldo kas |
| `kehadirans` | Catatan kehadiran harian siswa |
| `jadwal_pikets` | Jadwal piket per hari, area, dan status kehadiran |
| `kas_rayons` | Transaksi pemasukan/pengeluaran kas |
| `pengumumans` | Pengumuman, agenda kegiatan, dan lokasi |
| `dokumentasis` | Galeri foto kegiatan rayon |
| `activity_logs` | Audit log perubahan data |

## Lisensi

Proyek ini dibuat untuk kebutuhan internal Rayon Cicurug 8, SMK Wikrama Bogor.
