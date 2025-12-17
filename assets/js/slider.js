// ==========================
// IMAGE SLIDER (JS KULLANIMI)
// ==========================

const sliderImage = document.getElementById("sliderImage");

if (sliderImage) {
    const images = [
        "/health-project/assets/img/IMG_6010.png",
        "/health-project/assets/img/IMG_6011.png",
        "/health-project/assets/img/IMG_6012.png"
    ];

    let index = 0;

    setInterval(() => {
        index = (index + 1) % images.length;
        sliderImage.src = images[index];
    }, 3000);
}

// ==========================
// MARQUEE KONTROL (DOM)
// ==========================

const marquee = document.querySelector(".marquee");

if (marquee) {
    marquee.addEventListener("mouseenter", () => {
        marquee.style.animationPlayState = "paused";
    });

    marquee.addEventListener("mouseleave", () => {
        marquee.style.animationPlayState = "running";
    });
}

// ==========================
// DEMO JS ETKİLEŞİM
// ==========================

const cards = document.querySelectorAll(".home-card");

cards.forEach(card => {
    card.addEventListener("click", () => {
        card.classList.toggle("border");
        card.classList.toggle("border-primary");
    });
});
