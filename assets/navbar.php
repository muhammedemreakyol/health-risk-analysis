<?php
require_once __DIR__ . "/init.php";

// Aktif sayfayı bul
$aktifSayfa = basename($_SERVER['PHP_SELF']);
$loggedIn   = $_SESSION["logged_in"] ?? false;
$username   = $_SESSION["username"] ?? null;
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">

    <a class="navbar-brand fw-bold" href="/health-project/">
      Sağlık Analizi
    </a>

    <!-- Hamburger -->
    <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navMenu"
            aria-controls="navMenu"
            aria-expanded="false"
            aria-label="Menüyü Aç/Kapat">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">

        <li class="nav-item">
          <a class="nav-link <?= ($aktifSayfa == 'index.php') ? 'active fw-bold' : '' ?>"
             href="/health-project/">
             Ana Sayfa
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= ($aktifSayfa == 'risk-test.php') ? 'active fw-bold' : '' ?>"
             href="/health-project/pages/risk-test.php">
             Risk Testi
          </a>
        </li>

        <?php if ($loggedIn): ?>
          <!-- GİRİŞ VARSA -->
          <li class="nav-item">
            <a class="nav-link <?= ($aktifSayfa == 'police-karsilastirma.php') ? 'active fw-bold' : '' ?>"
               href="/health-project/pages/police-karsilastirma.php">
               Poliçe Karşılaştırma
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link <?= ($aktifSayfa == 'oneri.php') ? 'active fw-bold' : '' ?>"
               href="/health-project/pages/oneri.php">
               Sağlık Önerileri
            </a>
          </li>

          <li class="nav-item dropdown ms-lg-3">
            <a class="nav-link dropdown-toggle fw-bold text-white"
               href="#"
               role="button"
               data-bs-toggle="dropdown">
               👤 <?= htmlspecialchars($username ?? "Kullanıcı"); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item text-danger"
                   href="/health-project/pages/logout.php">
                   🚪 Çıkış Yap
                </a>
              </li>
            </ul>
          </li>

        <?php else: ?>
          <!-- GİRİŞ YOKSA -->
          <li class="nav-item ms-lg-3">
            <a class="btn btn-outline-light btn-sm"
               href="/health-project/pages/login.php">
               Giriş Yap
            </a>
          </li>

          <li class="nav-item ms-2">
            <a class="btn btn-light btn-sm"
               href="/health-project/pages/register.php">
               Kayıt Ol
            </a>
          </li>
        <?php endif; ?>

      </ul>
    </div>

  </div>
</nav>
