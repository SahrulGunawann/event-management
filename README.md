# Event Management

Aplikasi manajemen event sederhana untuk kampus — membuat, mengelola, dan menyinkronkan acara dengan Google Calendar, mengirim notifikasi (email & web-push), serta menampilkan statistik dan laporan dasar.

## Fitur Utama

- Autentikasi: registrasi, login, profil pengguna.
- CRUD Event: buat, edit, lihat, dan hapus event.
- Sinkronisasi ke Google Calendar (OAuth2).
- Notifikasi: email (PHPMailer) dan Web Push (VAPID + service worker).
- Upload avatar pengguna (disimpan di `public/uploads/avatars`).
- Dashboard dan analytics sederhana (ringkasan event, sinkronisasi, laporan).
- Export & tugas terjadwal: beberapa skrip `scripts/` untuk sinkron, pengiriman, dan pembersihan.

## Teknologi

- PHP (native) + Composer
- MySQL / MariaDB
- Google API Client (`google/apiclient`)
- PHPMailer (`phpmailer/phpmailer`)
- Web Push (`minishlink/web-push`)
- Guzzle HTTP, PSR libraries
- Frontend: Bootstrap 5, Chart.js (grafik), service worker untuk push

## Struktur Folder (singkat)

- `public/` — file publik, endpoint, dan assets.
  - `public/uploads/avatars` — upload avatar pengguna.
- `config/` — konfigurasi aplikasi.
- `partials/` — potongan view (navbar, footer, event-card).
- `services/` — layanan seperti GoogleService, NotificationService, AnalyticsService.
- `models/` — model seperti `Event.php`.
- `scripts/` — skrip CLI/cron (sync, seed, broadcast, dsb).
- `logs/` — file log runtime.
- `vendor/` — dependensi Composer.
- `.env.example` — contoh variabel lingkungan (jangan commit rahasia ke repo).

## Persiapan & Instalasi (Lokal)

1. Clone repo dan masuk ke folder proyek:

```bash
git clone <repo-url>
cd event-management
```

2. Install dependensi PHP:

```bash
composer install
```

3. Buat file konfigurasi lingkungan: salin `.env.example` ke `.env` dan isi nilai yang diperlukan (DB, Google, SMTP, VAPID).

4. Import schema database:

```bash
mysql -u DB_USER -p DB_NAME < database.sql
```

5. Pastikan `public/` dijadikan DocumentRoot pada server (XAMPP/Laragon/Apache). Jika tidak memungkinkan, root `.htaccess` sudah menyediakan redirect ke `public/`.

6. Pastikan folder upload dapat ditulis oleh PHP (Windows: pastikan Apache user dapat menulis; Linux: `chown`/`chmod` sesuai).

## Variabel `.env` (penting)

Beberapa variabel utama yang perlu diisi di `.env` (lihat `.env.example`):

- `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
- `APP_BASE_URL` — base URL aplikasi, contoh: `http://localhost/event-management`
- Google OAuth: `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI`
- VAPID: `VAPID_PUBLIC_KEY`, `VAPID_PRIVATE_KEY`, `VAPID_SUBJECT`
- SMTP: `SMTP_HOST`, `SMTP_PORT`, `SMTP_USERNAME`, `SMTP_PASSWORD`, `EMAIL_FROM`, `EMAIL_FROM_NAME`

## Menjalankan dan Menguji

- Akses aplikasi via browser di `APP_BASE_URL` setelah server web dan database berjalan.
- Untuk mengirim notifikasi manual atau menjalankan pekerjaan latar: gunakan skrip di folder `scripts/`, contohnya:

```bash
php scripts/send_reminders.php
php scripts/sync_event_to_google.php
```

- Untuk pengujian Web Push pastikan `sw.js` terdaftar di `public/` dan `VAPID` sudah terkonfigurasi.

## Cron / Penjadwalan

Beberapa tugas dijalankan via cron / scheduled task (contoh skrip di `scripts/`):

- `send_reminders.php` — mengirim pengingat email/push
- `sync_event_to_google.php` — sinkronisasi event ke Google