<?php
if (php_sapi_name() === 'cli-server') {
    define('BASE_URL', '/');
    define('_HOST_URL', '/');
} else {
    // If running from XAMPP or similar with the /Pharmacy/ folder
    define('BASE_URL', '/Pharmacy/');
    define('_HOST_URL', '/Pharmacy/');
}

// Absolute URL for Emails/External links
$isSecure = false;
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    $isSecure = true;
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https' || !empty($_SERVER['HTTP_X_FORWARDED_SSL']) && $_SERVER['HTTP_X_FORWARDED_SSL'] === 'on') {
    $isSecure = true;
}

$protocol = $isSecure ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('SITE_URL', $protocol . '://' . $host . BASE_URL);
