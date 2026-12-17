<?php
// 1. Umumiy sozlamalar va konstantalar
date_default_timezone_set('Asia/Tashkent');

const SAYT_NOMI = 'PEDAGOGIK METODIK MARKAZ';
const SAYT_SHIORI = 'Metodik materiallar portali';
const MUALLIF = 'Ism Familiya'; // O'z ism-familiyangizni yozing
const BOSHLANGAN_YIL = 2026;
const BOSHLANGAN_SANA = '2026-09-01';
const OQISH_TEZLIGI = 180; // 1 daqiqada o'qiladigan o'rtacha so'zlar soni

// 2. Statistika raqamlarini hisoblash
$materiallar = 1520;
$fanlar = 25;
$pedagoglar = 850;
$taqdimotlar = 310;
$jamiResurs = $materiallar + $taqdimotlar;

// Portal ochilganidan beri o'tgan kunlar soni
$kunlar = intdiv(time() - strtotime(BOSHLANGAN_SANA), 86400);

// 3. Yangiliklarning o'qish vaqtini hisoblash
$soz1 = 540;
$soz2 = 890;
$soz3 = 1250;

$vaqt1 = (int) ceil($soz1 / OQISH_TEZLIGI);
$vaqt2 = (int) ceil($soz2 / OQISH_TEZLIGI);
$vaqt3 = (int) ceil($soz3 / OQISH_TEZLIGI);

// 4. Footer uchun yil va server vaqti
$joriyYil = (int) date('Y');
$yillar = $joriyYil > BOSHLANGAN_YIL 
    ? BOSHLANGAN_YIL . '–' . $joriyYil 
    : (string) $joriyYil;
$tayyorlandi = date('d.m.Y H:i');
?>
<!doctype html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bosh sahifa — <?= SAYT_NOMI ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="logo">
        PEDAGOGIK MARKAZ
        <small><?= SAYT_SHIORI ?></small>
    </div>

    <nav>
        <a href="#">Bosh sahifa</a>
        <a href="#about">Markaz haqida</a>
        <a href="#materials">Materiallar</a>
        <a href="#subjects">Fanlar</a>
        <a href="#news">Yangiliklar</a>
        <a href="#contact">Aloqa</a>
    </nav>

    <button class="login">Kirish</button>
</header>

<section class="hero">
    <div class="hero-content">
        <span class="welcome">PEDAGOGLAR UCHUN ELEKTRON PLATFORMA</span>

        <h1>
            Zamonaviy ta'lim va
            <span>metodik resurslar</span>
            markazi
        </h1>

        <p>
            O'qituvchilar uchun dars ishlanmalari,
            metodik qo'llanmalar, taqdimotlar,
            testlar va elektron kutubxona.
        </p>

        <a href="#materials" class="main-btn">
            Materiallarni ko'rish →
        </a>
    </div>

    <div class="hero-picture">
        <img src="https://unsplash.com"
        alt="Ta'lim jarayoni">
    </div>
</section>

<section class="statistics">
    <div><h2><?= number_format($materiallar, 0, ',', ' ') ?>+</h2><p>Metodik materiallar</p></div>
    <div><h2><?= $fanlar ?>+</h2><p>Fan yo'nalishlari</p></div>
    <div><h2><?= number_format($pedagoglar, 0, ',', ' ') ?>+</h2><p>Pedagoglar</p></div>
    <div><h2><?= $kunlar ?> kun</h2><p>Portal faoliyati (Jami: <?= $jamiResurs ?>+ resurs)</p></div>
</section>

<section class="container" id="about">
    <h2 class="section-title">Markaz haqida</h2>
    <p class="description">
        <?= SAYT_NOMI ?> — pedagoglarning kasbiy
        rivojlanishi, tajriba almashishi va zamonaviy
        ta'lim resurslaridan foydalanishi uchun elektron platforma.
    </p>

    <div class="about-grid">
        <div class="about-card">
            <h3>Zamonaviy ta'lim</h3>
            <p>Yangi pedagogik texnologiyalar va metodlar.</p>
        </div>
        <div class="about-card">
            <h3>Elektron kutubxona</h3>
            <p>Foydali metodik adabiyotlar va qo'llanmalar.</p>
        </div>
        <div class="about-card">
            <h3>Pedagoglar hamkorligi</h3>
            <p>Tajriba almashish va o'zaro hamkorlik.</p>
        </div>
    </div>
</section>

<section class="materials" id="materials">
    <div class="container">
        <h2 class="section-title">Metodik materiallar</h2>
        <p class="description">
            O'zingizga kerakli o'quv materiallarini tanlang.
        </p>

        <input type="text" id="search" placeholder="Materiallarni qidirish...">

        <div class="material-grid" id="materialList">
            <div class="material-card">
                <div class="material-icon"></div>
                <h3>Dars ishlanmalari</h3>
                <p>Namunaviy dars rejalar va ishlanmalar.</p>
                <a href="#">Batafsil →</a>
            </div>

            <div class="material-card">
                <div class="material-icon"></div>
                <h3>Taqdimotlar</h3>
                <p>PowerPoint elektron taqdimotlari.</p>
                <a href="#">Batafsil →</a>
            </div>

            <div class="material-card">
                <div class="material-icon"></div>
                <h3>Test topshiriqlari</h3>
                <p>Bilimni tekshirish uchun testlar.</p>
                <a href="#">Batafsil →</a>
            </div>

            <div class="material-card">
                <div class="material-icon"></div>
                <h3>Metodik qo'llanmalar</h3>
                <p>O'qituvchilar uchun foydali qo'llanmalar.</p>
                <a href="#">Batafsil →</a>
            </div>

            <div class="material-card">
                <div class="material-icon"></div>
                <h3>Videodarslar</h3>
                <p>Video darslar va master-klasslar.</p>
                <a href="#">Batafsil →</a>
            </div>

            <div class="material-card">
                <div class="material-icon"></div>
                <h3>Elektron kitoblar</h3>
                <p>Elektron kutubxona materiallari.</p>
                <a href="#">Batafsil →</a>
            </div>
        </div>
    </div>
</section>

<section class="container" id="subjects">
    <h2 class="section-title">Fanlar bo'yicha katalog</h2>

    <div class="subject-grid">
        <div>Matematika</div>
        <div>Ona tili va adabiyot</div>
        <div>Tarix</div>
        <div>Kimyo</div>
        <div>Biologiya</div>
        <div>Informatika</div>
        <div>🇬🇧 Ingliz tili</div>
        <div>Fizika</div>
        <div>Tasviriy san'at</div>
        <div>Jismoniy tarbiya</div>
        <div>Musiqa</div>
        <div>Geografiya</div>
    </div>
</section>

<section class="news" id="news">
    <div class="container">
        <h2 class="section-title">Yangiliklar va e'lonlar</h2>

        <div class="news-grid">
            <article>
                <img src="https://unsplash.com" alt="Seminar">
                <h3>Pedagogik seminar</h3>
                <p>Zamonaviy pedagogik texnologiyalar bo'yicha seminar.</p>
                <small>O'qish vaqti: <?= $vaqt1 ?> daqiqa</small>
            </article>

            <article>
                <img src="https://unsplash.com" alt="Ta'lim">
                <h3>Yangi metodik tavsiyalar</h3>
                <p>O'qituvchilar uchun yangi metodik materiallar.</p>
                <small>O'qish vaqti: <?= $vaqt2 ?> daqiqa</small>
            </article>

            <article>
                <img src="https://unsplash.com" alt="Raqamli ta'lim">
                <h3>Raqamli ta'lim</h3>
                <p>Ta'limda axborot texnologiyalaridan foydalanish.</p>
                <small>O'qish vaqti: <?= $vaqt3 ?> daqiqa</small>
            </article>
        </div>
    </div>
</section>

<section class="contact" id="contact">
    <h2>Biz bilan bog'laning</h2>
    <p>Taklif va murojaatlaringizni yuboring.</p>

    <form>
        <input type="text" placeholder="Ismingiz" required>
        <input type="email" placeholder="Elektron pochta" required>
        <textarea placeholder="Xabaringiz"></textarea>
        <button type="submit">Xabar yuborish</button>
    </form>
</section>

<footer>
    <h2><?= SAYT_NOMI ?></h2>
    <p>Pedagoglar uchun yagona elektron metodik platforma</p>
    <p>© <?= $yillar ?> <?= SAYT_NOMI ?> • Muallif: <?= MUALLIF ?></p>
    <p><small>Sahifa serverda <?= $tayyorlandi ?> da tayyorlandi.</small></p>
</footer>

<script src="script.js"></script>
</body>
</html>
