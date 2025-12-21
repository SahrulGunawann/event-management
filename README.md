Event Management — README

## Ringkasan

Sistem Manajemen Event untuk mahasiswa: PHP native + MySQL, terintegrasi dengan Google Calendar, notifikasi (email / web-push), serta analytics dan grafik.

## Prasyarat

- PHP 8.x dengan ekstensi `pdo_mysql` (atau `pdo_sqlite` sebagai cadangan)
- MySQL / MariaDB
- Composer
- Browser untuk antarmuka dan redirect Google OAuth

## Setup cepat (lokal)

1. Clone repository ke web root Anda (Laragon / XAMPP):

git clone <repo> .

2. Install dependensi composer:

composer install

3. Salin dan edit `.env` (JANGAN commit secret):

cp .env .env.local

# Edit `.env.local` dan set variabel DB\_\* serta kunci Google/SMTP

Variabel `.env` penting (contoh — ganti dengan nilai Anda):

DB_HOST=localhost
DB_NAME=event_management
DB_USER=root
DB_PASS=

GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://localhost/event-management/google-callback.php

VAPID_PUBLIC_KEY=...
VAPID_PRIVATE_KEY=...
VAPID_SUBJECT=mailto:you@example.com

SMTP_HOST=smtp.example.com
SMTP_PORT=587
SMTP_USER=you@example.com
SMTP_PASS=supersecret
SMTP_FROM=you@example.com
SMTP_FROM_NAME="Event Management"

4. Import skema database:

mysql -u <user> -p < database.sql

atau, menggunakan Docker/alat lain, import `database.sql` via client.

5. Isi data demo (opsional):

php scripts/seed_dummy.php
php scripts/seed_more_events.php

6. Jalankan server lokal (Laragon atau built-in PHP server untuk uji cepat):

php -S localhost:8000 -t .

Buka http://localhost:8000 (atau path yang dikonfigurasi di `APP_BASE_URL`).

## Akun demo

Jika Anda menjalankan script seed, akun contoh mungkin sudah dibuat. Jika belum, buatlah:

- Admin: daftar melalui form register lalu ubah role menjadi `admin` di DB.
- User: daftar melalui antarmuka.

## Fitur inti & lokasi file terkait

- Otentikasi: `register.php`, `login.php` (menggunakan `password_hash` / `password_verify`)
- CRUD Event: `event-create.php`, `event-edit.php`, `event-handler.php`, `event-view.php`
- Model: direktori `models/` (mis. `Event.php`)
- Integrasi Google Calendar: `google-auth.php`, `google-callback.php`, `services/GoogleService.php`
- Client API (Eventbrite): `api/ApiClientEvent.php` (opsional)
- Caching untuk API eksternal: tabel DB `api_cache` (lihat `ApiClientEvent::cacheData`)
- Notifikasi: `services/NotificationService.php`, `notifications.php` dan `scripts/send_reminders.php` (email / web-push)
- Analytics: `services/AnalyticsService.php`, tampilan dashboard di `views/dashboard/`

## Skrip CLI berguna

- Sinkronkan satu event ke Google: `php scripts/sync_event_to_google.php <event_id> <user_id>`
- Daftar event di Google untuk user: `php scripts/list_google_events.php <user_id>`
- Daftar kalender untuk user: `php scripts/list_google_calendars.php <user_id>`
- Segarkan cache Google (GUI): buka `/google-refresh-cache.php` saat sudah login
- Seed data: `php scripts/seed_dummy.php` (dan skrip seed lainnya)
- Kirim pengingat: `php scripts/send_reminders.php --hours=24`

## Tentang tabel `api_cache`

Tabel `api_cache` menyimpan respons JSON dari client API eksternal (Eventbrite, cache listing/event Google Calendar). Kolom:

- `api_name` — identifier seperti `eventbrite`, `google_calendar_events`.
- `cache_key` — kunci unik untuk request (mis. md5 dari parameter).
- `response_data` — respons JSON mentah.
- `expires_at` — waktu kedaluwarsa (TTL).

Untuk mengisi cache Google Calendar: login dengan user yang sudah menghubungkan Google, lalu buka:

http://localhost/event-management/google-refresh-cache.php

Hal ini akan mengambil daftar kalender & event dan menyimpan respons ke `api_cache`.

## Pemetaan kebutuhan (requirements)

- Stack teknologi: PHP native + MySQL — sudah diimplementasikan.
- OOP: services dan models menggunakan kelas (GoogleService, AnalyticsService, NotificationService).
- Auth: login/register tersedia; Google OAuth diimplementasikan.
- CRUD: operasi CRUD untuk event & kategori tersedia.
- Integrasi API: Google Calendar terintegrasi; client Eventbrite disertakan (opsional).
- Notifikasi: `NotificationService` mendukung email & penyimpanan push; `sw.js` tersedia untuk web-push.
- Grafik & analytics: Chart.js digunakan di dashboard admin/user; `AnalyticsService` menyediakan data dan ekspor CSV.

Perbaikan yang direkomendasikan (opsional tetapi disarankan):

1. Dokumentasi: sertakan gambar ERD, diagram arsitektur, daftar endpoint — buat folder `docs/` dengan gambar.
2. Akun demo: sertakan dump SQL dengan kredensial admin/user yang diisi.
3. UI web-push: pastikan alur subscription (subscribe/unsubscribe) aktif di halaman profil.
4. Simpan `google_event_id` di `event_participants` untuk memungkinkan rollback (hapus event saat unregister).

## Bantuan & debugging

- Log: `logs/google_sync.log`, `logs/email.log`.
- Jika event Google Calendar tidak muncul di UI, pastikan Anda melihat akun Google dan kalender yang sama (primary) dan bahwa event dibuat di akun tersebut.
- Untuk masalah SMTP/email, periksa `logs/email.log` dan pengaturan SMTP di `.env`.

Jika Anda mau, saya bisa melanjutkan dengan:

- (A) Membuat README lengkap + SQL dump demo dengan kredensial admin/user, atau
- (B) Menambahkan kolom `google_event_id` + logika untuk menyimpan/menghapus event Google saat unregister, atau
- (C) Menambahkan ERD + diagram arsitektur ke folder `docs/`.

Pilih salah satu dan saya akan mengimplementasikannya.
