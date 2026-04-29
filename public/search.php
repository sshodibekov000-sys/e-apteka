<?php
require_once '../includes/db_connect.php'; // bazaga ulanish

$search = $_GET['search'] ?? '';

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM drugs WHERE name LIKE ?");
    $stmt->execute(["%$search%"]);
    $drugs = $stmt->fetchAll();
} else {
    $stmt = $pdo->query("SELECT * FROM drugs ORDER BY name ASC");
    $drugs = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <title>Dorilar ro'yxati</title>
</head>
<body>
  <h1>Dorilar ro'yxati</h1>
  <form action="search.php" method="get">
    <input type="text" name="search" placeholder="Dori nomini kiriting..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Qidirish</button>
  </form>
  <hr>
  <?php foreach ($drugs as $drug): ?>
    <div>
      <h3><?= htmlspecialchars($drug['name']) ?></h3>
      <p><?= htmlspecialchars($drug['description']) ?></p>
      <p><b>Narx:</b> <?= $drug['price'] ?> so‘m</p>
      <hr>
    </div>
  <?php endforeach; ?>
</body>
</html>
