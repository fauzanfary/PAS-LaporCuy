# Diagram UML dan Arsitektur

Sumber diagram ditulis dalam Mermaid agar bisa dirender pada editor yang mendukung Mermaid. Render/export untuk laporan setelah memeriksa semua nama/status terhadap kode final; sumber ini bukan tangkapan layar hasil sistem.

## Use Case — UC-01

```mermaid
flowchart LR
    warga[Warga]
    petugas[Petugas]
    admin[Administrator]
    subgraph sistem["LaporWarga Tarakan"]
        login((Login))
        buat((Buat pengaduan))
        pantau((Pantau tiket dan riwayat))
        tanggapan((Baca tanggapan akhir))
        tindak((Tindak lanjuti tiket tugas))
        assign((Tugaskan petugas))
        rekap((Lihat rekap pengaduan))
        kelola((Kelola akun dan kategori))
    end
    warga --> login
    warga --> buat
    warga --> pantau
    warga --> tanggapan
    petugas --> login
    petugas --> tindak
    admin --> login
    admin --> assign
    admin --> rekap
    admin --> kelola
```

## Sequence — SD-01 pembuatan pengaduan

```mermaid
sequenceDiagram
    actor W as Warga
    participant B as Browser
    participant P as PHP (buat_aduan.php)
    participant DB as MySQL via PDO
    participant FS as Penyimpanan foto
    W->>B: Isi kategori, judul, deskripsi, lokasi, foto opsional
    B->>P: POST multipart/form-data
    P->>P: Validasi kolom dan kategori
    opt Foto disertakan
        P->>P: Periksa upload, MIME, ukuran <= 2 MiB
        P->>FS: Simpan foto dengan nama acak
    end
    P->>P: Buat nomor ADU-tahun-random
    P->>DB: INSERT complaint berstatus Diajukan
    DB-->>P: ID pengaduan
    P->>DB: INSERT complaint_log awal
    P-->>B: Redirect ke dashboard dengan nomor tiket
    B-->>W: Tampilkan konfirmasi tiket
```

## Data Model — ERD-01

```mermaid
erDiagram
    USERS {
        int id PK
        varchar nama
        varchar username UK
        varchar password_hash
        enum role
        varchar rt_rw
        timestamp created_at
    }
    CATEGORIES {
        int id PK
        varchar nama_kategori
        timestamp created_at
    }
    COMPLAINTS {
        int id PK
        varchar nomor_tiket UK
        int warga_id FK
        int petugas_id FK
        int category_id FK
        varchar judul
        text deskripsi
        varchar lokasi
        varchar lampiran_foto
        enum status
        text tanggapan_akhir
        timestamp created_at
        timestamp updated_at
    }
    COMPLAINT_LOGS {
        int id PK
        int complaint_id FK
        int user_id FK
        varchar status_baru
        text catatan
        timestamp created_at
    }
    USERS ||--o{ COMPLAINTS : "warga membuat"
    USERS o|--o{ COMPLAINTS : "petugas ditugaskan"
    CATEGORIES ||--o{ COMPLAINTS : "mengelompokkan"
    COMPLAINTS ||--o{ COMPLAINT_LOGS : "memiliki kronologi"
    USERS ||--o{ COMPLAINT_LOGS : "mencatat"
```

## Arsitektur — ARCH-01

```mermaid
flowchart TB
    subgraph actors["Pengguna"]
        warga[Browser Warga]
        petugas[Browser Petugas]
        admin[Browser Admin]
    end
    subgraph app["Laragon / Apache + PHP"]
        pages[Halaman PHP per role]
        auth[Session, role, CSRF, escaping]
        validation[Validasi input dan alur status]
        pdo[PDO prepared statements]
    end
    db[(MySQL: users, categories, complaints, complaint_logs)]
    upload[(File lokal uploads/bukti)]
    warga --> pages
    petugas --> pages
    admin --> pages
    pages --> auth
    auth --> validation
    validation --> pdo
    pdo <--> db
    validation --> upload
```

## Keputusan dan konsistensi

- Diagram menyatakan aktor dan relasi yang ada pada aplikasi; tidak memasukkan notifikasi, ekspor laporan, atau komponen yang belum ada.
- Penyimpanan gambar lokal terpisah dari database; database menyimpan nama file.
- `complaint_logs` menyimpan peristiwa status/catatan, bukan snapshot penuh setiap perubahan.
- Diagram Sequence menggambarkan alur normal; kegagalan validasi menghentikan proses simpan dan harus dibuktikan melalui test case.
