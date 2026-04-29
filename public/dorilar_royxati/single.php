<?php
require_once "../includes/db_connect.php"; // PDO ulanish

// ID ni olish
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("Dori topilmadi!");
}

// Dorini olish
$stmt = $pdo->prepare("SELECT * FROM drugs WHERE id = :id");
$stmt->execute([':id' => $id]);
$drug = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$drug) {
    die("Bunday dori topilmadi!");
}
?>

<!DOCTYPE html>

<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($drug['name']) ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1><?= htmlspecialchars($drug['name']) ?></h1>

<?php if (!empty($drug['image']) && file_exists(__DIR__ . "/../uploads/" . $drug['image'])): ?>

```
<img src="../uploads/<?= htmlspecialchars($drug['image']) ?>" width="200" alt="<?= htmlspecialchars($drug['name']) ?>">
```

<?php else: ?>

```
<img src="../uploads/no-image.png" width="200" alt="No image">
```

<?php endif; ?>

<p><strong>Narxi:</strong> <?= number_format($drug['price'],0,' ',' ') ?> so‘m</p>
<p><strong>Tarif:</strong> <?= nl2br(htmlspecialchars($drug['description'])) ?></p>

<a href="index.php">⬅ Orqaga qaytish</a>

</body>
</html>
