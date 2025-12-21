Email Notifications

- Configure SMTP in `.env`:

  - `SMTP_HOST=your.smtp.host`
  - `SMTP_PORT=587` (or `465` for SSL)
  - `SMTP_USER=your_username`
  - `SMTP_PASS=your_password`
  - `SMTP_SECURE=tls` (or `ssl`)
  - `SMTP_FROM=notifications@yourdomain.com`
  - `SMTP_FROM_NAME=Event Notifications`
  - `SMTP_ALLOW_SELF_SIGNED=1` (optional; allow self-signed certs)

- Test sending:

  - `php scripts/test_send_email.php you@example.com "Your Name"`

Fallback: If SMTP is not configured, the app will attempt to send via PHP `mail()` transport using PHPMailer. Delivery success depends on your OS/PHP mail setup.

- Reminders script:

  - `php scripts/send_reminders.php --hours=24`
  - Use `--dry-run` to list recipients without sending.

- Logs:
  - See `logs/email.log` for send statuses.
