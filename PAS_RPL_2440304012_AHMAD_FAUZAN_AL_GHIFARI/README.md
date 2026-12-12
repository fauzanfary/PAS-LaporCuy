# Paket PAS RPL — LaporWarga Tarakan

**Judul:** Sistem Pengaduan dan Tindak Lanjut Masyarakat

**Mahasiswa:** Ahmad Fauzan Al Ghifari — 2440304012

**Program Studi:** S1 Teknik Komputer, Fakultas Teknik, Universitas Borneo Tarakan

**Mata Kuliah:** Rekayasa Perangkat Lunak (26TJ453025)

**Dosen Pengampu:** Kharis Hudaiby Hanif, S.Pd., M.Kom.

## Isi paket

| Folder | Isi |
|---|---|
| `01_LAPORAN/` | Laporan Bab I–VII dan indeks Lampiran A–I |
| `02_REQUIREMENT/` | Kebutuhan, kriteria penerimaan, dan matriks keterlacakan |
| `03_UML_ARSITEKTUR/` | Sumber empat diagram Mermaid yang dapat dirender |
| `04_PRODUK_SOURCE/` | Snapshot kode aplikasi, skema, dan petunjuk instalasi |
| `05_TEST_EVIDENCE/` | Kasus uji dan status hasil yang jujur |
| `06_RISK_MAINTENANCE/` | Risk Register dan CR-01 beserta rencana regresi |
| `07_GIT_EVIDENCE/` | Riwayat commit dan log kontribusi untuk diverifikasi |
| `08_PRESENTASI/` | Alur presentasi dan demo |
| `09_REFLEKSI/` | Panduan refleksi individu 300–500 kata |

## Menjalankan

Lihat [README proyek](../README.md) untuk langkah Laragon, impor database, konfigurasi PDO, dan akun demo awal. Snapshot yang dapat dipindahkan untuk pengumpulan berada di `04_PRODUK_SOURCE/`; ekstrak isi folder tersebut sebagai isi direktori proyek Laragon bernama `laporwarga-tarakan` agar rute `/laporwarga-tarakan` tetap sesuai.

## Status bukti dan integritas

- Pemeriksaan sintaks PHP 7.4 untuk seluruh source dan snapshot aplikasi telah dijalankan dan lulus.
- Database proyek diinisialisasi pada MySQL 5.7.33 lokal. Smoke test HTTP terbatas mencakup 10 ID kasus uji: tujuh lulus untuk seluruh skenario yang dijalankan dan tiga lulus sebagian. Cakupan termasuk login tiga role, penolakan akses, pembuatan tiket, assignment, penutupan tiket, pembatasan kepemilikan, dan pengukuran waktu dashboard.
- Lima ID test case masih **Belum diuji**; lihat [Test Case](05_TEST_EVIDENCE/Test_Case.md) dan [Hasil Uji](05_TEST_EVIDENCE/Hasil_Uji_Smoke.md) untuk cakupan dan batasan.
- Belum ada tangkapan layar atau hasil demo visual yang diklaim. Tambahkan bukti asli setelah menjalankan pengujian browser.
- Refleksi harus ditulis dan diverifikasi oleh mahasiswa sendiri berdasarkan pengalaman nyata.
- Tinjau konsistensi diagram, requirement, kode, hasil uji, identitas, referensi, dan kontribusi sebelum dikumpulkan.
- Bantuan AI digunakan dalam pengerjaan kode/dokumentasi; ikuti arahan dosen untuk pengungkapan penggunaan AI dan pastikan Anda memahami semua artefak.

## Checklist sebelum mengumpulkan

- [ ] Jalankan aplikasi dan database dari salinan final.
- [ ] Isi hasil aktual dan bukti setiap test case setelah menjalankan pengujian.
- [ ] Render/periksa diagram dan pastikan sesuai dengan implementasi final.
- [ ] Verifikasi nama, NPM, dosen, tanggal, referensi, dan commit dengan bukti Anda.
- [ ] Lengkapi refleksi 300–500 kata dengan pengalaman pribadi.
- [ ] Ambil tangkapan layar asli tanpa menyuntingnya agar tampak seperti hasil lain.
- [ ] Uji ulang regresi CR-01 dan catat PASS/FAIL beserta bukti aktual.
