<?php
require_once __DIR__ . "/../assets/init.php";

/* =========================
   🔐 LOGIN KONTROLÜ
========================= */
if (empty($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit;
}

/* =========================
   📊 RİSK KONTROLÜ
========================= */
$risk = $_SESSION["last_risk"] ?? null;

if ($risk === null) {
    header("Location: risk-test.php");
    exit;
}

/* =========================
   🎯 RİSK SEVİYESİ
========================= */
if ($risk < 15) {
    $seviye = "Düşük Risk";
    $renk = "success";
} elseif ($risk < 30) {
    $seviye = "Orta Risk";
    $renk = "warning";
} else {
    $seviye = "Yüksek Risk";
    $renk = "danger";
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sağlık Önerileri</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/health-project/assets/css/style.css">
</head>
<body>

<?php include "../assets/navbar.php"; ?>

<div class="container mt-5">

    <h2 class="fw-bold mb-3">Kişisel Sağlık Önerilerin</h2>

    <div class="alert alert-<?= $renk; ?>">
        <b>Risk Seviyen:</b> <?= $seviye; ?><br>
        Aşağıdaki öneriler riskini düşürmen için hazırlandı.
    </div>

    <!-- BESLENME -->
    <div class="card p-4 mb-4">
        <h4>🥗 Beslenme Önerileri</h4>
        <ul class="fs-5">
            <?php if ($risk < 15): ?>
                <li>Dengeli beslenmeye devam et</li>
                <li>Günde 2–2.5 litre su iç</li>
                <li>Fast-food’u sınırlı tut</li>
            <?php elseif ($risk < 30): ?>
                <li>Şekerli ve paketli gıdaları azalt</li>
                <li>Protein + sebze ağırlıklı beslen</li>
                <li>Günde en az 2.5 litre su iç</li>
            <?php else: ?>
                <li>Şekerli ve yağlı gıdalardan kaçın</li>
                <li>Kızartma yerine haşlama / ızgara</li>
                <li>Günde 3 litreye yakın su iç</li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- SPOR -->
    <div class="card p-4 mb-4">
        <h4>🏃 Spor Önerileri</h4>
        <ul class="fs-5">
            <?php if ($risk < 15): ?>
                <li>Haftada 2–3 gün hafif egzersiz</li>
                <li>Günlük 7–8 bin adım</li>
            <?php elseif ($risk < 30): ?>
                <li>Haftada 3 gün yürüyüş veya fitness</li>
                <li>Günlük 8–10 bin adım</li>
            <?php else: ?>
                <li>Haftada 4 gün tempolu yürüyüş</li>
                <li>Asansör yerine merdiven kullan</li>
                <li>Düzenli saatlerde hareket et</li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- RİSK AZALMA BİLGİSİ -->
    <div class="card p-4 mb-4 bg-light">
        <h4>📉 Bu Öneriler Ne Sağlar?</h4>

        <?php if ($risk >= 30): ?>
            <p class="fs-5">
                1 ay düzenli uygularsan riskin <b><?= $risk; ?></b> → 
                <b><?= max(0, $risk - 15); ?></b> seviyesine düşebilir.
            </p>
        <?php elseif ($risk >= 15): ?>
            <p class="fs-5">
                Riskin <b><?= $risk; ?></b> → 
                <b><?= max(0, $risk - 10); ?></b> seviyesine düşebilir.
            </p>
        <?php else: ?>
            <p class="fs-5">
                Riskin zaten düşük, bu alışkanlıklar seni korur 👍
            </p>
        <?php endif; ?>
    </div>

    <div class="d-flex gap-3 flex-wrap">
        <a href="police-karsilastirma.php" class="btn btn-success btn-lg">
            Poliçeleri Gör
        </a>

        <a href="risk-test.php" class="btn btn-primary btn-lg">
            Testi Yeniden Yap
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
