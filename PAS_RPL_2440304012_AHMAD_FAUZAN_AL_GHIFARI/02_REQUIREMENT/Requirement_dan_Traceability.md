# Requirement dan Traceability

## Lampiran A — Project Charter

| Elemen | Isi |
|---|---|
| Judul | Sistem Pengaduan dan Tindak Lanjut Masyarakat — LaporWarga Tarakan |
| Masalah utama | Pesan pribadi menyulitkan pelacakan status dan penanggung jawab pengaduan warga. |
| Pemangku kepentingan | Warga, petugas, administrator kelurahan; dosen/penguji sebagai evaluator. |
| Tujuan | Mencatat pengaduan, menugaskan petugas, melacak status/riwayat, dan melihat rekap. |
| In-scope | Login tiga peran, kategori, tiket, foto bukti, penugasan, status, tanggapan, riwayat, rekap. |
| Out-of-scope | Notifikasi eksternal, aplikasi mobile native, peta, penggunaan produksi, analitik lintas kelurahan. |
| Kriteria keberhasilan | Fitur inti memenuhi acceptance criteria dan lulus test case yang dijalankan dengan bukti asli. Kriteria ini belum dinyatakan tercapai sebelum uji. |
| Risiko utama | Database/deployment tidak tersedia saat demo; akun demo lemah; file lampiran dan data memerlukan perlindungan. |
| NPM / dua digit terakhir | 2440304012 / 12 |
| Nomor proyek hasil pemetaan | 12 — tema Layanan Masyarakat dan Komunitas (sesuai brief mahasiswa). |

## Functional Requirements

| ID | Sumber | Kebutuhan | Kriteria penerimaan terukur | Prioritas |
|---|---|---|---|---|
| FR-01 | ST-01–03 | Sistem mengautentikasi pengguna dan membatasi halaman berdasarkan role. | Kredensial benar mengarahkan ke dashboard role; salah ditolak; role lain mendapat HTTP 403 untuk halaman terproteksi. | Must |
| FR-02 | ST-01 | Warga membuat pengaduan berkategori dengan judul, deskripsi, dan lokasi; sistem membuat nomor tiket. | Data wajib kosong/kategori invalid ditolak; data valid tersimpan sebagai `Diajukan`, memiliki tiket `ADU-<tahun>-<6 hex>` dan log awal. | Must |
| FR-03 | ST-01 | Warga melampirkan foto bukti opsional dengan batas format dan ukuran. | JPG/JPEG/PNG hingga 2 MiB diterima; tipe lain atau ukuran di atas 2 MiB ditolak; file tidak wajib. | Must |
| FR-04 | ST-03 | Admin melihat rekap status, mengelola akun/kategori, dan menugaskan petugas ke tiket aktif. | Hanya admin dapat mengelola; assignment hanya ke akun role petugas dan tiket aktif; tiket `Diajukan` menjadi `Diproses`, log dicatat. | Must |
| FR-05 | ST-02 | Petugas menyelesaikan/menolak tiket yang ditugaskan kepadanya serta mencatat tanggapan/catatan. | Petugas hanya mengakses tiket miliknya berstatus `Diproses`; `Selesai` wajib tanggapan akhir; `Ditolak` wajib catatan alasan; status terminal tidak dapat diubah kembali. | Must |
| FR-06 | ST-01 | Warga melihat tiket dan riwayat miliknya, termasuk tanggapan akhir. | Tiket milik sendiri tampil dengan status, log kronologis, dan tanggapan; tiket milik warga lain tidak dapat dibaca. | Must |
| FR-07 | ST-03 | Admin melihat ringkasan jumlah tiket dan daftar pengaduan. | Dashboard menampilkan total serta jumlah per status dan informasi tiket/penugasan; pencarian/filter status mengubah baris yang tampak. | Should |

## Non-Functional Requirements

| ID | Sumber | Kebutuhan | Kriteria penerimaan terukur | Prioritas |
|---|---|---|---|---|
| NFR-01 | ST-01–03 | Halaman utama tiap role dapat digunakan dengan respons yang layak pada lingkungan lokal uji. | Pada dataset uji dan konfigurasi yang dicatat, waktu muat 10 request berurutan untuk dashboard ≤3 detik/request; laporkan median dan maksimum. Belum diukur. | Should |
| NFR-02 | ST-01–03 | Data dan operasi dibatasi sesuai role dan pemilik. | Percobaan akses tanpa sesi/role yang salah ditolak; petugas bukan penugas dan warga bukan pemilik tidak membaca/mengubah tiket. | Must |
| NFR-03 | ST-03 | Query dinamis menggunakan parameter binding dan data keluaran disaring sebagai HTML. | Review jalur query input memakai PDO prepared statements dan tampilan input pengguna menggunakan `e()`/escaping kontekstual yang sesuai; bukan jaminan audit keamanan produksi. | Must |
| NFR-04 | ST-01 | Antarmuka dasar tetap dapat dibaca/digunakan pada viewport desktop dan ponsel. | Periksa viewport lebar 360 px dan 1366 px; tidak ada scroll horizontal halaman untuk konten utama dan aksi inti tetap dapat dijangkau. Belum diverifikasi visual. | Should |

## Matriks keterlacakan

Hasil smoke test tekstual yang sudah diperoleh dicatat pada `05_TEST_EVIDENCE/Hasil_Uji_Smoke.md`; tangkapan layar dan bukti untuk kasus yang belum dijalankan tidak diklaim tersedia.

| Requirement | Desain / modul | Kasus uji | Bukti | Status |
|---|---|---|---|---|
| FR-01 | UC-01, `index.php`, `includes/auth.php` | TC-01, TC-02, TC-03 | Hasil HTTP tercatat di `Hasil_Uji_Smoke.md` | Lulus smoke test |
| FR-02 | SD-01, `warga/buat_aduan.php`, tabel `complaints` | TC-04, TC-05 | Hasil HTTP/DB tercatat di `Hasil_Uji_Smoke.md` | Lulus smoke test terbatas |
| FR-03 | `warga/buat_aduan.php`, `uploads/bukti/` | TC-06, TC-07 | Bukti upload belum dibuat | Belum diuji |
| FR-04 | UC-01, `admin/dashboard.php`, `admin/kelola.php` | TC-08 | Hasil HTTP/DB tercatat di `Hasil_Uji_Smoke.md` | Lulus assignment terbatas |
| FR-05 | UC-01, `petugas/dashboard.php`, `petugas/detail.php` | TC-09, TC-10 | Hasil HTTP/DB tercatat di `Hasil_Uji_Smoke.md` | Lulus regresi terbatas |
| FR-06 | `warga/dashboard.php`, `warga/detail.php`, `complaint_logs` | TC-11 | Hasil HTTP/DB tercatat di `Hasil_Uji_Smoke.md` | Lulus pemeriksaan kepemilikan terbatas |
| FR-07 | `admin/dashboard.php` | TC-12 | Bukti rekap/filter belum dibuat | Belum diuji |
| NFR-01 | ARCH-01, halaman dashboard | TC-13 | Waktu 10 request tercatat di `Hasil_Uji_Smoke.md` | Lulus pada loopback lokal saja |
| NFR-02 | `includes/auth.php`, pemeriksaan kepemilikan/assignment | TC-03, TC-09, TC-11 | Hasil HTTP tercatat di `Hasil_Uji_Smoke.md` | Lulus skenario yang diuji |
| NFR-03 | `config/db.php`, query PHP, helper `e()` | TC-14 (review kode) | Checklist review belum dibuat | Belum diverifikasi |
| NFR-04 | `assets/style.css`, seluruh halaman | TC-15 | Hasil viewport belum dibuat | Belum diuji |

## Lampiran D — Matriks keterlacakan

Tabel di atas memetakan setiap requirement ke modul/diagram, kasus uji, dan bukti. Isi kolom EV sesudah bukti aktual disimpan. Tandai PASS hanya setelah hasil aktual memenuhi kriteria penerimaan.
