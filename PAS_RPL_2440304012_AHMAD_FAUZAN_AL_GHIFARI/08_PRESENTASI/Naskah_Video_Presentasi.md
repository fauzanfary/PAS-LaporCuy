# Naskah Video Presentasi LaporCuy Tarakan

Durasi yang disarankan: 6–8 menit. Gunakan data demo, bukan data warga asli.

## Slide 1 — Pembukaan

**Teks yang diucapkan:**

“Assalamu’alaikum. Nama saya Ahmad Fauzan Al Ghifari, NPM 2440304012, dari Program Studi S1 Teknik Komputer Universitas Borneo Tarakan. Pada video ini saya akan menjelaskan aplikasi LaporCuy Tarakan, yaitu sistem pengaduan dan tindak lanjut masyarakat.”

## Slide 2 — Masalah dan tujuan

“Sebelum ada sistem ini, pengaduan dapat dikirim melalui pesan pribadi. Cara tersebut membuat laporan sulit dicari, statusnya tidak jelas, dan warga tidak tahu siapa yang menangani. LaporCuy dibuat agar setiap laporan memiliki nomor tiket, status, petugas, tanggapan, dan riwayat.”

## Slide 3 — Pengguna aplikasi

“Ada tiga jenis pengguna. Warga membuat pengaduan dan melihat perkembangan laporannya. Petugas menangani laporan yang diberikan oleh admin. Admin mengelola pengguna, kategori, seluruh pengaduan, dan penugasan petugas. Warga dapat membuat akun sendiri, sedangkan akun petugas dibuat oleh admin.”

## Slide 4 — Cara kerja program

“Alurnya dimulai ketika warga login dan mengisi kategori, judul, lokasi, deskripsi, serta foto bukti jika ada. Sistem membuat nomor tiket dan memberi status Diajukan. Admin memilih petugas sehingga status menjadi Diproses. Petugas membaca detail laporan, melakukan tindak lanjut, lalu menulis catatan dan tanggapan. Setelah selesai, warga dapat melihat status dan riwayatnya.”

## Slide 5 — Penjelasan program

“Program ini dibuat dengan PHP native, MySQL, HTML, CSS, dan JavaScript. File `index.php` digunakan untuk login. Folder `warga` berisi halaman warga, folder `petugas` berisi halaman petugas, dan folder `admin` berisi halaman admin. File `config/db.php` mengatur koneksi database. File `includes/auth.php` mengatur login, session, role, dan token keamanan. Data disimpan dalam tabel users, categories, complaints, dan complaint_logs.”

## Slide 6 — Demo warga

“Pertama saya login sebagai warga. Warga dapat melihat riwayat pengaduan dan menekan tombol Buat Pengaduan. Saya mengisi data laporan, memilih kategori, menulis lokasi dan deskripsi, lalu mengunggah foto bukti. Setelah disimpan, sistem menampilkan nomor tiket dan status Diajukan.”

## Slide 7 — Demo admin dan petugas

“Berikutnya saya login sebagai admin. Admin dapat melihat semua pengaduan pada dashboard, melihat jumlah laporan berdasarkan status, dan memilih petugas. Setelah ditugaskan, petugas login dan melihat laporan pada dashboardnya. Petugas membuka detail laporan, menulis tindak lanjut, lalu memilih status Selesai atau Ditolak sesuai hasil pekerjaan.”

## Slide 8 — Hasil dan keamanan akses

“Warga hanya dapat melihat pengaduan miliknya. Petugas hanya dapat menangani pengaduan yang ditugaskan kepadanya. Admin dapat melihat semua pengaduan. Form menggunakan validasi, password disimpan dalam bentuk hash, query database menggunakan prepared statement, dan perubahan status dicatat dalam riwayat.”

## Slide 9 — Struktur folder dan cara menjalankan

“Paket proyek disusun dalam sembilan folder. Program yang dapat dijalankan berada di `04_PRODUK_SOURCE`. Laporan ada di `01_LAPORAN`, kebutuhan ada di `02_REQUIREMENT`, diagram ada di `03_UML_ARSITEKTUR`, pengujian ada di `05_TEST_EVIDENCE`, dan bahan presentasi ada di `08_PRESENTASI`. Untuk menjalankan program, salin isi `04_PRODUK_SOURCE` ke folder Laragon, impor database.sql, jalankan Apache dan MySQL, lalu buka alamat localhost.”

## Slide 10 — Penutup

“Kesimpulannya, LaporCuy membantu warga membuat laporan yang lebih teratur dan membantu petugas serta admin melakukan tindak lanjut. Aplikasi ini masih berupa prototipe untuk tugas PAS. Pengembangan berikutnya dapat menambahkan notifikasi, reset password, backup data, dan pengamanan untuk server produksi. Terima kasih.”

## Urutan demo singkat

1. Login warga dengan akun `warga1`.
2. Buat satu pengaduan dengan data contoh.
3. Logout, lalu login admin dengan akun `admin`.
4. Tugaskan pengaduan kepada `petugas1`.
5. Logout, lalu login petugas dengan akun `petugas1`.
6. Buka laporan dan simpan tindak lanjut.
7. Login kembali sebagai warga untuk menunjukkan status dan riwayat.
