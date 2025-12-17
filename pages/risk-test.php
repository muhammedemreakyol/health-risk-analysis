<?php
$activePage = "risk-test";
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Risk Testi</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Özel CSS -->
    <link rel="stylesheet" href="/health-project/assets/css/style.css">
</head>
<body>

<?php include "../assets/navbar.php"; ?>

<div class="container mt-4">
    <h2>Sağlık Risk Testi</h2>
    <p>Aşağıdaki soruları cevaplayarak sağlık risk skorunu hesaplayabilirsin.</p>

    <div class="card p-4 mt-3">
        <form action="risk-sonuc.php" method="POST">

            <label class="form-label">Yaşınız:</label>
            <input type="number" name="yas" class="form-control" required>

            <label class="form-label mt-3">Cinsiyetiniz:</label>
            <select name="cinsiyet" class="form-select" required>
                <option value="erkek">Erkek</option>
                <option value="kadin">Kadın</option>
            </select>

            <label class="form-label mt-3">Boyunuz (cm):</label>
            <input type="number" name="boy" class="form-control" placeholder="Örn: 175" required>

            <label class="form-label mt-3">Kilonuz (kg):</label>
            <input type="number" name="kilo" class="form-control" placeholder="Örn: 70" required>

            <label class="form-label mt-3">Sigara kullanıyor musunuz?</label>
            <select name="sigara" class="form-select" required>
                <option value="0">Hayır</option>
                <option value="10">Evet</option>
            </select>

            <label class="form-label mt-3">Haftada kaç gün spor yapıyorsunuz?</label>
            <select name="spor" class="form-select" required>
                <option value="0">Hiç yapmıyorum</option>
                <option value="-5">1–2 gün</option>
                <option value="-10">3+ gün</option>
            </select>

            <label class="form-label mt-3">Günlük su tüketiminiz:</label>
            <select name="su" class="form-select" required>
                <option value="10">1 litreden az</option>
                <option value="0">1–2 litre</option>
                <option value="-5">2+ litre</option>
            </select>

            <button class="btn btn-primary mt-4 w-100">
                Risk Skorunu Hesapla
            </button>
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ FORM DOĞRULAMA (ÇOK İYİ – KALSIN) -->
<script>
document.querySelector("form").addEventListener("submit", function (e) {
    const yas  = parseInt(document.querySelector('input[name="yas"]').value);
    const boy  = parseInt(document.querySelector('input[name="boy"]').value);
    const kilo = parseInt(document.querySelector('input[name="kilo"]').value);

    let hata = "";

    if (yas < 10 || yas > 100) hata += "• Yaş 10–100 arasında olmalı\n";
    if (boy < 120 || boy > 230) hata += "• Boy 120–230 cm olmalı\n";
    if (kilo < 35 || kilo > 200) hata += "• Kilo 35–200 kg olmalı\n";

    if (hata) {
        e.preventDefault();
        alert("Hatalar:\n\n" + hata);
    }
});
</script>

</body>
</html>
