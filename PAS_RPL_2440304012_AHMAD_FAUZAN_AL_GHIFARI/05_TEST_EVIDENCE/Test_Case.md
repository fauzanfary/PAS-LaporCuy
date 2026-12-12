# Kasus Uji — LaporWarga Tarakan

## Kondisi eksekusi

Pengujian dilakukan pada database MySQL lokal dengan PHP built-in server; ringkasan hasil dan batasan ada di [Hasil Uji Smoke](Hasil_Uji_Smoke.md). Status **Lulus smoke test** terbatas pada langkah yang benar-benar dijalankan dan bukan pengganti uji penuh/browser. Kasus yang belum dijalankan tetap ditandai **Belum diuji**.

Catat versi PHP, MySQL/MariaDB, browser, waktu, akun uji tanpa data pribadi, hasil aktual, status PASS/FAIL, dan path bukti (misalnya `05_TEST_EVIDENCE/evidence/TC-01.png`). Untuk NFR-01 simpan hasil pengukuran mentah. Jangan commit password/identitas warga atau bukti palsu.

| ID | Requirement | Skenario / data uji | Hasil yang diharapkan | Hasil aktual | Status | Bukti |
|---|---|---|---|---|---|---|
| TC-01 | FR-01 | Login dengan kredensial valid untuk masing-masing role demo. | Tiap role masuk ke dashboard yang sesuai. | Warga, admin, dan petugas masing-masing diarahkan ke dashboard role yang sesuai melalui HTTP lokal. | Lulus smoke test | Hasil_Uji_Smoke.md |
| TC-02 | FR-01 | Login dengan username valid dan password salah. | Login ditolak, pesan umum tampil, sesi pengguna tidak terbentuk. | Pesan `Username atau password salah` tampil; tidak dialihkan ke dashboard. | Lulus smoke test | Hasil_Uji_Smoke.md |
| TC-03 | FR-01, NFR-02 | Login sebagai warga, lalu akses URL dashboard admin/petugas secara langsung. | Permintaan ditolak dengan HTTP 403 atau mekanisme penolakan akses sesuai implementasi. | Akses warga ke dashboard admin menerima HTTP 403. | Lulus smoke test | Hasil_Uji_Smoke.md |
| TC-04 | FR-02 | Warga mengirim kategori valid, judul, lokasi, deskripsi terisi tanpa foto. | Satu tiket `Diajukan` tersimpan, nomor tiket terbentuk, log awal tercatat, dashboard menampilkan tiket. | Tiket sintetis dibuat; record `Diajukan` dan satu log awal diverifikasi melalui query MySQL. | Lulus smoke test | Hasil_Uji_Smoke.md |
| TC-05 | FR-02 | Kirim form tanpa judul/deskripsi/lokasi atau dengan category_id yang tidak ada. | Penyimpanan ditolak dan pesan validasi tampil; tidak ada tiket/log yatim. | Form tanpa kolom wajib menampilkan pesan validasi; kategori invalid dan keadaan DB tidak diuji. | Lulus sebagian | Hasil_Uji_Smoke.md |
| TC-06 | FR-03 | Lampirkan JPG dan PNG valid masing-masing berukuran ≤2 MiB. | Kedua tipe diterima dan file dapat ditampilkan/diakses oleh pemegang akses yang sah. | Belum dijalankan | Belum diuji | Belum ada |
| TC-07 | FR-03 | Lampirkan file bukan JPEG/PNG dan file gambar berukuran >2 MiB. | Kedua upload ditolak dengan pesan kesalahan; tidak ada file liar yang dipakai sebagai lampiran. | Belum dijalankan | Belum diuji | Belum ada |
| TC-08 | FR-04 | Admin menugaskan tiket `Diajukan` ke akun role petugas valid. | `petugas_id` terisi, status menjadi `Diproses`, log penugasan tercatat; tiket selesai/ditolak tidak dapat ditugaskan. | Assignment ke petugas valid berhasil; status dan log diverifikasi. Assignment invalid/terminal tidak dicoba. | Lulus sebagian | Hasil_Uji_Smoke.md |
| TC-09 | FR-05, NFR-02 | Petugas A mencoba membuka/mengubah tiket milik Petugas B, lalu mencoba mengubah tiket terminal. | Akses ditolak; tiket terminal tidak berubah; tidak ada log perubahan palsu. | Petugas menerima HTTP 403 untuk tiket tanpa penugasan; POST pada tiket terminal menampilkan penolakan dan status tetap `Selesai`. Tiket milik petugas lain secara spesifik tidak diuji. | Lulus sebagian | Hasil_Uji_Smoke.md |
| TC-10 | FR-05 | Petugas yang benar menutup tiket: coba Selesai tanpa tanggapan, Ditolak tanpa catatan, lalu lengkapi syarat. | Dua input tidak lengkap ditolak; input lengkap menyimpan status terminal dan log; tiket tidak dapat diedit lagi. | Dua validasi wajib tampil; query MySQL memverifikasi status final dan tiga log (Diajukan, Diproses, Selesai). | Lulus smoke test | Hasil_Uji_Smoke.md |
| TC-11 | FR-06, NFR-02 | Warga A membuka ID tiket warga B secara langsung; lalu buka tiket miliknya. | Tiket B tidak diungkapkan; tiket milik A menampilkan status, kronologi, lampiran/tanggapan jika ada. | Warga melihat tiket dan tanggapan miliknya; ID tiket warga kedua menghasilkan HTTP 404. | Lulus smoke test | Hasil_Uji_Smoke.md |
| TC-12 | FR-07 | Admin membandingkan jumlah statistik dengan jumlah record tiap status; gunakan filter status dan pencarian. | Angka rekap sesuai query; filter/pencarian hanya menampilkan baris yang cocok. | Belum dijalankan | Belum diuji | Belum ada |
| TC-13 | NFR-01 | Jalankan 10 request dashboard pada dataset dan mesin yang dicatat; ukur waktu respons. | Setiap request ≤3 detik; catat median/maksimum dan kondisi uji. | 10 request dashboard admin loopback semuanya ≤3 detik; median 27,70 ms dan maksimum 39,62 ms. | Lulus pada kondisi lokal ini | Hasil_Uji_Smoke.md |
| TC-14 | NFR-03 | Review source jalur query berparameter dan output teks pengguna. | Input query dibind melalui PDO; keluaran dinamis di-escape; catat file/temuan review. | Belum dijalankan | Belum diverifikasi | Belum ada |
| TC-15 | NFR-04 | Periksa halaman login, dashboard, dan form pada viewport 360 px dan 1366 px. | Konten/aksi inti terbaca dan tidak ada horizontal overflow halaman yang menghalangi tugas. | Belum dijalankan | Belum diuji | Belum ada |

## Penanganan FAIL

Jika hasil aktual gagal: simpan bukti asli, tulis penyebab, buat/rujuk perubahan kode, ulangi test case terkait serta regresi yang terpengaruh, dan catat hasil ulang terpisah. Jangan mengganti FAIL menjadi PASS tanpa uji ulang.
