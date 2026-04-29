<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

// Kategoriyalarni olish
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Kategoriyalar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.back-btn { margin-right: 10px; }
</style>
</head>
<body>
<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Kategoriyalar</h2>
        <div>
            <a href="index.php" class="btn btn-secondary back-btn">Orqaga</a>
            <a href="add_category.php" class="btn btn-success">+ Kategoriya qo‘shish</a>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nomi</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($categories as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['name']) ?></td>
                <td>
                    <a href="edit_category.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm">Tahrirlash</a>
                    <a href="delete_category.php?id=<?= $c['id'] ?>" 
                       onclick="return confirm('Haqiqatan o‘chirmoqchimisiz?')" 
                       class="btn btn-danger btn-sm">
                       O‘chirish
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
</body>
</html>
