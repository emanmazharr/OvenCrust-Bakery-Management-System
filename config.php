<?php

// Derive URLs from the current server environment so the admin works whether served
// via Apache (http://localhost/...) or PHP built-in server (http://localhost:8000/...).
$__scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$__host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$__docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
$__appRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..');
$__basePath = '/';
if ($__docRoot && $__appRoot && strpos($__appRoot, $__docRoot) === 0) {
  $__rel = str_replace('\\', '/', substr($__appRoot, strlen($__docRoot)));
  $__basePath = rtrim($__rel, '/') . '/';
}

define('BASE_URL', $__scheme . '://' . $__host . $__basePath);
define('ADMIN_URL', BASE_URL . 'admin/');
define('ADMIN_EXTERNAL_PHP_URL', ADMIN_URL . 'php-external-files/');
define('COMPANY_NAME', 'Bakery Management System - Tharu Group');

// MySQL Database Details
define('DB_SERVER', 	'localhost');
define('DB_USER', 		'root');
define('DB_PASSWORD', '');
define('DB_NAME', 		'tg_bms_db');
define('DB_PREFIX', 	'tg_');
// XAMPP MariaDB often runs on 3307 if 3306 is taken.
define('DB_PORT', 3307);

// Ensure any mysqli connections that omit the port (e.g. new mysqli(...)) use DB_PORT.
ini_set('mysqli.default_port', (string) DB_PORT);

// Site settings (edit these to change the displayed address / contact info)
define('SITE_ADDRESS_HTML', 'Kaduwela Road<br> Colombo, Sri Lanka');
define('SITE_MAP_URL', 'https://maps.app.goo.gl/bsPo5dmRfh7bW7q87');
define('SITE_EMAIL', 'bakery@ovencrust.lk');
define('SITE_PHONE', '+94 11 234 5678');
define('SITE_HOURS', '9AM - 11PM');
define('COPYRIGHT_YEAR', date('Y'));

// Don't show PHP notices/warnings in the browser (prevents "Notice: ..." banners).
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// Start session only once (prevents "session already active" notices)
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

date_default_timezone_set("Asia/Kolkata");

$db = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);
if ( mysqli_connect_errno() ) {
  die("Failed to connect to MySQL: " . mysqli_connect_error());
}