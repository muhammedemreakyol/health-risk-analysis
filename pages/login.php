<?php
require_once __DIR__ . "/../assets/init.php";

// Zaten giriş yaptıysa ana sayfaya yönlendir
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
    header("Location: ../index.php");
    exit;
}

$hata = $_GET["error"] ?? null;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/health-project/assets/css/style.css">
</head>
<body>

<?php include "../assets/navbar.php"; ?>

<div class="container mt-5" style="max-width: 400px;">
    <div class="card shadow p-4">

        <h3 class="text-center mb-3">🔐 Giriş Yap</h3>

        <?php if ($hata): ?>
            <div class="alert alert-danger">
                Kullanıcı adı veya şifre hatalı!
            </div>
        <?php endif; ?>

        <form method="POST" action="login-check.php">
            <div class="mb-3">
                <label>Kullanıcı Adı</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Şifre</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100">Giriş Yap</button>
        </form>

    </div>
</div>
<!-- FOOTER -->
<footer class="site-footer mt-5">
    <div class="container text-center">
        <p class="mb-1 fw-bold">Sağlık Risk Analizi Projesi</p>
        <p class="mb-1">
            📧 info@saglikanalizi.com | ☎ 0555 555 55 55
        </p>
        <p class="small mb-0">
            © 2025 - Tüm Hakları Saklıdır
        </p>

        <!-- Yukarı çık butonu -->
        <button id="topBtn" class="btn btn-light btn-sm mt-3">
            ⬆ Yukarı Çık
        </button>
    </div>
</footer>

</body>
</html>
