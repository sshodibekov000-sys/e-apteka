<?php
require_once "../../includes/auth.php";
require_once "../../includes/db_connect.php";

secure_session_start();
require_admin();

// Yangiliklar ro‘yxati
$stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC");
$newsList = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Yangiliklar – Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Yangiliklar</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Orqaga</a>
    <a href="add_news.php" class="btn btn-success mb-3">+ Yangilik qo‘shish</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Sarlavha</th>
                <th>Yaratilgan vaqti</th>
                <th>URL</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($newsList as $news): ?>
            <tr>
                <td><?= $news['id'] ?></td>
                <td><?= htmlspecialchars($news['title']) ?></td>
                <td><?= $news['created_at'] ?></td>
                <td><?= htmlspecialchars($news['url']) ?></td>
                <td>
                    <a href="edit_news.php?id=<?= $news['id'] ?>" class="btn btn-primary btn-sm">Tahrirlash</a>
                    <a href="delete_news.php?id=<?= $news['id'] ?>" onclick="return confirm('Haqiqatan o‘chirmoqchimisiz?')" class="btn btn-danger btn-sm">O‘chirish</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
