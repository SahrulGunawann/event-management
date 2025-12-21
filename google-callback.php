<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/vendor/autoload.php';

requireLogin();

$cfg = Config::get('api')['google_calendar'];
$client = new Google_Client();
$client->setClientId($cfg['client_id']);
$client->setClientSecret($cfg['client_secret']);
$redirect = $cfg['redirect_uri'] ?: (getenv('APP_BASE_URL') . '/google-callback.php');
$client->setRedirectUri($redirect);

if (!isset($_GET['code'])) {
    echo "No code returned from Google.";
    exit;
}

try {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    if (isset($token['error'])) {
        throw new Exception('Token error: ' . json_encode($token));
    }

    $accessToken = $token['access_token'] ?? null;
    $refreshToken = $token['refresh_token'] ?? null;
    $expiresIn = isset($token['expires_in']) ? intval($token['expires_in']) : null;
    $scope = $token['scope'] ?? null;

    $expiresAt = $expiresIn ? date('Y-m-d H:i:s', time() + $expiresIn) : null;

    // Store tokens in google_tokens table, but adapt to actual schema (don't assume columns)
    $db = getDBConnection();
    $userId = intval($_SESSION['user_id'] ?? 0);

    // Inspect columns
    $colsStmt = $db->query("SHOW COLUMNS FROM google_tokens");
    $cols = array_map(function($r){ return $r['Field']; }, $colsStmt->fetchAll());

    $data = [];
    if (in_array('user_id', $cols)) $data['user_id'] = $userId;
    if (in_array('provider', $cols)) $data['provider'] = 'google';
    if (in_array('access_token', $cols)) $data['access_token'] = json_encode($token);
    if (in_array('refresh_token', $cols)) $data['refresh_token'] = $refreshToken;
    if (in_array('expires_at', $cols)) $data['expires_at'] = $expiresAt;
    if (in_array('scope', $cols)) $data['scope'] = $scope;

    // Determine whether a row exists for this user (by user_id if present)
    $exists = false;
    if (in_array('user_id', $cols)) {
        $check = $db->prepare('SELECT id FROM google_tokens WHERE user_id = ? LIMIT 1');
        $check->execute([$userId]);
        $exists = (bool)$check->fetchColumn();
    }

    if ($exists) {
        // Build UPDATE statement
        $sets = [];
        $params = [];
        foreach ($data as $k => $v) {
            if ($k === 'user_id') continue;
            $sets[] = "$k = ?";
            $params[] = $v;
        }
        $params[] = $userId;
        if (!empty($sets)) {
            $sql = "UPDATE google_tokens SET " . implode(', ', $sets) . ", updated_at = CURRENT_TIMESTAMP WHERE user_id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
        }
    } else {
        // Build INSERT statement
        $fields = array_keys($data);
        $placeholders = implode(', ', array_fill(0, count($fields), '?'));
        $sql = "INSERT INTO google_tokens (" . implode(', ', $fields) . ") VALUES (" . $placeholders . ")";
        $stmt = $db->prepare($sql);
        $stmt->execute(array_values($data));
    }

    // Redirect back to profile with success
    redirect('profile.php');

} catch (Exception $e) {
    error_log('Google callback error: ' . $e->getMessage());
    echo "Google auth failed: " . htmlspecialchars($e->getMessage());
    exit;
}
