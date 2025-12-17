<?php
require_once __DIR__ . "/../assets/init.php";

// Sadece POST ile gelinsin
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = trim($_POST["password"] ?? "");

// 🔒 Boş kontrol
if ($username === "" || $password === "") {
    header("Location: register.php?error=empty");
    exit;
}

// 🔒 Username uzunluk kontrolü
if (strlen($username) < 3 || strlen($username) > 30) {
    header("Location: register.php?error=username");
    exit;
}

// 🔒 Şifre uzunluk kontrolü
if (strlen($password) < 6) {
    header("Location: register.php?error=password");
    exit;
}

// 🔍 Aynı kullanıcı var mı?
$stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->fetch()) {
    header("Location: register.php?error=exists");
    exit;
}

// 🔐 Şifreyi hashle
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// 💾 DB’ye kaydet
$stmt = $db->prepare("
    INSERT INTO users (username, password_hash)
    VALUES (?, ?)
");
$stmt->execute([$username, $passwordHash]);

// ✅ Kayıt başarılı → login
header("Location: login.php?registered=1");
exit;
