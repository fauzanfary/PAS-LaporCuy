# Laporan PAS Rekayasa Perangkat Lunak

## Halaman judul

**Sistem Pengaduan dan Tindak Lanjut Masyarakat**

**LaporWarga Tarakan**

Disusun oleh Ahmad Fauzan Al Ghifari (2440304012)

S1 Teknik Komputer, Fakultas Teknik

Universitas Borneo Tarakan

Mata Kuliah Rekayasa Perangkat Lunak (26TJ453025), Semester 5/Angkatan 2024

Dosen Pengampu: Kharis Hudaiby Hanif, S.Pd., M.Kom.

> Lengkapi tanggal, tempat, format halaman, dan identitas lain yang diminta dosen sebelum ekspor ke PDF.

## Ringkasan

LaporWarga Tarakan adalah prototipe sistem pengaduan untuk membantu warga mengirim dan memantau laporan masalah lingkungan/layanan masyarakat yang sebelumnya dapat tersebar melalui pesan pribadi. Sistem menyediakan tiga peran, yaitu warga, petugas, dan administrator. Warga mengirim laporan dengan kategori, judul, deskripsi, lokasi, serta foto bukti opsional berformat JPG/PNG maksimal 2 MB; sistem membentuk nomor tiket dan menyimpan riwayat awal. Administrator dapat mengelola akun dan kategori, memantau rekap status, serta menugaskan laporan kepada petugas. Petugas hanya melihat laporan yang ditugaskan kepadanya dan mencatat penyelesaian atau penolakan dengan tanggapan/catatan yang relevan. Warga dapat membaca status, tanggapan akhir, dan kronologi tiket miliknya.

Implementasi menggunakan PHP native, PDO prepared statements, MySQL, HTML, CSS, dan JavaScript tanpa framework aplikasi. Artefak paket mencakup requirement, empat diagram sumber, test case, matriks keterlacakan, risiko, dan CR-01. CR-01 memperketat penugasan dan transisi status agar hanya admin yang menentukan petugas dan petugas hanya mengubah tiket aktif yang ditugaskan kepadanya. Pemeriksaan sintaks PHP 7.4 telah dilakukan. Database MySQL 5.7.33 lokal berhasil diinisialisasi; sepuluh ID test case dijalankan melalui smoke test HTTP, tujuh lulus untuk skenario yang diuji, tiga lulus sebagian, dan lima belum diuji. Pengukuran NFR hanya berlaku untuk sepuluh request dashboard berurutan pada PHP built-in server loopback, bukan jaminan performa umum. Belum ada tangkapan layar atau pemeriksaan visual browser yang diklaim.

## Daftar isi

1. [BAB I — Pendahuluan](#bab-i--pendahuluan)
2. [BAB II — Analisis Kebutuhan](#bab-ii--analisis-kebutuhan)
3. [BAB III — Desain dan Arsitektur](#bab-iii--desain-dan-arsitektur)
4. [BAB IV — Implementasi / Produk](#bab-iv--implementasi--produk)
5. [BAB V — Pengujian dan Evaluasi](#bab-v--pengujian-dan-evaluasi)
6. [BAB VI — Bukti Proses Rekayasa](#bab-vi--bukti-proses-rekayasa)
7. [BAB VII — Penutup](#bab-vii--penutup)
8. [Referensi dan Lampiran](#referensi-dan-lampiran)

## BAB I — Pendahuluan

### 1.1 Latar belakang

Dalam skenario layanan warga tingkat kelurahan/RT, pengaduan yang dikirim melalui pesan pribadi dapat sulit ditelusuri kembali: warga tidak selalu mengetahui nomor laporan, siapa penanggung jawabnya, dan apakah tindak lanjut sudah dilakukan. Informasi tindak lanjut juga berisiko tercecer di percakapan yang berbeda. LaporWarga Tarakan dirancang sebagai prototipe alur pencatatan terpusat yang menghubungkan laporan, penugasan, status, tanggapan, dan kronologi.

Masalah tersebut menjadi konteks rancangan proyek ini, bukan klaim hasil survei lapangan. Validasi kebutuhan dengan warga atau petugas nyata masih perlu dilakukan sebelum sistem dipakai operasional.

### 1.2 Rumusan masalah

1. Bagaimana warga dapat mencatat pengaduan dan memeriksa perkembangannya melalui tiket?
2. Bagaimana administrator menetapkan petugas dan memantau rekap laporan?
3. Bagaimana akses dan perubahan status dibatasi serta dicatat agar tindak lanjut dapat ditelusuri?

### 1.3 Tujuan

- Membuat prototipe pencatatan pengaduan dengan kategori, tiket, dan lampiran foto terbatas.
- Memfasilitasi penugasan admin, tindak lanjut petugas, dan riwayat status.
- Menyediakan informasi status dan tanggapan bagi warga serta ringkasan status bagi admin.
- Mendokumentasikan desain, pengujian, risiko, perubahan, dan keterbatasan secara dapat ditelusuri.

### 1.4 Ruang lingkup

**In-scope:** autentikasi akun tiga peran; kategori; pengaduan dan tiket; unggah JPG/PNG maksimal 2 MB; penugasan admin; status Diajukan, Diproses, Selesai, Ditolak; tanggapan akhir; riwayat; ringkasan dashboard; pengelolaan akun/kategori; validasi sisi server.

**Out-of-scope:** aplikasi mobile native; notifikasi SMS/email/WhatsApp; peta/geocoding; moderasi otomatis; analitik lintas kelurahan; layanan produksi publik; pemulihan kata sandi mandiri; ekspor PDF/CSV; jaminan keamanan dan performa produksi.

## BAB II — Analisis Kebutuhan

### 2.1 Pemangku kepentingan

| ID | Pemangku kepentingan | Peran/kepentingan | Kebutuhan utama | Prioritas |
|---|---|---|---|---|
| ST-01 | Warga | Pelapor dan pemantau laporan | Membuat tiket, bukti, status, riwayat, tanggapan | Tinggi |
| ST-02 | Petugas | Menangani laporan yang ditugaskan | Melihat tugasnya, mencatat keputusan dan tindak lanjut | Tinggi |
| ST-03 | Administrator kelurahan | Mengatur pengguna/kategori dan distribusi tugas | Rekap, penugasan, pengelolaan akun/kategori | Tinggi |
| ST-04 | Dosen/penguji | Menilai kesesuaian proses dan artefak | Kebutuhan, desain, kode, uji, dan bukti yang konsisten | Sedang |

### 2.2 Kebutuhan fungsional

Requirement dan kriteria penerimaan terperinci berada pada [Matriks Requirement](../02_REQUIREMENT/Requirement_dan_Traceability.md).

### 2.3 Kebutuhan nonfungsional

Kebutuhan mencakup otorisasi peran dan kepemilikan, penyimpanan kata sandi berbentuk hash, prepared statements, pembatasan tipe/ukuran lampiran, waktu respons target lokal, serta tampilan responsif. Target yang belum diuji tidak dianggap tercapai.

### 2.4 Prioritas dan kriteria penerimaan

Prioritas tertinggi adalah alur inti warga → penugasan admin → tindak lanjut petugas → transparansi riwayat. Setiap requirement dihubungkan ke modul dan kasus uji pada matriks. Kriteria penerimaan yang terukur, termasuk respons halaman lokal ≤3 detik sebagai target uji, tercantum di artefak Requirement. Nilai aktual diisi sesudah pengujian.

## BAB III — Desain dan Arsitektur

### 3.1 Use Case Diagram

Sumber diagram: [Diagram Mermaid](../03_UML_ARSITEKTUR/Diagram.md), bagian Use Case. Aktor warga membuat dan memantau tiket; admin mengelola data, rekap, dan penugasan; petugas menangani laporan yang ditugaskan.

### 3.2 Sequence Diagram

Alur pembuatan pengaduan menjelaskan interaksi browser warga, aplikasi PHP, PDO/MySQL, penyimpanan foto, nomor tiket, dan log. Diagram sumber juga berada pada [Diagram Mermaid](../03_UML_ARSITEKTUR/Diagram.md).

### 3.3 Data Model

Skema inti terdiri atas `users`, `categories`, `complaints`, dan `complaint_logs`. Relasi kunci asing dan definisi kolom dapat diperiksa pada `database.sql`. Tabel `categories` memiliki `created_at` tambahan dari struktur ringkas kebutuhan awal.

### 3.4 Diagram Arsitektur

Browser mengirim permintaan ke halaman PHP; aplikasi menerapkan autentikasi/otorisasi, validasi, dan query PDO ke MySQL. Lampiran foto disimpan sebagai file pada `uploads/bukti/`, sedangkan nama file dicatat pada pengaduan. Diagram rinci ada di [Diagram Mermaid](../03_UML_ARSITEKTUR/Diagram.md).

### 3.5 Keputusan desain

- PHP native dipilih sesuai batasan tugas dan lingkungan Laragon; pemisahan modul dilakukan per peran.
- PDO dengan prepared statements digunakan untuk query parameter; output HTML menggunakan helper escaping.
- Foto disimpan sebagai file lokal agar isi biner tidak dimasukkan ke database.
- Log status terpisah dari tabel pengaduan untuk menyimpan kronologi.
- Perubahan status petugas dibatasi pada tiket yang ditugaskan kepadanya; transaksi dan row lock melindungi update status/penugasan yang sensitif.
- Jalur redirect autentikasi saat ini mengasumsikan base path `/laporwarga-tarakan`; deploy pada path berbeda memerlukan konfigurasi ulang.

## BAB IV — Implementasi / Produk

### 4.1 Teknologi

PHP native (diperiksa dengan PHP CLI 7.4.19), PDO, MySQL/MariaDB kompatibel, HTML5, CSS3, JavaScript vanilla, Laragon, dan Git. Tidak ada framework aplikasi yang digunakan.

### 4.2 Implementasi fungsi inti

- Login memverifikasi kata sandi dengan `password_verify`; role disimpan pada sesi dan dipakai middleware.
- Warga membuat tiket berkategori; lampiran opsional menerima MIME JPEG/PNG hingga 2 MB; nomor tiket memiliki awalan `ADU-` dan tahun.
- Admin mengelola akun/kategori, melihat jumlah status, dan menugaskan petugas.
- Petugas hanya dapat melihat tiket yang ditugaskan kepadanya; tiket aktif dapat diselesaikan atau ditolak dengan syarat isian.
- Riwayat tiket menampilkan perubahan dari tabel log.

### 4.3 Penanganan kondisi gagal

Validasi server menolak kategori yang tidak ada, kolom wajib kosong, format/ukuran file yang tidak memenuhi batas, akses role yang tidak sesuai, petugas yang tidak ditugaskan, dan perubahan tiket yang sudah ditutup. Koneksi database gagal menampilkan pesan umum. Perlu diuji pada database lokal untuk mengonfirmasi alur browser dan respons aktual.

### 4.4 Keterbatasan

Pengujian fungsional terbatas dan pengukuran waktu lokal tercatat pada BAB V; belum ada pemeriksaan visual browser/perangkat berbeda. Deployment mengasumsikan base path tetap, akun demo mempunyai kata sandi sederhana, seeder membuat akun awal, belum ada rate limiting, reset password, audit log untuk login, backup/retensi, antivirus, atau pengamanan infrastruktur produksi. Validasi MIME/ukuran tidak menggantikan pemindaian malware dan kebijakan penyimpanan file produksi.

## BAB V — Pengujian dan Evaluasi

### 5.1 Strategi pengujian

Gunakan pengujian black-box manual dengan MySQL lokal: jalankan skenario positif, negatif, otorisasi, validasi lampiran, transisi status, dan target performa. Siapkan data uji khusus, catat browser/versi PHP/DB, input, hasil aktual, waktu bila relevan, dan bukti asli. Hindari data pribadi warga nyata.

### 5.2 Test case dan hasil

Lima belas kasus uji tersedia di [Test Case](../05_TEST_EVIDENCE/Test_Case.md). Sepuluh ID telah dijalankan: tujuh lulus untuk cakupan yang diuji, tiga lulus sebagian, dan lima belum diuji. Rincian lingkungan, hasil, pembersihan data sintetis, dan batasan ada di [Hasil Uji](../05_TEST_EVIDENCE/Hasil_Uji_Smoke.md).

### 5.3 Defect dan perbaikan

CR-01 memperbaiki batas penugasan dan transisi status setelah ditemukan alur petugas sebelumnya dapat mengambil/menulis tiket yang bukan miliknya dan mengubah tiket tertutup. Smoke regression untuk assignment, tiket tanpa penugasan, syarat tanggapan/alasan, penyelesaian, dan status terminal lulus pada TC-08–TC-10. Pemeriksaan skenario invalid role/assignment dan atomic failure belum dilakukan.

### 5.4 Matriks keterlacakan

Requirement → modul/diagram → test case → bukti dipetakan pada [Requirement dan Traceability](../02_REQUIREMENT/Requirement_dan_Traceability.md).

### 5.5 Evaluasi

Source memenuhi pemeriksaan sintaks yang dijalankan; tujuh ID test case lulus pada cakupan yang diuji, tiga lulus sebagian, dan lima belum diuji. Belum ada pemeriksaan visual browser, dan NFR performa hanya diukur pada kondisi loopback yang dicatat. Tujuan fungsional belum dapat dinyatakan lulus sepenuhnya. Kesimpulan akhir harus mempertahankan batasan tersebut.

## BAB VI — Bukti Proses Rekayasa

### 6.1 Git dan konfigurasi

Riwayat proyek mencakup tiga commit fitur terdahulu, satu commit penyempurnaan kode, dan satu commit paket dokumentasi. Daftar SHA/author/subject serta catatan integritas kontribusi ada pada [Bukti Git](../07_GIT_EVIDENCE/Git_dan_Kontribusi.md). Verifikasi pemahaman dan kontribusi pribadi sebelum laporan final.

### 6.2 Manajemen risiko

Risk Register berisi empat risiko, kemungkinan, dampak, respons, pemilik, dan status pada [Risk Register](../06_RISK_MAINTENANCE/Risk_Register.md).

### 6.3 Pemeliharaan / Permintaan Perubahan

CR-01, dampak, perubahan, rencana regresi, hasil smoke regression terbatas, dan bukti tercatat di [CR-01](../06_RISK_MAINTENANCE/CR-01.md).

### 6.4 Log proses / kontribusi

Log commit disediakan untuk diverifikasi terhadap `git log`. Jangan menyimpulkan kontribusi individual dari commit tanpa mencocokkan author dan bukti kerja yang sebenarnya. Penggunaan bantuan AI perlu diungkap sesuai ketentuan dosen.

## BAB VII — Penutup

### 7.1 Kesimpulan

LaporWarga Tarakan telah dibentuk sebagai prototipe PHP/MySQL dengan modul warga, petugas, admin, dan dokumentasi kebutuhan/desain/pengujian. Source memenuhi pemeriksaan sintaks yang dijalankan; tujuh ID test case lulus pada cakupan yang diuji, tiga lulus sebagian, dan lima belum diuji. Belum ada pemeriksaan visual browser, dan NFR performa hanya diukur pada kondisi loopback yang dicatat. Tujuan fungsional belum dapat dinyatakan lulus sepenuhnya. Kesimpulan akhir harus mempertahankan batasan tersebut.

### 7.2 Saran / pengembangan berikutnya

Jalankan serta dokumentasikan semua test case pada Laragon; tambahkan proteksi CSRF pada setiap operasi perubahan data setelah tinjauan menyeluruh; sediakan konfigurasi base URL; lakukan hardening upload dan kredensial; tambahkan export laporan, notifikasi, backup, dan uji aksesibilitas/performa; validasi kebutuhan bersama calon pengguna sebelum penggunaan nyata.

## Referensi dan Lampiran

1. Program Studi Sarjana Teknik Komputer, Universitas Borneo Tarakan. *Buku Panduan PAS — Rekayasa Perangkat Lunak 2026*, khususnya bagian 4–10 dan Lampiran A–I.
2. PHP Documentation, *PDO::prepare* dan *password_verify*: https://www.php.net/manual/en/pdo.prepare.php dan https://www.php.net/manual/en/function.password-verify.php (diakses saat finalisasi perlu ditambahkan tanggal).
3. Mermaid, *Diagram Syntax*: https://mermaid.js.org/intro/ (diakses saat finalisasi perlu ditambahkan tanggal).

| Lampiran panduan | Artefak paket |
|---|---|
| A — Project Charter | [Project Charter](../02_REQUIREMENT/Requirement_dan_Traceability.md#lampiran-a--project-charter) |
| B — Stakeholder | Tabel Bab II bagian 2.1 |
| C — Requirement | [Requirement](../02_REQUIREMENT/Requirement_dan_Traceability.md) |
| D — Traceability | [Matriks](../02_REQUIREMENT/Requirement_dan_Traceability.md#matriks-keterlacakan) |
| E — Test Case | [Test Case](../05_TEST_EVIDENCE/Test_Case.md) |
| F — Risk Register | [Risiko](../06_RISK_MAINTENANCE/Risk_Register.md) |
| G — Change Request | [CR-01](../06_RISK_MAINTENANCE/CR-01.md) |
| H — Log Kontribusi | [Git dan kontribusi](../07_GIT_EVIDENCE/Git_dan_Kontribusi.md) |
| I — Refleksi Individu | [Panduan refleksi](../09_REFLEKSI/Panduan_Refleksi.md) |
