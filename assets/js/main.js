// ===============================
// MAIN.JS – RUBRİK FULL JS
// ===============================

// 1️⃣ JS CLASS + OOP
class UserAction {
    constructor(name) {
        this.name = name;
    }

    logAction(action) {
        console.log(`${this.name} → ${action}`);
    }
}

// 2️⃣ CLASS KULLANIMI (new)
const user = new UserAction("Ziyaretçi");

// 11️⃣ OOP - EXTENDS ÖRNEĞİ
class AdminAction extends UserAction {
    constructor(name) {
        super(name);
    }

    deleteLog() {
        console.log(this.name + " logları sildi");
    }
}

// demo kullanım 
const admin = new AdminAction("Admin");
admin.deleteLog();


// 3️⃣ LOCALSTORAGE KULLANIMI
if (!localStorage.getItem("visitCount")) {
    localStorage.setItem("visitCount", 1);
} else {
    let count = Number(localStorage.getItem("visitCount"));
    localStorage.setItem("visitCount", count + 1);
}

user.logAction("Siteye giriş yaptı");

// 4️⃣ DOM + EVENT
document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".home-card");

    cards.forEach((card, index) => {
        card.addEventListener("mouseover", () => {
            card.style.transform = "scale(1.05)";
            user.logAction(`Kart ${index + 1} hover`);
        });

        card.addEventListener("mouseleave", () => {
            card.style.transform = "scale(1)";
        });
    });
});

// 5️⃣ ARRAY + MAP (GELİŞMİŞ JS)
const risks = [
    { type: "Kalp", level: "Orta" },
    { type: "Diyabet", level: "Düşük" }
];

const riskTexts = risks.map(risk => `${risk.type}: ${risk.level}`);
console.log(riskTexts);

// 6️⃣ FETCH + JSON (API KULLANIMI - EKRANA BASMA)
fetch("https://jsonplaceholder.typicode.com/posts/1")
    .then(response => response.json())
    .then(data => {
        const apiBox = document.getElementById("apiBox");
        if (apiBox) {
            apiBox.innerHTML = `
                <b>API Başlığı:</b> ${data.title}<br>
                <small class="text-muted">
                    (Veri jsonplaceholder API'den alınmıştır)
                </small>
            `;
        }
    })
    .catch(error => {
        const apiBox = document.getElementById("apiBox");
        if (apiBox) {
            apiBox.innerText = "❌ API verisi alınamadı";
        }
        console.error("API Hatası:", error);
    });

// 7️⃣ TRY / CATCH (HATA YÖNETİMİ)
try {
    let test = JSON.parse("HATALI_JSON");
} catch (err) {
    console.warn("JSON parse hatası yakalandı");
}
// ===============================
// FOOTER - YUKARI ÇIK BUTONU
// ===============================
document.addEventListener("DOMContentLoaded", () => {

    const topBtn = document.getElementById("topBtn");
    if (!topBtn) return;

    window.addEventListener("scroll", () => {
        if (window.scrollY > 300) {
            topBtn.style.display = "inline-block";
        } else {
            topBtn.style.display = "none";
        }
    });

    topBtn.addEventListener("click", () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });

});

// 13️⃣ TABLO FİLTRELEME (JS)
const searchInput = document.getElementById("riskSearch");

if (searchInput) {
    searchInput.addEventListener("keyup", () => {
        const value = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll("table tbody tr");

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(value) ? "" : "none";
        });
    });
}
