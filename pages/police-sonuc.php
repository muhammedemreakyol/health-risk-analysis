<?php
// Formdan gelen veriler
$harcama = isset($_POST['harcama']) ? (float)$_POST['harcama'] : 0;
$ilac    = isset($_POST['ilac']) ? (float)$_POST['ilac'] : 0;
$risk    = isset($_POST['risk']) ? (int)$_POST['risk'] : 0;

// Güvenlik: negatif değerleri engelle
$harcama = max(0, $harcama);
$ilac    = max(0, $ilac);

// Aylık ve yıllık toplam sağlık harcaması
$aylikToplam  = $harcama + $ilac;
$yillikToplam = $aylikToplam * 12;

// Poliçe primleri (AYLIK)
$ekonomikPrim = 350;
$standartPrim = 600;
$premiumPrim  = 900;

// Yıllık primler
$ekonomikYillik = $ekonomikPrim * 12;
$standartYillik = $standartPrim * 12;
$premiumYillik  = $premiumPrim * 12;

// -------------------------------------------------
// 1) RİSKE GÖRE ÖNERİLEN POLİÇE
// -------------------------------------------------
if ($risk < 15) {
    $riskSeviye = "Düşük Risk";
    $renk = "success";
    $onerilenPaket = "Ekonomik Paket";
    $onerilenPrimAylik = $ekonomikPrim;
    $onerilenPrimYillik = $ekonomikYillik;
} elseif ($risk < 30) {
    $riskSeviye = "Orta Risk";
    $renk = "warning";
    $onerilenPaket = "Standart Paket";
    $onerilenPrimAylik = $standartPrim;
    $onerilenPrimYillik = $standartYillik;
} else {
    $riskSeviye = "Yüksek Risk";
    $renk = "danger";
    $onerilenPaket = "Premium Paket";
    $onerilenPrimAylik = $premiumPrim;
    $onerilenPrimYillik = $premiumYillik;
}

// Sigortasız vs sigortalı tasarruf
$tasarruf = $yillikToplam - $onerilenPrimYillik;
if ($tasarruf < 0) {
    $tasarruf = 0;
}

// -------------------------------------------------
// 2) RİSKİ DÜŞÜRÜRSE SENARYOSU
// -------------------------------------------------
if ($risk >= 30) {
    $iyilesmisRisk = max(0, $risk - 15);
} elseif ($risk >= 15) {
    $iyilesmisRisk = max(0, $risk - 10);
} else {
    $iyilesmisRisk = max(0, $risk - 5);
}

// İyileşmiş riske göre yeni poliçe
if ($iyilesmisRisk < 15) {
    $iyilesmisPaket = "Ekonomik Paket";
    $iyilesmisYillik = $ekonomikYillik;
} elseif ($iyilesmisRisk < 30) {
    $iyilesmisPaket = "Standart Paket";
    $iyilesmisYillik = $standartYillik;
} else {
    $iyilesmisPaket = "Premium Paket";
    $iyilesmisYillik = $premiumYillik;
}

// Ekstra tasarruf
$ekstraTasarruf = 0;
if ($iyilesmisYillik < $onerilenPrimYillik) {
    $ekstraTasarruf = $onerilenPrimYillik - $iyilesmisYillik;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poliçe Sonuçları</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/health-project/assets/css/style.css">
</head>
<body>

<?php include "../assets/navbar.php"; ?>

<div class="container mt-5">

    <h2 class="fw-bold mb-4">Poliçe Hesaplama Sonuçları</h2>

    <!-- ÖNERİLEN POLİÇE -->
    <div class="card shadow-lg p-4 mb-4">
        <h4 class="text-<?= $renk; ?>">
            Risk Seviyeniz: <strong><?= $riskSeviye; ?> (Skor: <?= $risk; ?>)</strong>
        </h4>

        <p class="mt-3">
            Aylık sağlık gideriniz: <strong><?= $aylikToplam; ?> TL</strong><br>
            Yıllık toplam sağlık harcamanız (sigortasız): <strong><?= $yillikToplam; ?> TL</strong>
        </p>

        <hr>

        <h5>Önerilen Poliçe</h5>
        <p>
            <strong><?= $onerilenPaket; ?></strong><br>
            Aylık Prim: <strong><?= $onerilenPrimAylik; ?> TL</strong><br>
            Yıllık Prim: <strong><?= $onerilenPrimYillik; ?> TL</strong>
        </p>

        <p>
            Bu poliçe ile yıllık
            <strong class="text-success"><?= $tasarruf; ?> TL</strong>
            tasarruf edebilirsiniz.
        </p>
    </div>

    <!-- TÜM PAKETLER -->
    <div class="card shadow p-4 mb-4">
        <h5>Tüm Poliçelerin Yıllık Karşılaştırması</h5>

        <table class="table table-bordered mt-3 text-center">
            <thead>
                <tr>
                    <th>Paket</th>
                    <th>Aylık Prim</th>
                    <th>Yıllık Prim</th>
                    <th>Tasarruf</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Ekonomik</td>
                    <td>350 TL</td>
                    <td><?= $ekonomikYillik; ?> TL</td>
                    <td><?= max(0, $yillikToplam - $ekonomikYillik); ?> TL</td>
                </tr>
                <tr>
                    <td>Standart</td>
                    <td>600 TL</td>
                    <td><?= $standartYillik; ?> TL</td>
                    <td><?= max(0, $yillikToplam - $standartYillik); ?> TL</td>
                </tr>
                <tr>
                    <td>Premium</td>
                    <td>900 TL</td>
                    <td><?= $premiumYillik; ?> TL</td>
                    <td><?= max(0, $yillikToplam - $premiumYillik); ?> TL</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- RİSK DÜŞÜRME SENARYOSU -->
    <div class="card shadow p-4">
        <h5>Riskini Düşürürsen Ne Olur?</h5>

        <p>
            Yaşam tarzını iyileştirirsen risk skorun
            <strong><?= $risk; ?></strong> → <strong><?= $iyilesmisRisk; ?></strong>
            seviyesine düşebilir.
        </p>

        <p>
            Poliçen:<br>
            Şu an: <strong><?= $onerilenPaket; ?></strong><br>
            Sonra: <strong><?= $iyilesmisPaket; ?></strong>
        </p>

        <?php if ($ekstraTasarruf > 0): ?>
            <p>
                Bu sayede yıllık
                <strong class="text-success"><?= $ekstraTasarruf; ?> TL</strong>
                ek tasarruf edebilirsin.
            </p>
        <?php else: ?>
            <p>
                Riskin zaten düşük olduğu için mevcut poliçen avantajlı.
            </p>
        <?php endif; ?>

        <a href="police-karsilastirma.php?risk=<?= $risk; ?>" class="btn btn-primary mt-3">
            Yeni Hesaplama Yap
        </a>
    </div>

</div>

</body>
</html>
