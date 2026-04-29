
<!doctype html>
<html lang="uz">
<head>
  <meta charset="utf-8">
  <title>E-Apteka | Sog‘lom hayot sari</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
 <header class="main-header">
  <!-- 1-qavat -->
  <div class="top-header">
    <div class="logo">
      <img src="images/logo.png" alt="E-Apteka">
      <span>E-Apteka</span>
    </div>
    <nav class="navbar">
      <ul>
        <li><a href="/e-apteka/public/index.php">Bosh sahifa</a></li>
        <li><a href="news/index.php">Yangiliklar</a></li>
        <li><a href="contact/index.php">Aloqa</a></li>
        <li><a href="dorilar_royxati/index.php">Dorilar ro‘yxati</a></li>

      </ul>
    </nav>
  </div>

  <!-- 2-qavat -->
  <div class="bottom-header">
    <nav class="navbar-bottom">
      <ul>
		  <li><a href="/e-apteka/public/login.php" class="btn btn-primary">Account</a></li>
      </ul>
    </nav>
  </div>

</header>

<!-- Banner + yozuv + qidiruv tugma -->
<section class="banner">
  <img src="images/banner.jpg" alt="Banner" class="banner-img">
  <div class="banner-text">
    <h1 class="slogan-title">Sog‘lig‘ingiz biz uchun muhim</h1>
    <p class="slogan-text">Eng sifatli dorilarni tez va arzon narxda buyurtma qiling</p>
    <a href="dorilar_royxati/index.php" style="padding:10px 20px; background:#3E1EE6; color:#fff; text-decoration:none;">
        Dorilarni ko‘rish </a>

  </div>
</section>

<section class="products-section">
  <h2>Ommabop dorilar</h2>
 <section class="products-section">
  <div class="products-container">
    
    <div class="product-card">
      <img src="images/Paracetamol.jpg" alt="Paracetamol">
      <h3>Paracetamol</h3>
      <p>Og‘riqni kamaytiruvchi va isitmani tushiruvchi dori.</p>
      <span>12 000 so‘m</span>
      <a href="/e-apteka/public/cabinet/cart_add.php?drug_id=1" class="btn-cart" style="display:inline-block; padding:6px 12px; background:#3E1EE6; color:#fff; border-radius:6px; text-decoration:none;">Savatga qo‘shish</a>
    </div>

    <div class="product-card">
      <img src="images/Aspirin.jpg" alt="Aspirin">
      <h3>Aspirin</h3>
      <p>Yengil og‘riqlar va shamollashda samarali vosita.</p>
      <span>10 000 so‘m</span>
      <a href="/e-apteka/public/cabinet/cart_add.php?drug_id=2" class="btn-cart" style="display:inline-block; padding:6px 12px; background:#3E1EE6; color:#fff; border-radius:6px; text-decoration:none;">Savatga qo‘shish</a>
    </div>

    <div class="product-card">
      <img src="images/Vitamin-C.jpg" alt="Vitamin-C">
      <h3>Vitamin C</h3>
      <p>Immunitetni mustahkamlaydigan tabiiy vitamin.</p>
      <span>18 000 so‘m</span>
      <a href="/e-apteka/public/cabinet/cart_add.php?drug_id=3" class="btn-cart" style="display:inline-block; padding:6px 12px; background:#3E1EE6; color:#fff; border-radius:6px; text-decoration:none;">Savatga qo‘shish</a>
    </div>

    <div class="product-card">
      <img src="images/Ibuprofen.jpg" alt="Ibuprofen">
      <h3>Ibuprofen</h3>
      <p>Og‘riq va yallig‘lanishni kamaytiruvchi samarali dori.</p>
      <span>15 000 so‘m</span>
      <a href="/e-apteka/public/cabinet/cart_add.php?drug_id=4" class="btn-cart" style="display:inline-block; padding:6px 12px; background:#3E1EE6; color:#fff; border-radius:6px; text-decoration:none;">Savatga qo‘shish</a>
    </div>

  </div>
</section>

	<section class="discounts-section">
  <h2>Aksiya va Chegirmalar</h2>
  <div class="discounts-container">

    <div class="discount-card">
      <img src="images/discount1.jpg" alt="Chegirma 1">
      <div class="discount-content">
        <h3>Paracetamol 20% chegirma!</h3>
        <p>Og‘riqni kamaytiruvchi va isitmani tushiruvchi vosita. Aksiyani qo‘ldan boy bermang!</p>
        <span class="discount-date">Amal qilish muddati: 10–31 Dekabr</span>
        <div class="timer" data-deadline="2025-12-31T23:59:59"></div>
        <a href="discount/index.php">Batafsil →</a>
      </div>
    </div>

    <div class="discount-card">
      <img src="images/discount2.jpg" alt="Chegirma 2">
      <div class="discount-content">
        <h3>Vitamin C – 1 sotib ol, 2-chi bepul!</h3>
        <p>Immunitetni mustahkamlaydigan tabiiy vitamin C uchun maxsus taklif.</p>
        <span class="discount-date">Amal qilish muddati: 15-25 Dekabr</span>
        <div class="timer" data-deadline="2025-12-25T23:59:59"></div>
       <a href="discount/index.php">Batafsil →</a>
      </div>
    </div>

    <div class="discount-card">
      <img src="images/discount3.jpg" alt="Chegirma 3">
      <div class="discount-content">
        <h3>Antiseptiklarga 30% chegirma</h3>
        <p>Qo‘l gigiyenasi uchun mo‘ljallangan antiseptiklar to‘plamiga super chegirmalar.</p>
        <span class="discount-date">Amal qilish muddati: 10-20 Dekabr</span>
        <div class="timer" data-deadline="2025-12-20T23:59:59"></div>
        <a href="discount/index.php">Batafsil →</a>
      </div>
    </div>

  </div>
</section>

<script>
function startCountdown() {
  const timers = document.querySelectorAll(".timer");

  timers.forEach(timer => {
    // Oldingi interval bo‘lsa, to‘xtatish
    if (timer.countdownInterval) clearInterval(timer.countdownInterval);

    const deadline = new Date(timer.getAttribute("data-deadline")).getTime();

    function updateTimer() {
      const now = new Date().getTime();
      const diff = deadline - now;

      if (diff <= 0) {
        timer.innerHTML = "⏰ Aksiya tugadi!";
        clearInterval(timer.countdownInterval);
        return;
      }

      const days = Math.floor(diff / (1000 * 60 * 60 * 24));
      const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((diff % (1000 * 60)) / 1000);

      timer.innerHTML = `⏳ ${days} kun, ${hours} soat, ${minutes} daqiqa, ${seconds} soniya qoldi`;
    }

    updateTimer();
    timer.countdownInterval = setInterval(updateTimer, 1000);
  });
}

// Sahifa yuklanganda ishga tushirish
document.addEventListener("DOMContentLoaded", startCountdown);
</script>

<!-- ===== FARMATSEFTIKA VA MEDITSINA YANGILIKLARI ===== -->
<section class="news-section">
  <div class="container">
    <h2>Farmatseftika va meditsina yangiliklari</h2>
    <p class="news-intro">So'nggi tadqiqotlar, dori yangiliklari va sog'liqni saqlash sohasidagi muhim xabarlar.</p>

    <div class="news-grid">
      <!-- Yangilik 1 -->
      <article class="news-card">
        <img src="images/news1.jpg" alt="Yangilik 1">
        <div class="news-body">
          <time class="news-date">2025-10-10</time>
          <h3>Yangi antibiotik samaradorligi oshdi</h3>
          <p>Olimlar yangi sinov natijasiga ko‘ra ma'lum bir antibiotik guruhining samaradorligi oshganini e'lon qildi...</p>
          <a class="read-more" href="login.php">Batafsil</a>
        </div>
      </article>

      <!-- Yangilik 2 -->
      <article class="news-card">
        <img src="images/news2.jpg" alt="Yangilik 2">
        <div class="news-body">
          <time class="news-date">2025-09-28</time>
          <h3>Immunomodulyatorlar bo‘yicha yangi yo‘l-yo‘riq</h3>
          <p>Ilg‘or tadqiqotlar immun tizimini rag‘batlantirishda yangi uslublarni ochib berdi...</p>
          <a class="read-more" href="login.php">Batafsil</a>
        </div>
      </article>

      <!-- Yangilik 3 -->
      <article class="news-card">
        <img src="images/news3.jpg" alt="Yangilik 3">
        <div class="news-body">
          <time class="news-date">2025-08-15</time>
          <h3>Qishda grippdan himoya: ekspert maslahatlari</h3>
          <p>Shifokorlar va farmatsevtlar qishda grippdan qanday himoyalanish bo‘yicha oddiy va samarali maslahatlarga ega...</p>
          <a class="read-more" href="login.php">Batafsil</a>
        </div>
      </article>
    </div> <!-- .news-grid -->

    <div class="news-footer">
      <a href="news/index.php" class="btn-outline">Barcha yangiliklarni ko‘rish</a>
    </div>
  </div>
</section>
<!-- ===== YANGILIKLAR TUGADI ===== -

<section class="map-section">
  <h2>Bizning manzil</h2>
  <p>📍 E-Apteka, Sirdaryo viloyati, Guliston shahri</p>

  <!-- Google xarita ichida ko‘rsatish -->
  <iframe
    src="https://www.google.com/maps?q=E-Apteka%20Guliston%20Sirdaryo&output=embed"
    width="100%"
    height="400"
    style="border:0; border-radius:10px;"
    allowfullscreen=""
    loading="lazy">
  </iframe>

  <!-- Tugma: Google Maps ilovasida yoki brauzerda ochish -->
  <div style="text-align:center; margin-top:10px;">
    <a href="https://www.google.com/maps?q=E-Apteka%20Guliston%20Sirdaryo"
       target="_blank"
       rel="noopener"
       style="background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:8px; font-weight:bold;">
      🔎 Google Maps’da ochish
    </a>
  </div>
</section>

 <!-- ===== FOOTER ===== -->
<footer class="footer">
  <div class="footer-container">
    <!-- 1-qism: Kontaktlar -->
    <div class="footer-column">
      <h3>Kontaktlar</h3>
      <p>100170, O'zbekiston,<br>Guliston sh., Turkiston ko'chasi 25.</p>
      <p>📅 Ish vaqti: dushanba-juma 09:00–18:00</p>
      <p>📧 @infoapteka.uz</p>
    </div>

    <!-- 2-qism: Biz haqimizda -->
    <div class="footer-column">
      <h3>Biz haqimizda</h3>
      <p><strong>Apteka.uz</strong> – barchasi sog‘liq uchun.</p>
      <p>
        Apteka.uz – O'zbekiston farmatsevtika sanoati bozorining keng segmentini
        qamrab olgan professional farmatsevtika portali.
      </p>
    </div>

    <!-- 3-qism: Foydali havolalar -->
    <div class="footer-column">
      <h3>Foydali havolalar</h3>
      <ul>
        <li><a href="#">Alifbo ko'rsatgichi</a></li>
        <li><a href="#">Biz haqimizda</a></li>
        <li><a href="#">Biz haqimizda mulohazalar</a></li>
        <li><a href="#">Matbuot biz haqimizda</a></li>
        <li><a href="#">Litsenziyalar</a></li>
        <li><a href="#">Maxfiylik siyosati</a></li>
        <li><a href="#">Bizning mutaxassislar</a></li>
        <li><a href="#">Biz bilan bog‘lanish</a></li>
        <li><a href="#">Hamkorlar uchun</a></li>
        <li><a href="#">Shifokorlarga</a></li>
        <li><a href="#">Portalda ishlash</a></li>
      </ul>
    </div>

    <!-- 4-qism: Yordam -->
    <div class="footer-column">
      <h3>Yordam</h3>
      <ul>
        <li><a href="#">Saytdan foydalanish</a></li>
        <li><a href="#">Ro‘yxatdan o‘tish</a></li>
        <li><a href="#">Savol–Javoblar</a></li>
        <li><a href="#">Foydalanish shartlari</a></li>
        <li><a href="#">Hamkorlar</a></li>
        <li><a href="#">Top.uz</a></li>
        <li><a href="#">Prom.uz</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <p>2025 Apteka.uz — Barchasi sog‘liq uchun.</p>
  </div>


</footer>


</body>
</html>
