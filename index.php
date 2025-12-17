<?php
// Cookie'den son risk (yedek olarak)
$sonRiskCookie = $_COOKIE["son_risk"] ?? null;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sağlık Risk Analizi</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Özel CSS -->
    <link rel="stylesheet" href="/health-project/assets/css/style.css">
</head>
<body>

<?php include "assets/navbar.php"; ?>

<!-- 🔁 KAYAN YAZI -->
<div class="marquee-wrapper">
    <div class="marquee">
        🚨 Sağlık riskini öğren • Sana en uygun poliçeyi keşfet •
        Daha sağlıklı bir yaşam için ilk adımı at •
    </div>
</div>

<!-- HERO -->
<section class="hero text-center">
    <div class="container">
        <h1>Sağlık Risk Analizi</h1>
        <p>
            Sağlık riskini hesapla, yaşam tarzını iyileştir  
            ve sana en uygun sigorta poliçesini keşfet.
        </p>

        <a href="pages/risk-test.php" class="btn btn-light btn-lg mt-4">
            Risk Testine Başla
        </a>
    </div>
</section>

<!-- 🖼️ KAYAN RESİMLER -->
<div class="container my-4 text-center">
    <img
        id="sliderImage"
        src="/health-project/assets/img/IMG_6010.png"
        class="img-fluid rounded shadow w-100"
        style="max-height:450px; object-fit:cover;"
        alt="Sağlık görselleri">
</div>

<!-- 🔔 SON RİSK BİLGİSİ -->
<div class="container mt-4" id="sonRiskBox" style="display:none;">
    <div class="alert alert-info text-center shadow-sm">
        <b>Son ölçülen sağlık risk skorun:</b>
        <span id="sonRiskText"></span>
        <br>
        İstersen testi tekrar yaparak güncelleyebilirsin.
    </div>
</div>

<!-- ANA SAYFA KARTLAR -->
<div class="container my-5">
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card home-card p-4 text-center">
                <h4>🧪 Risk Testi</h4>
                <p>Yaş, kilo, yaşam tarzına göre sağlık riskini hesapla.</p>
                <a href="pages/risk-test.php" class="btn btn-primary">Teste Git</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card home-card p-4 text-center">
                <h4>📊 Poliçe Karşılaştırma</h4>
                <p>Riskine göre en uygun sağlık sigortasını gör.</p>
                <a href="pages/police-karsilastirma.php" class="btn btn-success">Poliçeleri Gör</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card home-card p-4 text-center">
                <h4>🥗 Sağlık Önerileri</h4>
                <p>Beslenme, spor ve yaşam tarzı önerileri al.</p>
                <a href="pages/oneri.php" class="btn btn-warning">Önerilere Git</a>
            </div>
        </div>

    </div>
</div>

<!-- 📊 TABLO -->
 <input
    type="text"
    id="riskSearch"
    class="form-control mb-3"
    placeholder="Risk türüne göre ara (kalp, diyabet)">

<div class="container my-5">
    <h4>📊 Örnek Risk Tablosu</h4>
    <table class="table table-bordered">
        <tr>
            <th>Risk Türü</th>
            <th>Durum</th>
        </tr>
        <tr>
            <td><b>Kalp</b></td>
            <td><i>Orta Risk</i></td>
        </tr>
        <tr>
            <td><u>Diyabet</u></td>
            <td><b>Düşük Risk</b></td>
        </tr>
    </table>
</div>
<!-- 🌐 API'DEN GELEN VERİ -->
<div class="container my-4">
    <div class="alert alert-secondary shadow-sm" id="apiBox">
        🔄 API’den veri yükleniyor...
    </div>
</div>


<!-- 🌍 IFRAME -->
<div class="container my-5">
    <h5>📍 Yakın Sağlık Kurumları</h5>
    <iframe
        src="https://www.google.com/maps?q=hospital&output=embed"
        width="100%"
        height="300"
        style="border:0;"
        loading="lazy">
    </iframe>
</div>

<!-- ✅ LOCALSTORAGE + COOKIE OKUMA -->
<script>
    const localRisk  = localStorage.getItem("last_risk");
    const cookieRisk = "<?= $sonRiskCookie ?>";

    const finalRisk = localRisk || cookieRisk;

    if (finalRisk) {
        document.getElementById("sonRiskText").innerText = finalRisk;
        document.getElementById("sonRiskBox").style.display = "block";
    }
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ HARİCİ JS  -->
<script src="/health-project/assets/js/slider.js"></script>
<script src="/health-project/assets/js/main.js"></script>

<!-- ⬆ Yukarı Çık Butonu -->
<button id="topBtn"
        class="btn btn-danger"
        style="position:fixed; bottom:20px; right:20px; display:none;">
    ⬆ Yukarı
</button>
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
