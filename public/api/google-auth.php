<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../vendor/autoload.php';

requireLogin();

$cfg = Config::get('api')['google_calendar'];
$client = new Google_Client();
$client->setClientId($cfg['client_id']);
$client->setClientSecret($cfg['client_secret']);
 $redirect = $cfg['redirect_uri'] ?: (rtrim(getenv('APP_BASE_URL'), '/') . '/api/google-callback.php');
$client->setRedirectUri($redirect);
$client->addScope(Google_Service_Calendar::CALENDAR);
$client->setAccessType('offline');
$client->setPrompt('consent');

$authUrl = $client->createAuthUrl();
header('Location: ' . $authUrl);
exit;
