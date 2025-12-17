<?php
require_once __DIR__ . "/../assets/init.php";

// Session değişkenlerini temizle
$_SESSION = [];

// Session cookie'yi de sil (güvenli logout)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Session'ı tamamen yok et
session_destroy();

// Risk cookie'sini sil
if (isset($_COOKIE["son_risk"])) {
    setcookie("son_risk", "", time() - 3600, "/");
}

// Login sayfasına yönlendir
header("Location: login.php");
exit;
