# Lampiran F — Risk Register

| ID | Pernyataan risiko | Kemungkinan | Dampak | Respons / mitigasi | Pemilik | Status |
|---|---|---|---|---|---|---|
| R-01 | Database/kredensial Laragon belum siap atau berbeda konfigurasi sehingga aplikasi gagal saat demo. | Sedang | Tinggi | Uji impor SQL dan koneksi lebih awal; dokumentasikan konfigurasi; siapkan database demo sintetis dan bukti log autentik; jangan mengklaim uji sebelum dijalankan. | Pengembang/mahasiswa | Ditangani untuk konfigurasi lokal yang diuji; cek ulang di mesin demo |
| R-02 | Password demo sederhana atau konfigurasi default dipakai di luar lokal sehingga akun dapat diambil alih. | Sedang | Tinggi | Batasi akun demo ke lokal, ubah password, jangan expose root/no-password, gunakan least privilege, dan jangan deploy publik tanpa hardening. | Pengembang/administrator | Terbuka |
| R-03 | Lampiran tidak pantas/berbahaya atau data sensitif terekspos melalui penyimpanan file lokal. | Sedang | Tinggi | Batasi MIME/ukuran, gunakan nama acak, jangan simpan data warga nyata saat demo, atur akses direktori dan retensi; lakukan review keamanan sebelum produksi. | Pengembang/administrator | Ditangani sebagian; kebijakan/scan produksi belum ada |
| R-04 | Ketidakkonsistenan status/penugasan atau manipulasi ID memungkinkan perubahan tiket tanpa wewenang. | Sedang | Tinggi | Validasi role dan kepemilikan di server, transaksi + row lock untuk update status, pencatatan log, dan regresi akses lintas akun (CR-01). | Pengembang | Ditangani sebagian; smoke regression tercatat, skenario tepi perlu dilanjutkan |

Skala kemungkinan/dampak menggunakan Rendah/Sedang/Tinggi secara kualitatif. Tinjau kembali berdasarkan hasil pengujian serta kondisi deploy yang sebenarnya.
