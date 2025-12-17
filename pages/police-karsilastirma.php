<?php
require_once __DIR__ . "/../assets/init.php";

/* =========================
   🔐 LOGIN KONTROLÜ
========================= */
requireLogin();

/* =========================
   📊 RİSK KONTROLÜ
========================= */
$risk = $_SESSION["last_risk"] ?? null;

if ($risk === null) {
    header("Location: risk-test.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poliçe Karşılaştırma</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/health-project/assets/css/style.css">
</head>
<body>

<?php include "../assets/navbar.php"; ?>

<div class="container mt-5">

    <h2 class="text-center fw-bold mb-3">
        Sağlık Sigortası Poliçe Karşılaştırma
    </h2>

    <p class="text-center text-muted mb-4">
        Sağlık riskine göre sana en uygun poliçe önerilmektedir.
    </p>

    <!-- RİSK BİLGİSİ -->
    <div class="alert alert-info text-center">
        <b>Mevcut Risk Skorun:</b> <?= htmlspecialchars($risk); ?>
    </div>

    <!-- FORM -->
    <div class="card p-4 mb-5">
        <form action="police-sonuc.php" method="POST">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">
                        Aylık sağlık harcaman (TL)
                    </label>
                    <input type="number" name="harcama"
                           class="form-control form-control-lg" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">
                        Aylık ilaç / doktor giderin (TL)
                    </label>
                    <input type="number" name="ilac"
                           class="form-control form-control-lg" required>
                </div>
            </div>

            <input type="hidden" name="risk" value="<?= $risk; ?>">

            <button class="btn btn-primary btn-lg w-100">
                Poliçe ve Tasarruf Analizini Göster
            </button>
        </form>
    </div>

    <!-- POLİÇE KARTLARI -->
    <h3 class="text-center fw-bold mb-4">Poliçe Paketleri</h3>

    <div class="row g-4">

        <!-- Ekonomik -->
        <div class="col-md-4">
            <div class="card border-success border-2 text-center">
                <div class="card-header bg-success text-white fw-bold">
                    Ekonomik Paket
                </div>
                <div class="card-body">
                    <h2 class="text-success">350₺ / Ay</h2>
                    <p>Düşük riskli bireyler için.</p>

                    <?php if ($risk < 15): ?>
                        <span class="badge bg-success">⭐ Sana Uygun</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Standart -->
        <div class="col-md-4">
            <div class="card border-warning border-2 text-center">
                <div class="card-header bg-warning fw-bold">
                    Standart Paket
                </div>
                <div class="card-body">
                    <h2 class="text-warning">600₺ / Ay</h2>
                    <p>Orta riskli bireyler için.</p>

                    <?php if ($risk >= 15 && $risk < 30): ?>
                        <span class="badge bg-warning text-dark">
                            ⭐ Sana Uygun
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Premium -->
        <div class="col-md-4">
            <div class="card border-danger border-2 text-center">
                <div class="card-header bg-danger text-white fw-bold">
                    Premium Paket
                </div>
                <div class="card-body">
                    <h2 class="text-danger">900₺ / Ay</h2>
                    <p>Yüksek riskli bireyler için.</p>

                    <?php if ($risk >= 30): ?>
                        <span class="badge bg-danger">⭐ Sana Uygun</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
