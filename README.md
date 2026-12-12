# LaporWarga Tarakan

Proyek PAS Rekayasa Perangkat Lunak — Sistem Pengaduan dan Tindak Lanjut Masyarakat.

## Menjalankan aplikasi lokal

1. Jalankan Apache dan MySQL melalui Laragon.
2. Buat/import database dengan menjalankan `database.sql` melalui phpMyAdmin atau klien MySQL.
3. Periksa kredensial koneksi di `config/db.php` dan sesuaikan dengan instalasi lokal.
4. Dari folder proyek, jalankan `php seed_users.php` satu kali untuk membuat akun demo awal.
5. Buka `http://localhost/laporwarga-tarakan/`. Aplikasi memakai rute dasar `/laporwarga-tarakan`.

Akun yang dibuat oleh seeder untuk demonstrasi lokal:

| Peran | Username | Password awal |
|---|---|---|
| Admin | `admin` | `admin123` |
| Petugas | `petugas1` | `petugas123` |
| Warga | `warga1` | `warga123` |

Ganti kredensial demo sebelum penggunaan di luar lingkungan lokal. Jangan gunakan akun contoh atau konfigurasi `root` tanpa kata sandi di server publik.

## Struktur

- `admin/`, `petugas/`, `warga/`: halaman sesuai peran.
- `config/`: koneksi PDO.
- `includes/`: otorisasi, CSRF, dan helper keluaran.
- `assets/`: stylesheet.
- `database.sql`: skema dan kategori awal.
- `PAS_RPL_2440304012_AHMAD_FAUZAN_AL_GHIFARI/`: dokumen dan artefak pengumpulan PAS sesuai Buku Panduan PAS RPL 2026.

Lihat README paket PAS untuk indeks artefak, hasil uji, dan checklist sebelum pengumpulan. Database proyek telah diinisialisasi pada MySQL lokal; tujuh ID test case lulus untuk cakupan yang dijalankan, tiga lainnya lulus sebagian, dan lima belum diuji. Lihat laporan hasil untuk batasan; ini tidak menggantikan uji visual/browser atau seluruh test case.
