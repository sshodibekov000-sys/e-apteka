<?php
require_once "../../includes/db_connect.php"; // Bazaga ulanish

// ID olish URL orqali
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id <= 0){
    die("Yangilik topilmadi.");
}

// Yangilikni olish
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = :id");
$stmt->execute([':id' => $id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$news){
    die("Yangilik topilmadi.");
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($news['title']) ?> — Yangiliklar</title>
<style>
body { font-family: Arial,sans-serif; background:#f5f5f5; margin:0; padding:20px; }
.container { max-width:800px; margin:30px auto; padding:20px; background:#fff; border-radius:10px; box-shadow:0 3px 8px rgba(0,0,0,0.1); }
h1 { color:#3E1EE6; }
p { line-height:1.6; }
.btn-back { display:inline-block; margin-top:15px; padding:8px 12px; background:#ccc; color:#000; border-radius:6px; text-decoration:none; }
.btn-back:hover { background:#aaa; }
</style>
</head>
<body>

<div class="container">
    <h1><?= htmlspecialchars($news['title']) ?></h1>
    <p><small>Yaratilgan sana: <?= $news['created_at'] ?></small></p>
    <hr>
    <p><?= nl2br(htmlspecialchars($news['content'])) ?></p>

    <?php if(!empty($news['url'])): ?>
        <p><a href="<?= htmlspecialchars($news['url']) ?>" target="_blank">Manba saytga o‘tish</a></p>
    <?php endif; ?>

    <a href="index.php" class="btn-back">← Yangiliklar ro‘yxatiga qaytish</a>
</div>

</body>
</html>
