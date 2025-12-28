<?php
class NotificationService {
    private $db;
    private $emailEnabled;

    public function __construct($db = null) {
        $this->db = $db ?: getDBConnection();
        $this->emailEnabled = $this->getSMTPConfig() !== null;
    }

    public function savePushSubscription($userId, array $sub) {
        if (empty($sub['endpoint'])) {
            throw new Exception('Invalid subscription payload');
        }
        $endpoint = $sub['endpoint'];
        $p256dh = $sub['keys']['p256dh'] ?? ($sub['p256dh'] ?? '');
        $auth = $sub['keys']['auth'] ?? ($sub['auth'] ?? '');

        $sql = "INSERT INTO push_subscriptions (user_id, endpoint, p256dh_key, auth_key)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE p256dh_key = VALUES(p256dh_key), auth_key = VALUES(auth_key)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId, $endpoint, $p256dh, $auth]);
    }

    public function deletePushSubscription($userId, $endpoint) {
        $stmt = $this->db->prepare('DELETE FROM push_subscriptions WHERE user_id = ? AND endpoint = ?');
        $stmt->execute([$userId, $endpoint]);
        return $stmt->rowCount();
    }

    public function deleteAllPushSubscriptions($userId) {
        $stmt = $this->db->prepare('DELETE FROM push_subscriptions WHERE user_id = ?');
        $stmt->execute([$userId]);
        return $stmt->rowCount();
    }

    public function getUserNotifications($userId, $limit = 50, $includeRead = false) {
        $sql = 'SELECT * FROM notifications WHERE user_id = ?';
        if (!$includeRead) {
            $sql .= ' AND is_read = 0';
        }
        $sql .= ' ORDER BY created_at DESC LIMIT ' . intval($limit);
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markAsRead($notificationId, $userId) {
        $stmt = $this->db->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?');
        $stmt->execute([$notificationId, $userId]);
        return $stmt->rowCount();
    }

    public function createNotification($userId, $title, $message, $type = 'reminder', $relatedEventId = null, $sentVia = 'push', $emailMessage = null) {
        $sql = 'INSERT INTO notifications (user_id, title, message, type, related_event_id, sent_via, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)';
        $stmt = $this->db->prepare($sql);
        $status = 'pending';
        $sentVia = $sentVia ?: 'push';
        $stmt->execute([$userId, $title, $message, $type, $relatedEventId, $sentVia, $status]);
        $nid = $this->db->lastInsertId();
        $emailOk = false;
        $pushOk = false;
        try {
            $wantEmail = in_array(strtolower($sentVia), ['both', 'email'], true);
            if ($wantEmail && $this->emailEnabled) {
                $ustmt = $this->db->prepare('SELECT email, full_name FROM users WHERE id = ? LIMIT 1');
                $ustmt->execute([$userId]);
                $u = $ustmt->fetch(PDO::FETCH_ASSOC);
                if ($u && !empty($u['email']) && filter_var($u['email'], FILTER_VALIDATE_EMAIL)) {
                    $subject = ($title ?: 'Notification from events');
                    if (!empty($emailMessage)) {
                        $buttonUrl = null;
                        if (!empty($relatedEventId)) {
                            $buttonUrl = (defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'events/view.php?id=' . urlencode($relatedEventId);
                        }
                        $html = $this->renderEmailTemplate($subject, $emailMessage, 'Lihat Detail', $buttonUrl);
                        $text = strip_tags($emailMessage);
                    } else {
                        $body = '<p>' . nl2br(htmlspecialchars($message)) . '</p>';
                        $buttonUrl = null;
                        if (!empty($relatedEventId)) {
                            $buttonUrl = (defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'events/view.php?id=' . urlencode($relatedEventId);
                        }
                        $html = $this->renderEmailTemplate($subject, $body, 'Lihat Detail', $buttonUrl);
                        $text = strip_tags($body);
                    }
                    $emailOk = (bool)$this->sendEmail($u['email'], $u['full_name'] ?? null, $subject, $html, $text);
                }
            }
        } catch (Throwable $t) {
            $this->logEmail('createNotification email attempt failed for notif_id=' . $nid . ' user=' . $userId . ': ' . $t->getMessage());
        }

        try {
            $wantPush = in_array(strtolower($sentVia), ['both', 'push'], true);
            if ($wantPush) {
                $autoload = __DIR__ . '/../vendor/autoload.php';
                if (file_exists($autoload)) require_once $autoload;

                if (class_exists('Minishlink\\WebPush\\WebPush')) {
                    $cfg = Config::get('notification') ?? [];
                    $pub = $cfg['vapid_public_key'] ?? getenv('VAPID_PUBLIC_KEY');
                    $priv = $cfg['vapid_private_key'] ?? getenv('VAPID_PRIVATE_KEY');
                    if ($pub && $priv) {
                        $vapid = [
                            'subject' => 'mailto:' . (getenv('APP_EMAIL_FROM') ?: 'no-reply@localhost'),
                            'publicKey' => $pub,
                            'privateKey' => $priv,
                        ];

                        $webPush = new Minishlink\WebPush\WebPush(['VAPID' => $vapid]);

                        $sstmt = $this->db->prepare('SELECT endpoint, p256dh_key, auth_key FROM push_subscriptions WHERE user_id = ?');
                        $sstmt->execute([$userId]);
                        $subs = $sstmt->fetchAll(PDO::FETCH_ASSOC);

                        $payload = json_encode([
                            'title' => $title,
                            'body' => $message,
                            'url' => (defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'events/view.php?id=' . urlencode($relatedEventId),
                        ]);

                        foreach ($subs as $s) {
                            try {
                                $subscription = Minishlink\WebPush\Subscription::create([
                                    'endpoint' => $s['endpoint'],
                                    'publicKey' => $s['p256dh_key'],
                                    'authToken' => $s['auth_key'],
                                ]);
                                $report = $webPush->sendOneNotification($subscription, $payload);
                                if ($report && method_exists($report, 'isSuccess') && $report->isSuccess()) {
                                    $pushOk = true;
                                }
                            } catch (Throwable $se) {
                                $this->logEmail('WebPush send failed for user=' . $userId . ' endpoint=' . substr($s['endpoint'], 0, 100) . ' error=' . $se->getMessage());
                            }
                        }
                    } else {
                        $this->logEmail('VAPID keys not configured; skipping web-push for notif_id=' . $nid);
                    }
                } else {
                    $this->logEmail('Minishlink WebPush library not available; cannot send web-push for notif_id=' . $nid);
                }
            }
        } catch (Throwable $t) {
            $this->logEmail('createNotification webpush attempt failed for notif_id=' . $nid . ' user=' . $userId . ': ' . $t->getMessage());
        }

        try {
            if ($emailOk || $pushOk) {
                $ust = $this->db->prepare('UPDATE notifications SET status = ? WHERE id = ?');
                $ust->execute(['sent', $nid]);
            }
        } catch (Throwable $t) {
        }

        return $nid;
    }

    public function sendEventReminder($eventId, $hours = 24) {
        require_once __DIR__ . '/../models/Event.php';
        $eventModel = new Event();
        $event = $eventModel->getById($eventId);
        $ep = new EventParticipant();
        $participants = $ep->getParticipants($eventId);

        $sent = 0;
        $subject = 'Reminder: ' . ($event['title'] ?? 'Event') . ' dalam ' . intval($hours) . ' jam';
        $start = isset($event['start_date']) ? (new DateTime($event['start_date']))->format('d M Y H:i') : 'N/A';
        $location = $event['location'] ?? 'TBA';
        $bodyHtml = '<p>Halo,</p>' .
            '<p>Ini pengingat bahwa acara <strong>' . htmlspecialchars($event['title'] ?? 'Event') . '</strong> akan mulai pada <strong>' . htmlspecialchars($start) . '</strong>.</p>' .
            '<p>Lokasi: ' . htmlspecialchars($location) . '</p>' .
            '<p>Silakan cek detail acara pada dashboard.</p>' .
            '<p>Terima kasih.</p>';
        $bodyText = "Halo,\n\nIni pengingat bahwa acara '" . ($event['title'] ?? 'Event') . "' akan mulai pada " . $start . ".\nLokasi: " . $location . "\n\nSilakan cek detail acara pada dashboard.\nTerima kasih.";

        foreach ($participants as $p) {
            try {
                $title = 'Reminder: event approaching';
                $msg = 'Pengingat: mohon cek detail acara dan hadir sesuai jadwal.';
                $this->createNotification($p['user_id'], $title, $msg, 'reminder', $eventId, 'both');

                if (!empty($p['email']) && filter_var($p['email'], FILTER_VALIDATE_EMAIL)) {
                    $buttonUrl = (defined('APP_BASE_URL') ? APP_BASE_URL : '/') . 'events/view.php?id=' . urlencode($eventId);
                    $html = $this->renderEmailTemplate($subject, $bodyHtml, 'Lihat Detail', $buttonUrl);
                    $this->sendEmail($p['email'], $p['full_name'] ?? null, $subject, $html, $bodyText);
                }
                $sent++;
            } catch (Exception $e) {
                $this->logEmail('sendEventReminder error for user_id=' . ($p['user_id'] ?? 'unknown') . ': ' . $e->getMessage());
            }
        }
        return $sent;
    }

    private function getSMTPConfig(): ?array {
        $host = getenv('SMTP_HOST') ?: null;
        $user = getenv('SMTP_USER') ?: null;
        $pass = getenv('SMTP_PASS') ?: null;
        $port = getenv('SMTP_PORT') ?: null;
        $secure = getenv('SMTP_SECURE') ?: 'tls'; 
        $from = getenv('SMTP_FROM') ?: (getenv('SMTP_USER') ?: null);
        $fromName = getenv('SMTP_FROM_NAME') ?: 'Event Notifications';

        if (!$host || !$from) {
            return null; 
        }
        return [
            'host' => $host,
            'user' => $user,
            'pass' => $pass,
            'port' => $port ? intval($port) : ($secure === 'ssl' ? 465 : 587),
            'secure' => $secure,
            'from' => $from,
            'fromName' => $fromName,
        ];
    }

    private function ensurePHPMailerLoaded(): void {
        if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
            $autoload = __DIR__ . '/../vendor/autoload.php';
            if (file_exists($autoload)) {
                require_once $autoload;
            }
        }
    }

    public function sendEmail(string $toEmail, ?string $toName, string $subject, string $htmlBody, ?string $textBody = null): bool {
        $cfg = $this->getSMTPConfig();

        $this->ensurePHPMailerLoaded();
        if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
            $this->logEmail('PHPMailer not available; cannot send to ' . $toEmail);
            return false;
        }

        
        $fallbackFrom = getenv('APP_EMAIL_FROM') ?: ('no-reply@' . (getenv('APP_DOMAIN') ?: ($_SERVER['SERVER_NAME'] ?? 'localhost')));
        $fallbackFromName = getenv('APP_EMAIL_FROM_NAME') ?: 'Event Notifications';

        try {
            $mailer = new PHPMailer\PHPMailer\PHPMailer(true);
            $mailer->CharSet = 'UTF-8';

            $debug = (getenv('SMTP_DEBUG') === '1');
            if ($cfg !== null) {
                
                $mailer->isSMTP();
                $mailer->Host = $cfg['host'];
                $mailer->SMTPAuth = !empty($cfg['user']);
                $mailer->Username = $cfg['user'] ?? '';
                $mailer->Password = $cfg['pass'] ?? '';
                $mailer->SMTPSecure = strtolower($cfg['secure']) === 'ssl' ? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mailer->Port = $cfg['port'];

                
                $allowSelfSigned = getenv('SMTP_ALLOW_SELF_SIGNED');
                if ($allowSelfSigned === '1' || strtolower((string)$allowSelfSigned) === 'true') {
                    $mailer->SMTPOptions = [
                        'ssl' => [
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'allow_self_signed' => true,
                        ],
                    ];
                }

                $mailer->setFrom($cfg['from'], $cfg['fromName']);

                
                if ($debug) {
                    $mailer->SMTPDebug = 2; 
                    $mailer->Debugoutput = function ($str, $level) use ($toEmail) {
                        $path = __DIR__ . '/../logs/email.log';
                        @file_put_contents($path, date('c') . " SMTP DEBUG [" . ($toEmail ?? 'unknown') . "] " . trim($str) . PHP_EOL, FILE_APPEND | LOCK_EX);
                    };
                }
            } else {
                
                $mailer->isMail();
                $mailer->setFrom($fallbackFrom, $fallbackFromName);
                $this->logEmail('SMTP not configured; using mail() transport to send to ' . $toEmail);
            }

            $mailer->addAddress($toEmail, $toName ?: $toEmail);
            $mailer->Subject = $subject;
            $mailer->isHTML(true);
            $mailer->Body = $htmlBody;
            $mailer->AltBody = $textBody ?: strip_tags($htmlBody);

            $ok = $mailer->send();
            $this->logEmail('Email sent to ' . $toEmail . ' subject="' . $subject . '" ok=' . ($ok ? '1' : '0'));
            return $ok;
        } catch (Exception $e) {
            $this->logEmail('Email send failed to ' . $toEmail . ': ' . $e->getMessage());
            return false;
        } catch (Throwable $t) {
            $this->logEmail('Email send throwable to ' . $toEmail . ': ' . $t->getMessage());
            return false;
        }
    }

    private function renderEmailTemplate(string $subject, string $bodyHtml, ?string $buttonText = null, ?string $buttonUrl = null): string {
        $escapedSubject = htmlspecialchars($subject, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $buttonHtml = '';
        if (!empty($buttonText) && !empty($buttonUrl)) {
            $btnEscaped = htmlspecialchars($buttonText, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $urlEscaped = htmlspecialchars($buttonUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $buttonHtml = '<p style="text-align:center;margin:22px 0;"><a href="' . $urlEscaped . '" style="display:inline-block;padding:10px 18px;background:#0d6efd;color:#fff;border-radius:6px;text-decoration:none;font-weight:600;">' . $btnEscaped . '</a></p>';
        }

        $html = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . $escapedSubject . '</title></head><body style="font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;background:#f6f8fb;color:#111;margin:0;padding:0;">'
            . '<table width="100%" cellpadding="0" cellspacing="0" role="presentation"><tr><td align="center" style="padding:20px 10px;">'
            . '<table width="600" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(15,23,42,0.08);">'
            . '<tr><td style="padding:20px 24px;border-bottom:1px solid #eef2f7;">'
            . '<h1 style="margin:0;font-size:18px;color:#0d6efd;">' . $escapedSubject . '</h1>'
            . '</td></tr><tr><td style="padding:20px 24px;line-height:1.5;color:#334155;">'
            . $bodyHtml
            . $buttonHtml
            . '</td></tr><tr><td style="padding:14px 24px;background:#f8fafc;color:#94a3b8;font-size:12px;text-align:center;">&copy; ' . date('Y') . ' Event Management</td></tr>'
            . '</table></td></tr></table></body></html>';
        return $html;
    }

    private function logEmail(string $message): void {
        try {
            $logPath = __DIR__ . '/../logs/email.log';
            @file_put_contents($logPath, date('c') . ' ' . $message . "\n", FILE_APPEND | LOCK_EX);
        } catch (Throwable $t) {
            
        }
    }
}