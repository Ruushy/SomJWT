<?php
// SomJWT Academy — Config
define('SITE_URL', 'http://localhost:8080');
define('DB_HOST',  'localhost');
define('DB_PORT',  3306);
define('DB_USER',  'root');
define('DB_PASS',  '987794'); // ← BEDEL
define('DB_NAME',  'somjwt_academy');

mysqli_report(MYSQLI_REPORT_OFF);
$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
if ($db->connect_error) { $db = null; }
if ($db) $db->set_charset('utf8mb4');

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
