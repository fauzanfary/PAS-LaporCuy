# Alur Presentasi dan Demo

Ikuti alur 6–8 menit berikut dan sesuaikan batas waktu kelas. Data yang digunakan harus sintetis. Jangan menjanjikan hasil yang belum diuji; jika environment belum siap, jelaskan keterbatasannya dan jangan menyimulasikan keberhasilan.

| Bagian | Durasi | Materi / aksi | Kaitan |
|---|---:|---|---|
| Masalah dan konteks | 45 dtk | Pesan pribadi sulit dipantau; jelaskan skenario yang mendasari rancangan dan batas validasi lapangan. | BAB I |
| Solusi dan lingkup | 45 dtk | Kenalkan warga, petugas, admin dan batas fitur yang termasuk/tidak termasuk. | FR/Charter |
| Requirement dan desain | 60 dtk | Tunjukkan FR prioritas, sequence pembuatan tiket, ERD empat tabel, alur PHP-PDO-MySQL. | BAB II–III |
| Demo happy path | 2 mnt | Login sebagai warga demo → buat tiket sintetis dengan kategori dan foto valid opsional → catat nomor tiket → admin tugaskan petugas → petugas tindak lanjuti → warga melihat riwayat/tanggapan. | TC-01, TC-04, TC-08, TC-10, TC-11 |
| Demo kondisi gagal | 60 dtk | Tunjukkan validasi input atau akses tanpa wewenang/format file salah, hanya setelah respons aktual telah diverifikasi. | TC-03, TC-05/07/09 |
| Pengujian dan perubahan | 60 dtk | Tunjukkan tabel hasil aktual (termasuk FAIL/Belum diuji), CR-01, regresi dan bukti nyata. | BAB V–VI |
| Evaluasi dan tanya jawab | 45 dtk | Sebutkan keterbatasan, risiko, langkah berikutnya, dan commit yang dapat dijelaskan. | BAB VI–VII |

## Persiapan sebelum demo

- [ ] Impor database final, cek koneksi, dan pastikan file upload writable.
- [ ] Ubah/siapkan akun sintetis; jangan tampilkan kredensial di slide publik.
- [ ] Jalankan test case yang akan didemokan dan simpan bukti asli.
- [ ] Pastikan dashboard sesuai penugasan dan log status konsisten.
- [ ] Siapkan backup berupa source/data sintetis dan screenshot asli jika perangkat/jaringan gagal; beri label bukti dengan jelas.
- [ ] Latih penjelasan setiap keputusan dan keterbatasan.

## Pertanyaan klarifikasi yang perlu disiapkan

1. Requirement mana yang dibuktikan oleh setiap halaman/modul?
2. Mengapa aplikasi menggunakan PDO, session role, dan tabel log terpisah?
3. Apa hasil aktual test paling kritis, termasuk FAIL atau kasus yang belum dijalankan?
4. Bagaimana CR-01 mencegah akses silang dan perubahan tiket terminal?
5. Apa risiko terbesar dan apa yang belum layak dipakai di produksi?
6. Commit mana yang benar-benar ditulis/dikerjakan mahasiswa dan bagaimana membuktikannya?

## Naskah slide siap dipindahkan ke PowerPoint

### Slide 1 — LaporWarga Tarakan

- Sistem Pengaduan dan Tindak Lanjut Masyarakat
- Ahmad Fauzan Al Ghifari · 2440304012
- Rekayasa Perangkat Lunak · Universitas Borneo Tarakan
- Tema proyek 12: Layanan Masyarakat dan Komunitas

### Slide 2 — Masalah dan tujuan

- Pengaduan lewat pesan pribadi sulit ditelusuri status, petugas, dan tindak lanjutnya.
- Tujuan: menghubungkan laporan warga dengan tiket, penugasan, status, tanggapan, dan kronologi.
- Konteks ini adalah skenario proyek; validasi lapangan masih diperlukan.

### Slide 3 — Pengguna dan lingkup

- Warga: membuat tiket dan memantau miliknya.
- Petugas: menangani tiket yang ditugaskan.
- Admin: mengelola akun/kategori, melihat rekap, menugaskan petugas.
- Di luar lingkup: notifikasi eksternal, peta, aplikasi mobile native, operasi produksi.

### Slide 4 — Requirement inti dan alur

- Buat tiket berkategori, nomor otomatis, foto opsional JPG/PNG maksimal 2 MiB.
- Alur status: Diajukan → Diproses → Selesai atau Ditolak.
- Setiap tindakan akhir memiliki tanggapan/catatan dan riwayat.
- Tampilkan gambar Use Case dan Sequence yang dirender dari `03_UML_ARSITEKTUR/Diagram.md`.

### Slide 5 — Desain teknis

- Browser → PHP native → PDO prepared statements → MySQL.
- Entitas: `users`, `categories`, `complaints`, `complaint_logs`.
- File foto pada penyimpanan lokal; data tiket dan nama file tersimpan di database.
- Tampilkan ERD dan Architecture Diagram; jelaskan base path lokal serta batasan produksi.

### Slide 6 — Demo produk

- Jalankan urutan happy path pada data sintetis: warga → admin → petugas → warga.
- Gunakan hanya screenshot/rekaman yang dibuat setelah demonstrasi aktual.
- Bukti yang ditempel: `[tambahkan bukti demo asli dan nomor test case]`.

### Slide 7 — Pengujian dan CR-01

- Tersedia 15 test case dengan kolom hasil aktual dan bukti.
- CR-01 membatasi assignment admin, kepemilikan tugas petugas, dan status terminal.
- Status saat dokumen dibuat: 10 ID kasus uji telah dijalankan secara terbatas (7 lulus, 3 lulus sebagian), 5 belum diuji; PHP lint lulus.
- Ganti status hanya setelah menjalankan pengujian, sertakan FAIL dan retest apa adanya.

### Slide 8 — Risiko, evaluasi, dan tindak lanjut

- Risiko: kesiapan database demo, kredensial awal, keamanan/retensi lampiran, otorisasi.
- Keterbatasan: belum ada uji visual browser, lima ID test case masih terbuka, dan hardening produksi belum dilakukan.
- Langkah berikutnya: jalankan TC-06/07/12/14/15, simpan bukti, lengkapi refleksi.
- Cantumkan commit Git yang telah diverifikasi author dan isinya.
