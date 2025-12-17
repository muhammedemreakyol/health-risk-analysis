<?php

class RiskCalculator
{
    private int $yas;
    private string $cinsiyet;
    private float $boyCm;
    private float $kiloKg;
    private int $sigara;
    private int $spor;
    private int $su;

    private float $bmi = 0.0;
    private string $bmiDurum = "";
    private int $bmiRisk = 0;
    private string $bmiOneri = "";

    private int $yasRisk = 0;
    private int $cinsiyetRisk = 0;

    private int $toplam = 0;
    private string $rozet = "🟢";
    private string $riskSeviye = "Düşük Risk";
    private string $renk = "text-success";

    public function __construct(array $post)
    {
        // ✅ ZORUNLU ALAN KONTROLÜ
        $zorunluAlanlar = ["yas", "cinsiyet", "boy", "kilo", "sigara", "spor", "su"];

        foreach ($zorunluAlanlar as $alan) {
            if (!isset($post[$alan])) {
                throw new Exception("Eksik form verisi: $alan");
            }
        }

        // Encapsulation
        $this->yas      = (int)$post["yas"];
        $this->cinsiyet = (string)$post["cinsiyet"];
        $this->boyCm    = (float)$post["boy"];
        $this->kiloKg   = (float)$post["kilo"];
        $this->sigara   = (int)$post["sigara"];
        $this->spor     = (int)$post["spor"];
        $this->su       = (int)$post["su"];
    }

    // 🔥 Tek çağrı noktası
    public function calculate(): void
    {
        $this->validate();
        $this->calculateBmi();
        $this->calculateAgeRisk();
        $this->calculateGenderRisk();
        $this->calculateTotal();
        $this->calculateBadge();
    }

    // 🛡️ ERROR HANDLING
    private function validate(): void
    {
        if ($this->yas < 10 || $this->yas > 100) {
            throw new Exception("Yaş 10 ile 100 arasında olmalıdır.");
        }

        if ($this->boyCm < 120 || $this->boyCm > 230) {
            throw new Exception("Boy 120 ile 230 cm arasında olmalıdır.");
        }

        if ($this->kiloKg < 35 || $this->kiloKg > 200) {
            throw new Exception("Kilo 35 ile 200 kg arasında olmalıdır.");
        }

        if (!in_array($this->cinsiyet, ["erkek", "kadin"])) {
            throw new Exception("Cinsiyet bilgisi hatalı.");
        }
    }

    private function calculateBmi(): void
    {
        $boyM = $this->boyCm / 100;
        $this->bmi = $this->kiloKg / ($boyM * $boyM);

        if ($this->bmi < 18.5) {
            $this->bmiDurum = "Zayıf";
            $this->bmiRisk = 5;
            $this->bmiOneri = "Daha düzenli ve dengeli beslenerek kilo alman önerilir.";
        } elseif ($this->bmi < 25) {
            $this->bmiDurum = "Normal";
            $this->bmiRisk = 0;
            $this->bmiOneri = "Kilon ideal, mevcut yaşam tarzını koruman yeterli.";
        } elseif ($this->bmi < 30) {
            $this->bmiDurum = "Fazla Kilolu";
            $this->bmiRisk = 5;
            $this->bmiOneri = "Düzenli spor ve su tüketimi ile kilo vermen sağlığın için faydalı olur.";
        } else {
            $this->bmiDurum = "Obez";
            $this->bmiRisk = 15;
            $this->bmiOneri = "Kilo vermen sağlık açısından kritik. Bir diyetisyen desteği alabilirsin.";
        }
    }

    private function calculateAgeRisk(): void
    {
        $this->yasRisk = ($this->yas > 50) ? 10 : 0;
    }

    private function calculateGenderRisk(): void
    {
        $this->cinsiyetRisk = ($this->cinsiyet === "erkek") ? 5 : 0;
    }

    private function calculateTotal(): void
    {
        $this->toplam =
            $this->yasRisk +
            $this->cinsiyetRisk +
            $this->bmiRisk +
            $this->sigara +
            $this->spor +
            $this->su;
    }

    private function calculateBadge(): void
    {
        if ($this->toplam < 15) {
            $this->rozet = "🟢";
            $this->riskSeviye = "Düşük Risk";
            $this->renk = "text-success";
        } elseif ($this->toplam < 30) {
            $this->rozet = "🟡";
            $this->riskSeviye = "Orta Risk";
            $this->renk = "text-warning";
        } else {
            $this->rozet = "🔴";
            $this->riskSeviye = "Yüksek Risk";
            $this->renk = "text-danger";
        }
    }

    // 🔓 Getter’lar
    public function getToplam(): int { return $this->toplam; }
    public function getRozet(): string { return $this->rozet; }
    public function getRiskSeviye(): string { return $this->riskSeviye; }
    public function getRenk(): string { return $this->renk; }

    public function getBmi(): float { return $this->bmi; }
    public function getBmiDurum(): string { return $this->bmiDurum; }
    public function getBmiOneri(): string { return $this->bmiOneri; }

    public function getOneriSu(): string
    {
        return ($this->su > 0)
            ? "Günde en az 2 litre su içmelisin."
            : "Su tüketimin ideal.";
    }

    public function getOneriSigara(): string
    {
        return ($this->sigara > 0)
            ? "Sigara kullanımını bırakman riskini ciddi azaltır."
            : "Sigara kullanmıyorsun, çok iyi!";
    }

    public function getOneriSpor(): string
    {
        return ($this->spor == 0)
            ? "Haftada en az 2 gün spor yapman önerilir."
            : "Spor alışkanlığın yeterli seviyede.";
    }
}
