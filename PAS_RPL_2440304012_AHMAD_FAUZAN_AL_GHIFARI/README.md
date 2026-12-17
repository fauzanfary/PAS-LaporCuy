# Paket PAS RPL — LaporCuy Tarakan

## Tentang aplikasi

LaporCuy Tarakan adalah aplikasi web untuk menerima pengaduan warga dan mencatat tindak lanjutnya.

## Isi folder

| Folder | Isi |
|---|---|
| `01_LAPORAN` | Laporan, diagram, dan gambar implementasi |
| `02_REQUIREMENT` | Kebutuhan sistem dan traceability |
| `03_UML_ARSITEKTUR` | Diagram sistem |
| `04_PRODUK_SOURCE` | Program PHP yang bisa dijalankan di Laragon |
| `05_TEST_EVIDENCE` | Test case dan hasil pengujian |
| `06_RISK_MAINTENANCE` | Risiko dan perubahan program |
| `07_GIT_EVIDENCE` | Catatan Git |
| `08_PRESENTASI` | PDF presentasi dan naskah video |
| `09_REFLEKSI` | Panduan refleksi |

## Cara menjalankan program

1. Salin isi folder `04_PRODUK_SOURCE` ke `C:\laragon\www\laporwarga-tarakan`.
2. Jalankan Apache dan MySQL di Laragon.
3. Impor `04_PRODUK_SOURCE/database.sql` ke phpMyAdmin.
4. Buka `http://localhost/laporwarga-tarakan/`.
5. Buka `http://localhost/laporwarga-tarakan/seed_users.php` satu kali.

## Akun demo

| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Petugas | `petugas1` | `petugas123` |
| Warga | `warga1` | `warga123` |

Warga dapat membuat akun sendiri melalui `register.php`. Akun petugas dan admin dibuat oleh admin.

## Urutan demo

1. Masuk sebagai warga dan buat pengaduan.
2. Masuk sebagai admin dan tugaskan pengaduan kepada petugas.
3. Masuk sebagai petugas dan beri tindak lanjut.
4. Kembali sebagai warga untuk melihat status dan tanggapan.

Data di paket ini adalah data demo. Jangan memakai password demo untuk server publik.
