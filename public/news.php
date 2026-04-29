<?php
include 'includes/db.php';

if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
  $stmt->execute([$id]);
  $news = $stmt->fetch();
  if ($news):
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($news['title']) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h1><?= htmlspecialchars($news['title']) ?></h1>
    <time><?= date("d.m.Y", strtotime($news['published_at'])) ?></time>
    <img src="images/news/<?= htmlspecialchars($news['image']) ?>" alt="<?= htmlspecialchars($news['title']) ?>" style="width:100%; max-width:700px; margin:20px 0;">
    <p><?= nl2br(htmlspecialchars($news['content'])) ?></p>
    <a href="index.php" class="btn-outline">⬅️ Bosh sahifaga qaytish</a>
  </div>
</body>
</html>
<?php
  else:
    echo "<p>Yangilik topilmadi.</p>";
  endif;
} else {
  echo "<p>ID topilmadi.</p>";
}
?>
