<?php
// show errors while developing
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$dsn = "mysql:host=localhost;dbname=lovejoy;charset=utf8mb4";
$db_user = "root";
$db_pass = ""; // leave blank unless you set a password in XAMPP

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Database Connection Failed: " . htmlspecialchars($e->getMessage()));
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
