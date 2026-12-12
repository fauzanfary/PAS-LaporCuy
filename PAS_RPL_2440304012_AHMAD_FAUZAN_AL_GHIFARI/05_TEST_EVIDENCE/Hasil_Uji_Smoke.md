# Hasil Uji Smoke — Catatan Eksekusi

## Lingkungan uji

- Tanggal: 12 Desember 2026 (waktu lokal UTC+08:00).
- Sistem: Windows / Laragon.
- PHP CLI dan built-in HTTP server: 7.4.19.
- MySQL: 5.7.33, database `laporwarga_tarakan`.
- URL uji: `http://127.0.0.1:8082/laporwarga-tarakan/`.
- Mekanisme: permintaan HTTP lokal melalui PowerShell `Invoke-WebRequest`, verifikasi baris terkait melalui MySQL CLI.
- Browser visual: tidak digunakan. Tidak ada screenshot yang diklaim.

Database proyek sebelumnya tidak ada, lalu dibuat dari `database.sql`; seeder membuat tiga akun demo. Kasus uji menggunakan data sintetis saja. Semua record tiket uji dan akun warga kedua dihapus setelah pengujian; database tersisa dengan tiga akun demo dan nol tiket uji. Bukti tekstual berikut merekam hasil aktual, bukan tangkapan layar.

## Hasil per kasus

| ID | Hasil yang dijalankan | Kesimpulan |
|---|---|---|
| TC-01 | Login warga, admin, dan petugas masing-masing membawa sesi ke dashboard role yang sesuai. | PASS untuk tiga role demo |
| TC-02 | Password salah menampilkan `Username atau password salah` dan tidak masuk dashboard. | PASS |
| TC-03 | Sesi warga yang meminta `admin/dashboard.php` menerima HTTP 403. | PASS |
| TC-04 | Form valid membuat tiket sintetis `ADU-2026-57ACF6`; query memverifikasi record, status awal, dan log pembuatan. | PASS untuk alur tanpa lampiran |
| TC-05 | POST tanpa kolom wajib menampilkan pesan `Semua kolom wajib diisi`. Kategori invalid dan verifikasi tidak adanya row tidak dijalankan pada skenario ini. | PASS sebagian |
| TC-08 | Admin menugaskan tiket `Diajukan` ke petugas valid; handler sukses, status menjadi `Diproses`, log penugasan tercatat. Uji akun invalid/tiket terminal tidak dijalankan. | PASS sebagian |
| TC-09 | Petugas menerima HTTP 403 saat membuka tiket belum ditugaskan. POST update pada tiket `Selesai` menampilkan penolakan dan status tetap `Selesai`. Tiket yang ditugaskan kepada petugas kedua tidak dibuat. | PASS sebagian |
| TC-10 | `Selesai` tanpa tanggapan dan `Ditolak` tanpa alasan masing-masing ditolak; petugas yang ditugaskan dapat menyelesaikan tiket dengan tanggapan, status akhir dan log tersimpan. | PASS |
| TC-11 | Warga melihat tiket dan tanggapan miliknya. ID tiket dari akun warga kedua menghasilkan HTTP 404. | PASS |
| TC-13 | Sepuluh GET dashboard admin berurutan semuanya berstatus HTTP 200 dan berada di bawah ambang 3 detik. | PASS hanya pada kondisi loopback ini |

### Pengukuran TC-13

Waktu per request (ms): `34.37, 30.01, 29.76, 32.14, 18.05, 25.63, 25.02, 39.62, 19.72, 19.95`. Median: **27.70 ms**; maksimum: **39.62 ms**. Pengukuran dilakukan dengan PHP built-in server dan MySQL pada mesin lokal, tanpa beban paralel. Angka ini bukan hasil produksi atau jaminan respons pada perangkat/jaringan lain.

## Kasus yang belum diuji

- TC-06/TC-07: unggah foto valid, format salah, dan file di atas 2 MiB.
- TC-12: kesesuaian semua angka rekap serta perilaku filter/pencarian di browser.
- TC-14: review menyeluruh jalur prepared statement/escaping.
- TC-15: pemeriksaan visual pada viewport 360 px dan 1366 px.

## Catatan kegagalan harness dan pembersihan

Pada satu percobaan awal, assertion test harness untuk TC-11 memeriksa frasa tanggapan yang berbeda dari teks aktual. Database menunjukkan transaksi penyelesaian berhasil dan nilai tanggapan tersimpan; assertion diperbaiki agar cocok dengan nilai yang benar-benar dikirim, lalu TC-11 dijalankan ulang dan lulus. Tidak ada perubahan kode aplikasi akibat mismatch assertion tersebut.

Setelah test, tiket sintetis bernomor `ADU-2026-...` dari pengujian (ID lokal 1–6) serta user `pas_test_warga2` dihapus. Pemeriksaan akhir menunjukkan tabel pengaduan kosong dan tiga akun demo hasil seeder masih tersedia. Tidak ada file foto yang diunggah atau screenshot yang dibuat.
