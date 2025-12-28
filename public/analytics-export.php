<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../services/AnalyticsService.php';
require_once __DIR__ . '/../models/Event.php';

requireLogin();

$db = getDBConnection();
$analytics = new AnalyticsService($db);
$csv = $analytics->exportParticipantsCsv();
$csv = preg_replace("/\r\n|\n|\r/", "\r\n", $csv);
$bom = "\xEF\xBB\xBF";

$filename = 'event_participants_' . date('Y-m-d') . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: public');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Expires: 0');

echo $bom . $csv;
exit;
