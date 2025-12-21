Event Management — README

## Overview

Sistem Manajemen Event Mahasiswa: PHP native + MySQL, integrasi Google Calendar, notifikasi (email / web-push), analytics dan grafik.

## Prerequisites

- PHP 8.x with `pdo_mysql` (or `pdo_sqlite` fallback)
- MySQL / MariaDB
- Composer
- A browser for UI and Google OAuth redirect

## Quick setup (local)

1. Clone the repo to your web root (Laragon / XAMPP):

git clone <repo> .

2. Install composer deps:

composer install

3. Copy and edit `.env` (do NOT commit secrets):

cp .env .env.local

# Edit .env.local and set DB\_\* and Google/SMTP keys

Important `.env` variables (example values — replace):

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

4. Import database schema:

mysql -u <user> -p < database.sql

or, using Docker / tools, import `database.sql` via client.

5. Seed demo data (optional):

php scripts/seed_dummy.php
php scripts/seed_more_events.php

6. Start local server (Laragon or built-in PHP server for quick test):

php -S localhost:8000 -t .

Then open http://localhost:8000 (or the path configured in `APP_BASE_URL`).

## Demo accounts

If you ran seed scripts, sample accounts may be created. If not, create:

- Admin: create user via register form and set role to `admin` in DB.
- User: register via UI.

## Core features & where to look

- Authentication: `register.php`, `login.php` (password_hash / password_verify)
- Events CRUD: `event-create.php`, `event-edit.php`, `event-handler.php`, `event-view.php`
- Models: `models/` (e.g. `Event.php`)
- Google Calendar integration: `google-auth.php`, `google-callback.php`, `services/GoogleService.php`
- API client (Eventbrite): `api/ApiClientEvent.php` (optional)
- Caching for external APIs: DB table `api_cache` (see `ApiClientEvent::cacheData`)
- Notifications: `services/NotificationService.php`, `notifications.php` and `scripts/send_reminders.php` (email / web push)
- Analytics: `services/AnalyticsService.php`, dashboard views in `views/dashboard/`

## Useful CLI scripts

- Sync single event to Google: `php scripts/sync_event_to_google.php <event_id> <user_id>`
- List events in Google for a user: `php scripts/list_google_events.php <user_id>`
- List calendars for a user: `php scripts/list_google_calendars.php <user_id>`
- Refresh Google cache (GUI): open `/google-refresh-cache.php` while logged-in
- Seed data: `php scripts/seed_dummy.php` (and other seed scripts)
- Send reminders: `php scripts/send_reminders.php --hours=24`

## About `api_cache` table

`api_cache` stores JSON responses from external API clients (Eventbrite, Google Calendar listing/events cache). Fields:

- `api_name` — identifier like `eventbrite`, `google_calendar_events`.
- `cache_key` — unique key for the request (e.g. md5 of params).
- `response_data` — raw JSON response.
- `expires_at` — TTL expiry.

To populate cache for Google Calendar: login with a user that connected Google, then open:

http://localhost/event-management/google-refresh-cache.php

This will fetch calendars & events and store responses in `api_cache`.

## Notes on requirements mapping

- Technology stack: PHP native + MySQL — implemented.
- OOP: services and models use classes (GoogleService, AnalyticsService, NotificationService).
- Auth: login/register present; Google OAuth implemented.
- CRUD: events & categories CRUD present.
- API integration: Google Calendar integrated; Eventbrite client included (optional).
- Notifikasi: NotificationService supports email & push storage; sw.js present for web-push.
- Grafik & analytics: Chart.js used in admin/user dashboards; `AnalyticsService` provides data and CSV export.

Remaining recommended improvements (optional but recommended to satisfy full assignment deliverables):

1. Documentation: include ERD image, architecture diagram, endpoint list — create `docs/` folder with images.
2. Demo accounts: include SQL dump with seeded admin/user credentials.
3. Web-push UI: ensure subscription flow (subscribe/unsubscribe) is enabled in profile page.
4. Persist `google_event_id` in `event_participants` to allow rollback (delete event on unregister).

## Help & debugging

- Logs: `logs/google_sync.log`, `logs/email.log`.
- If Google calendar events do not appear in UI, ensure you are viewing the same Google account and calendar (primary) and that the event was created under that account.
- For SMTP/email issues, check `logs/email.log` and `.env` SMTP settings.

If you want, I can next:

- (A) Generate a complete README + demo SQL dump with admin/user credentials, or
- (B) Add `google_event_id` column + logic to store/delete Google events on unregister, or
- (C) Add ERD + architecture diagrams into `docs/`.

Pick one and I'll implement it.
