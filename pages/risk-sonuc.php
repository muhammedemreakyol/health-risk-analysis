<?php
require_once __DIR__ . "/../assets/init.php";
require_once __DIR__ . "/../classes/RiskCalculator.php";

// ❌ Direkt URL ile gelinirse engelle
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: risk-test.php");
    exit;
}

$hata = null;

try {
    $calc = new RiskCalculator($_POST);
    $calc->calculate();

    $toplam = $calc->getToplam();
    
    // ✅ RİSK SONUCUNU VERİTABANINA KAYDET
if (isset($db)) {
    $stmt = $db->prepare("
        INSERT INTO risk_results (user_id, risk_score)
        VALUES (?, ?)
    ");

    $stmt->execute([
        $_SESSION["user_id"] ?? null,
        $toplam
    ]);
}


    // ✅ SESSION
    $_SESSION["last_risk"] = $toplam;

    // 🍪 COOKIE (30 gün)
    setcookie(
        "son_risk",
        $toplam,
        time() + (60 * 60 * 24 * 30),
        "/"
    );

    $rozet = $calc->getRozet();
    $risk_seviye = $calc->getRiskSeviye();
    $renk = $calc->getRenk();

    $bmi = $calc->getBmi();
    $bmi_durum = $calc->getBmiDurum();
    $bmi_oneri = $calc->getBmiOneri();

    $oneri_su = $calc->getOneriSu();
    $oneri_sigara = $calc->getOneriSigara();
    $oneri_spor = $calc->getOneriSpor();

} catch (Exception $e) {
    $hata = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Risk Sonucu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/health-project/assets/css/style.css">
</head>
<body>

<?php include("../assets/navbar.php"); ?>

<div class="container mt-4">

<?php if ($hata): ?>
    <div class="alert alert-danger shadow-sm">
        <b>Hata:</b> <?= htmlspecialchars($hata); ?>
        <div class="mt-3">
            <a href="risk-test.php" class="btn btn-primary">Geri Dön</a>
        </div>
    </div>
<?php else: ?>

    <div class="card shadow-lg p-4">

        <h2 class="<?= $renk; ?> fw-bold">
            <?= $rozet; ?> Sağlık Risk Seviyen: <?= htmlspecialchars($risk_seviye); ?>
        </h2>

        <p class="mt-3 fs-5">
            <b>Toplam Risk Puanın:</b> <?= $toplam; ?>
        </p>

        <hr>

        <h4>BMI Sonucun</h4>
        <p>
            <b>BMI:</b> <?= round($bmi, 2); ?> (<?= htmlspecialchars($bmi_durum); ?>)
        </p>
        <div class="alert alert-info">
            <?= htmlspecialchars($bmi_oneri); ?>
        </div>

        <hr>

        <h4>Kişisel Sağlık Önerilerin</h4>
        <ul class="fs-5">
            <li><?= htmlspecialchars($oneri_su); ?></li>
            <li><?= htmlspecialchars($oneri_sigara); ?></li>
            <li><?= htmlspecialchars($oneri_spor); ?></li>
        </ul>

        <hr>

        <div class="d-flex gap-3 flex-wrap">
            <a href="risk-test.php" class="btn btn-primary btn-lg">
                Tekrar Test Yap
            </a>
            <a href="police-karsilastirma.php" class="btn btn-success btn-lg">
                Poliçe Önerilerini Gör
            </a>
            <a href="oneri.php" class="btn btn-warning btn-lg">
                Önerileri Gör
            </a>
        </div>

    </div>

<?php endif; ?>

</div>

<!-- ✅ LOCAL STORAGE -->
<?php if (!$hata): ?>
<script>
    localStorage.setItem("last_risk", "<?= $toplam ?>");
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
