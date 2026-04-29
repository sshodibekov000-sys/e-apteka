<?php
require_once "../../includes/db_connect.php"; // Bazaga ulanish

// So‘nggi yangiliklar
$news_stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC");
$news = $news_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Yangiliklar — E-Apteka</title>
<style>
body { font-family: Arial,sans-serif; background:#f5f5f5; margin:0; padding:20px; }
header { background:#3E1EE6; color:#fff; padding:20px; text-align:center; }
header h1 { margin:0; }
.container { max-width:1000px; margin:20px auto; padding:0 15px; }
.news-container { display:flex; flex-wrap:wrap; gap:20px; }
.news-card { background:#fff; padding:15px; border-radius:10px; width:300px; box-shadow:0 3px 8px rgba(0,0,0,0.1); transition: transform 0.2s; }
.news-card:hover { transform: translateY(-5px); }
.news-card h3 { margin-top:0; color:#3E1EE6; }
.news-card p { font-size:14px; line-height:1.4; }
.btn-view { display:inline-block; padding:5px 10px; background:#3E1EE6; color:#fff; text-decoration:none; border-radius:5px; margin-top:8px; }
.btn-view:hover { background:#2c139e; }
</style>
</head>
<body>

<header>
    <h1>So‘nggi yangiliklar</h1>
</header>

<div class="container">

    <?php if(empty($news)): ?>
        <p>Hozircha yangiliklar mavjud emas.</p>
    <?php else: ?>
        <div class="news-container">
        <?php foreach($news as $n): ?>
            <div class="news-card">
                <h3><?= htmlspecialchars($n['title']) ?></h3>
                <p><?= nl2br(htmlspecialchars(substr($n['content'],0,150))) ?>...</p>
                <?php if(!empty($n['url'])): ?>
                    <a href="view.php?id=<?= $n['id'] ?>" class="btn-view">Batafsil</a>
                <?php endif; ?>
                <small><?= $n['created_at'] ?></small>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div style="margin-top:20px;">
        <a href="../index.php" class="btn-view" style="background:#ccc; color:#000;">← Bosh sahifaga</a>
    </div>

</div>

</body>
</html>
