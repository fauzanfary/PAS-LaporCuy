# Source Produk

Folder ini berisi snapshot source aplikasi yang disalin dari root repository:

- `admin/`, `petugas/`, `warga/`
- `assets/`, `config/`, `includes/`, `uploads/bukti/`
- `database.sql`, `index.php`, `logout.php`, `seed_users.php`

Jalankan `php -l` terhadap file PHP setelah mengekstrak/menyalin source. Untuk Laragon, letakkan **isi folder ini** ke `C:\laragon\www\laporwarga-tarakan`, impor `database.sql`, sesuaikan `config/db.php`, jalankan seeder satu kali, lalu akses `http://localhost/laporwarga-tarakan/`. Petunjuk proyek lengkap juga ada di `README.md` root repository.

**Kredensial seeder hanya untuk demo lokal.** Ganti setelah login pertama dan jangan publikasikan database berisi data nyata. Snapshot source perlu disinkronkan ulang setelah perubahan kode sebelum finalisasi pengumpulan.
