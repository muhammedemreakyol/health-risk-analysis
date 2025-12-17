<?php
require_once __DIR__ . "/../assets/init.php";

// Sadece POST ile gelsin
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = trim($_POST["password"] ?? "");

// Boş kontrol
if ($username === "" || $password === "") {
    header("Location: login.php?error=1");
    exit;
}

// 🔍 Kullanıcıyı DB'den çek
$stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// ❌ Kullanıcı yoksa
if (!$user) {
    header("Location: login.php?error=1");
    exit;
}

// 🔐 Şifre doğrulama
if (!password_verify($password, $user["password_hash"])) {
    header("Location: login.php?error=1");
    exit;
}

// ✅ GİRİŞ BAŞARILI
$_SESSION["logged_in"] = true;
$_SESSION["user_id"]   = $user["id"];
$_SESSION["username"]  = $user["username"];

header("Location: ../index.php");
exit;
