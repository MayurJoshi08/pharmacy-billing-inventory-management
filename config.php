<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('DB_SERVER')) {
define('DB_SERVER', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');    // lanuser password
    define('DB_NAME', 'mital_medical');
}

$con = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
