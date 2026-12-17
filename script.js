
// 1. MATERIAL QIDIRISH
const search = document.getElementById("search");
const materialCards = document.querySelectorAll(".material-card");

search.addEventListener("input", function () {
    const searchText = this.value.toLowerCase().trim();

    materialCards.forEach(function (card) {
        const text = card.textContent.toLowerCase();

        if (text.includes(searchText)) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
});


// 2. KIRISH TUGMASI
const loginBtn = document.querySelector(".login");

loginBtn.addEventListener("click", function () {
    const name = prompt("Ismingizni kiriting:");

    if (name && name.trim() !== "") {
        alert("Xush kelibsiz, " + name + "!");
    } else {
        alert("Iltimos, ismingizni kiriting!");
    }
});


// 3. MATERIAL BATAFSIL TUGMALARI
const detailButtons = document.querySelectorAll(".material-card a");

detailButtons.forEach(function (button) {
    button.addEventListener("click", function (event) {
        event.preventDefault();

        const card = this.closest(".material-card");
        const title = card.querySelector("h3").textContent;
        const description = card.querySelector("p").textContent;

        alert(
            "Material: " + title +
            "\n\nMa'lumot: " + description
        );
    });
});


// 4. ALOQA FORMASI
const contactForm = document.querySelector(".contact form");

contactForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const name = this.querySelector(
        'input[type="text"]'
    ).value.trim();

    const email = this.querySelector(
        'input[type="email"]'
    ).value.trim();

    const message = this.querySelector(
        "textarea"
    ).value.trim();

    if (!name || !email || !message) {
        alert("Iltimos, barcha maydonlarni to'ldiring!");
        return;
    }

    alert(
        "Hurmatli " + name +
        ", xabaringiz qabul qilindi!\n" +
        "Elektron pochta: " + email
    );

    this.reset();
});


// 5. FANLARNI BOSISH
const subjects = document.querySelectorAll(".subject-grid div");

subjects.forEach(function (subject) {
    subject.style.cursor = "pointer";

    subject.addEventListener("click", function () {
        const fan = this.textContent.trim();

        alert(
            fan + " fani tanlandi!\n" +
            "Ushbu fan bo'yicha materiallarni tanlashingiz mumkin."
        );
    });
});


// 6. YANGILIKLAR
const newsCards = document.querySelectorAll(".news-grid article");

newsCards.forEach(function (news) {
    news.style.cursor = "pointer";

    news.addEventListener("click", function () {
        const title = this.querySelector("h3").textContent;
        const description = this.querySelector("p").textContent;

        alert(title + "\n\n" + description);
    });
});


// 7. SAHIFA YUKLANGANDA
window.addEventListener("load", function () {
    console.log("Pedagogik Metodik Markaz sayti muvaffaqiyatli yuklandi!");
});
    