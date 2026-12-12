# Lampiran H — Bukti Git dan Log Kontribusi

## Riwayat commit yang teramati

Riwayat berikut berasal dari output `git log --oneline` dan author aktual repository saat penyusunan paket. Tiga commit sebelumnya tercatat atas nama **Copilot**, sehingga tidak boleh diklaim sebagai kontribusi pribadi mahasiswa tanpa bukti yang mendukung.

| Urutan | SHA pendek | Author tercatat | Pesan commit |
|---|---|---|
| 1 | `b57f3d4` | Copilot | `chore: inisialisasi struktur proyek, skema database, dan koneksi PDO` |
| 2 | `d7b0e2d` | Copilot | `feat(warga): tambah fitur buat pengaduan, validasi file JPG/PNG, dan riwayat tiket` |
| 3 | `62483a8` | Copilot | `feat: tambah modul tindak lanjut petugas dan ringkasan admin` |

Perubahan antarmuka, CR-01, dan paket dokumentasi dibuat setelah tiga commit tersebut. Commit berikutnya memakai konfigurasi author Git lokal (`fauzanfary`) dan trailer Co-authored-by Copilot; penggunaan bantuan ini harus diungkap sesuai arahan dosen. Commit bukan pengganti bukti pemahaman atau kontribusi pribadi.

## Log kontribusi — perlu verifikasi mahasiswa

| Tanggal | Nama | Aktivitas/artefak | Commit/bukti | Verifikasi |
|---|---|---|---|---|
| Periksa `git log --format=fuller` | Copilot (author Git tercatat) | Fondasi aplikasi dan skema | `b57f3d4` | Bukan klaim kontribusi mahasiswa |
| Periksa `git log --format=fuller` | Copilot (author Git tercatat) | Modul warga | `d7b0e2d` | Bukan klaim kontribusi mahasiswa |
| Periksa `git log --format=fuller` | Copilot (author Git tercatat) | Modul petugas dan admin | `62483a8` | Bukan klaim kontribusi mahasiswa |
| Isi berdasarkan pengalaman nyata | Ahmad Fauzan Al Ghifari | Review, penyesuaian, demonstrasi, pengujian, dan penjelasan yang benar-benar dilakukan | Catat SHA/evidence yang sesuai | Perlu dilengkapi mahasiswa; jangan mengarang aktivitas |

## Perintah verifikasi

```powershell
git --no-pager log --format=fuller
git status --short
git show --stat --oneline <SHA>
```

Simpan output final atau tangkapan layar Git yang autentik di folder ini bila dibutuhkan. Periksa `.gitignore` agar upload uji dan data pribadi tidak masuk ke repository.
