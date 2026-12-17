# LaporCuy Tarakan

LaporCuy Tarakan adalah aplikasi web untuk membuat dan memantau pengaduan masyarakat.

## Pengguna aplikasi

- **Warga** membuat pengaduan, mengunggah bukti, dan melihat status laporan.
- **Petugas** melihat laporan yang ditugaskan dan memberi tindak lanjut.
- **Admin** mengelola pengguna, kategori, pengaduan, dan penugasan petugas.

## Cara menjalankan di Laragon

1. Salin folder `PAS_RPL_2440304012_AHMAD_FAUZAN_AL_GHIFARI/04_PRODUK_SOURCE/` ke `C:\laragon\www\laporwarga-tarakan`.
2. Jalankan Apache dan MySQL dari Laragon.
3. Buka phpMyAdmin, lalu impor file `database.sql`.
4. Periksa koneksi database di `config/db.php`.
5. Buka `http://localhost/laporwarga-tarakan/`.
6. Jalankan `seed_users.php` satu kali untuk membuat akun demo.

## Akun demo lokal

| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Petugas | `petugas1` | `petugas123` |
| Warga | `warga1` | `warga123` |

Akun warga baru dapat dibuat melalui halaman registrasi. Akun petugas dan admin dibuat oleh admin melalui menu Kelola Data.

## Struktur paket PAS

- `01_LAPORAN/` — laporan dan gambar pendukung.
- `02_REQUIREMENT/` — kebutuhan dan traceability.
- `03_UML_ARSITEKTUR/` — diagram sistem Mermaid.
- `04_PRODUK_SOURCE/` — source code aplikasi yang bisa dijalankan.
- `05_TEST_EVIDENCE/` — test case dan hasil pengujian.
- `06_RISK_MAINTENANCE/` — risiko dan change request.
- `07_GIT_EVIDENCE/` — bukti riwayat Git.
- `08_PRESENTASI/` — PDF presentasi dan naskah video.
- `09_REFLEKSI/` — panduan refleksi.

## Catatan

Data akun dan data pengaduan di paket ini adalah data demo. Jangan gunakan password demo untuk server yang dibuka ke internet.
