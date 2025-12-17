<?php
require_once __DIR__ . "/../assets/init.php";

// Hata mesajı
$error = $_GET["error"] ?? null;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "../assets/navbar.php"; ?>

<div class="container mt-5" style="max-width: 400px;">
    <div class="card shadow p-4">

        <h3 class="text-center mb-3">📝 Kayıt Ol</h3>

        <!-- 🔴 HATA MESAJLARI -->
        <?php if ($error): ?>
            <div class="alert alert-danger text-center">
                <?php
                switch ($error) {
                    case "empty":
                        echo "Tüm alanları doldurmalısın.";
                        break;
                    case "username":
                        echo "Kullanıcı adı 3–30 karakter arasında olmalıdır.";
                        break;
                    case "password":
                        echo "Şifre en az 6 karakter olmalıdır.";
                        break;
                    case "exists":
                        echo "Bu kullanıcı adı zaten kayıtlı.";
                        break;
                    default:
                        echo "Bir hata oluştu. Lütfen tekrar dene.";
                }
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register-check.php">
            <div class="mb-3">
                <label class="form-label">Kullanıcı Adı</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    minlength="3"
                    maxlength="30"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Şifre</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    minlength="6"
                    required
                >
            </div>

            <button class="btn btn-success w-100">Kayıt Ol</button>
        </form>

        <div class="text-center mt-3">
            <a href="login.php">Zaten hesabın var mı? Giriş yap</a>
        </div>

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

     
    </div>
</footer>

</body>
</html>
