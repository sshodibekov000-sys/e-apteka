<!doctype html>
<html lang="uz">
<head>
  <meta charset="utf-8">
  <title>Dorilar | E-Apteka</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- HEADER -->
  <header class="header">
    <div class="top-bar">
      <div class="container">
        <p>📞 +998 90 123 45 67 | 💬 info@e-apteka.uz</p>
        <div class="socials">
          <a href="#">Telegram</a>
          <a href="#">Instagram</a>
          <a href="#">Facebook</a>
        </div>
      </div>
    </div>
    <div class="main-header">
      <div class="container">
        <div class="logo">💊 <span>E</span>-Apteka</div>
        <nav class="nav">
          <a href="index.php">Bosh sahifa</a>
          <a href="products.php" class="active">Dorilar</a>
          <a href="contact.php">Aloqa</a>
          <a href="profile.php">Profil</a>
        </nav>
        <div class="search">
          <input type="text" placeholder="Dori qidirish...">
          <button>🔍</button>
        </div>
      </div>
    </div>
  </header>

  <!-- PAGE TITLE -->
  <section class="page-title">
    <h1>Bizning dorilar</h1>
    <p>Sog‘lig‘ingiz uchun eng ishonchli va sifatli mahsulotlar</p>
  </section>

  <!-- DORILAR RO‘YXATI -->
  <section class="product-list">
    <div class="container">
      <div class="product-grid">
        <div class="product-card">
          <img src="images/dori1.jpg" alt="Paracetamol">
          <h3>Paracetamol</h3>
          <p>Og‘riqni kamaytiruvchi, isitmani tushiruvchi.</p>
          <span class="price">12 000 so‘m</span>
          <button>Savatga qo‘shish</button>
        </div>

        <div class="product-card">
          <img src="images/dori2.jpg" alt="Vitamin C">
          <h3>Vitamin C</h3>
          <p>Immunitetni mustahkamlovchi.</p>
          <span class="price">25 000 so‘m</span>
          <button>Savatga qo‘shish</button>
        </div>

        <div class="product-card">
          <img src="images/dori3.jpg" alt="Aspirin">
          <h3>Aspirin</h3>
          <p>Qon aylanishini yaxshilaydi, yurak uchun foydali.</p>
          <span class="price">15 000 so‘m</span>
          <button>Savatga qo‘shish</button>
        </div>

        <div class="product-card">
          <img src="images/dori4.jpg" alt="Ibuprofen">
          <h3>Ibuprofen</h3>
          <p>Bo‘g‘im og‘rig‘iga qarshi, yallig‘lanishni kamaytiradi.</p>
          <span class="price">18 000 so‘m</span>
          <button>Savatga qo‘shish</button>
        </div>

        <div class="product-card">
          <img src="images/dori5.jpg" alt="Amoxicillin">
          <h3>Amoxicillin</h3>
          <p>Antibiotik, bakterial infeksiyalar uchun.</p>
          <span class="price">22 000 so‘m</span>
          <button>Savatga qo‘shish</button>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <p>&copy; 2025 E-Apteka. Barcha huquqlar himoyalangan.</p>
    </div>
  </footer>
</body>
</html>
<?php
include('includes/db.php');

// Agar qidiruv maydoniga narsa kiritilgan bo‘lsa
$search = '';
if(isset($_GET['q'])){
    $search = $_GET['q'];
    $query = "SELECT * FROM products WHERE name LIKE '%$search%'";
} else {
    $query = "SELECT * FROM products";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dorilar</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include('includes/header.php'); ?>

<section class="search-section">
  <form method="GET" action="products.php">
    <input type="text" name="q" placeholder="Dori nomini kiriting..." value="<?php echo htmlspecialchars($search); ?>" />
    <button type="submit">Qidirish</button>
  </form>
</section>

<section class="results-section">
  <div class="product-grid">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <div class="product-card">
        <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
        <h3><?php echo $row['name']; ?></h3>
        <p class="price"><?php echo $row['price']; ?> so‘m</p>
        <p><?php echo $row['description']; ?></p>
        <button class="buy-btn">Sotib olish</button>
      </div>
    <?php } ?>
  </div>
</section>

<?php include('includes/footer.php'); ?>

</body>
</html>

