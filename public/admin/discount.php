<?php
// public/admin/discount.php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

// Aksiya/chegirmalar ro'yxati
$discounts = $pdo->query("SELECT id, title, created_at FROM discounts ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aksiya/chegirmalar | Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f2f3f7; font-family: Arial, sans-serif; }
.sidebar {
    width: 220px; background:#3E1EE6; color:#fff;
    position:fixed; height:100vh; padding:25px;
}
.sidebar h3 { margin-bottom:30px; }
.sidebar a {
    display:block; color:#fff; padding:10px;
    margin-bottom:10px; border-radius:8px;
    text-decoration:none;
    transition: background 0.3s;
}
.sidebar a:hover { background:#5a39d8; }
.content { margin-left:240px; padding:30px; }
.table-primary th { background-color:#3E1EE6; color:#fff; }
.btn-primary { background:#3E1EE6; border:none; }
.btn-primary:hover { background:#5a39d8; }
.btn-danger { background:#d9534f; border:none; }
.btn-danger:hover { background:#e06b6b; }
.btn-info { background:#17a2b8; color:#fff; border:none; }
.btn-info:hover { background:#138496; }
</style>
</head>
<body>

<div class="sidebar">
    <h3>Admin Panel</h3>
    <a href="index.php">🏠 Dashboard</a>
    <a href="users.php">👤 Foydalanuvchilar</a>
    <a href="drugs.php">💊 Dorilar</a>
    <a href="categories.php">📂 Kategoriyalar</a>
    <a href="news.php">📰 Yangiliklar</a>
    <a href="discount.php">💰 Aksiya/chegirmalar</a>
    <a href="contact.php">✉️ Aloqa</a>
    <a href="/e-apteka/public/logout.php" style="background:#d9534f;">🚪 Chiqish</a>
</div>

<div class="content">
<h2 class="mb-4">Aksiya/chegirmalar</h2>
<a href="add_discount.php" class="btn btn-primary mb-3">➕ Yangi qo‘shish</a>

<table class="table table-bordered table-striped">
<thead class="table-primary">
<tr>
    <th>ID</th>
    <th>Sarlavha</th>
    <th>Sana</th>
    <th>Amallar</th>
</tr>
</thead>
<tbody>
<?php foreach ($discounts as $d): ?>
<tr>
    <td><?= $d['id'] ?></td>
    <td><?= htmlspecialchars($d['title']) ?></td>
    <td><?= $d['created_at'] ?></td>
    <td>
        <a href="edit_discount.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-primary">Tahrirlash</a>
        <a href="delete_discount.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-danger"
           onclick="return confirm('O‘chirasizmi?')">O‘chirish</a>
       
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</body>
</html>
