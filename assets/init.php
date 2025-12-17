<?php
// SESSION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// VERİTABANI BAĞLANTISI
try {
    $db = new PDO(
        "mysql:host=localhost;dbname=health_project;charset=utf8mb4",
        "root",
        ""
    );
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

// LOGIN KONTROL
function requireLogin()
{
    if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
        header("Location: /health-project/pages/login.php");
        exit;
    }
}
