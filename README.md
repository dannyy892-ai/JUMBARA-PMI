# JUMBARA Registration System (PMI Semarang)

Sistem Pendaftaran dan Manajemen Kehadiran Peserta JUMBARA PMI Kota Semarang berbasis web yang modern, responsif, dan fungsional.

---

## 🔐 Akun Akses RESMI

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@pmisemarang.com` | `admin123` |
| **User (Ketua)** | `danny@email.com` | `danny123` |

---

## 🚀 Fitur Utama & Pembaruan
1.  **Dashboard Admin Modern**: Visualisasi statistik pendaftaran (Pending/Approved/Rejected) dan **Rekap 10 Tim Terakhir** yang mendaftar.
2.  **Manajemen Absensi (Admin)**: Kontrol kehadiran per anggota tim secara mudah.
3.  **Ekspor Data (Admin)**:
    -   **Ekspor PDF**: Laporan kehadiran tim yang siap cetak.
    -   **Ekspor Excel (CSV)**: Data absensi mentah untuk pengolahan lebih lanjut.
4.  **UX/UI Responsif**: Tata letak yang dioptimalkan untuk perangkat mobile maupun desktop dengan estetika premium (Blur effects, modern buttons, clean spacing).
5.  **Fix Kompatibilitas**: Perbaikan konfigurasi database untuk PHP versi terbaru (8.1 s/d 8.5) guna menghindari error *deprecation*.

---

## 🛠️ Informasi Teknologi
-   **Bahasa Pemrograman**: PHP (Laravel 10.x)
-   **Database**: MySQL (Laragon Local Environment)
-   **Frontend State**: Blade Templates, Bootstrap 5.3, FontAwesome 6, AOS (Animations)
-   **System Requirements**: PHP ^8.1, MySQL ^8.0

---

## 📂 Struktur Folder & Folderisasi
```text
jumbara-registration/
├── app/
│   ├── Http/Controllers/Admin/     # Logika khusus Admin (Dashboard, Absensi, Ekspor)
│   ├── Http/Controllers/           # Logika umum (Profile, Dashboard User)
│   ├── Models/                     # Representasi tabel database (User, Team, Member)
│   └── Exports/                     # Pengolahan ekspor data Excel/CSV
├── bootstrap/                       # Inisialisasi framework
├── config/                          # File konfigurasi (Database, Mail, dsb)
├── database/
│   ├── migrations/                  # Skema tabel database (DDL)
│   └── seeders/                     # Pengisian data awal (DML)
├── public/                          # Aset yang dapat diakses publik (CSS, JS, Images)
├── resources/
│   ├── views/                       # Template tampilan (Blade engine)
│   │   ├── admin/                   # Tampilan khusus menu admin
│   │   ├── auth/                    # Tampilan login dan registrasi
│   │   └── layouts/                 # Master layout (Header, Nav, Footer)
├── routes/                          # Definisi semua rute URL (web.php)
├── storage/                         # Log file, cache, dan file unggahan
├── .env                             # Konfigurasi variabel lingkungan (DB, APP_KEY)
└── jumbara.sql                      # Backup database utama (Root Directory)
```

---

## 🚀 Cara Menjalankan

1.  **Aktifkan Laragon**: Pastikan Apache dan MySQL dalam keadaan *Running*.
2.  **Siapkan Database**:
    *   Klik tombol **Terminal** di Laragon.
    *   Jalankan: `mysql -u root -e "CREATE DATABASE IF NOT EXISTS jumbara_registration;"`
    *   Impor data: `mysql -u root jumbara_registration < jumbara.sql`
3.  **Konfigurasi ENV**: Salin `.env.example` menjadi `.env` dan pastikan `DB_DATABASE=jumbara_registration`.
4.  **Jalankan Aplikasi**:
    ```bash
    php artisan serve
    ```
5.  **Akses Lokal**: Buka [http://localhost:8000](http://localhost:8000).

---

## 🌐 Membagikan Link Publik (Sharing)

Jika Anda ingin membagikan aplikasi ini agar bisa diakses oleh orang lain melalui internet, gunakan **Localtunnel**:

1.  Buka terminal baru (pastikan `php artisan serve` tetap jalan).
2.  Jalankan perintah:
    ```bash
    npx localtunnel --port 8000
    ```
3.  Salin link `.loca.lt` yang muncul dan bagikan.

> [!TIP]
> **Mengatasi Error 419 (Page Expired):**
> Jika Anda mengalami error 419 saat login melalui link publik, itu karena Laravel memblokir proxy yang tidak dikenal. Saya sudah mengaturnya di `TrustProxies.php`, namun pastikan Anda selalu mengakses link dengan protokol yang benar (HTTP/HTTPS) sesuai yang diberikan oleh tunnel.

---

*Dikembangkan dengan ❤️ untuk JUMBARA PMI.*
