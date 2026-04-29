<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

/* ======================
   STATISTIKA
====================== */
$user_count      = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$drug_count      = $pdo->query("SELECT COUNT(*) FROM drugs")->fetchColumn();
$category_count  = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$news_count      = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
$discount_count  = $pdo->query("SELECT COUNT(*) FROM discounts")->fetchColumn();
$contact_count   = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();

/* ======================
   MAʼLUMOTLAR
====================== */
$users = $pdo->query("SELECT id, username, role, created_at FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

$drugs = $pdo->query("
    SELECT d.id, d.name, d.price, d.stock, c.name AS category_name
    FROM drugs d
    LEFT JOIN categories c ON d.category_id = c.id
    ORDER BY d.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$categories = $pdo->query("SELECT id, name FROM categories ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$news = $pdo->query("SELECT id, title, created_at, url FROM news ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$discounts = $pdo->query("SELECT id, title, created_at FROM discounts ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$contacts = $pdo->query("SELECT id, name, email, message, created_at FROM contact_messages ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f5f7ff;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar {
    width: 230px;
    background: linear-gradient(180deg, #3E1EE6, #5a39d8);
    color: #fff;
    position: fixed;
    height: 100vh;
    padding: 25px;
}

.sidebar h3 {
    margin-bottom: 30px;
    font-weight: bold;
}

.sidebar a {
    display: block;
    color: #fff;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

.content {
    margin-left: 250px;
    padding: 30px;
}

.card {
    border-radius: 15px;
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.stat-card {
    background: linear-gradient(135deg, #3E1EE6, #6a5cff);
    color: #fff;
}

.table {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
}

.table thead {
    background: #3E1EE6;
    color: #fff;
}

.btn-primary {
    background: #3E1EE6;
    border: none;
}

.btn-primary:hover {
    background: #5a39d8;
}

.stock-good { color: green; font-weight: bold; }
.stock-low { color: orange; font-weight: bold; }
.stock-zero { color: red; font-weight: bold; }
</style>
</head>

<body>

<div class="sidebar">
    <h3>Admin</h3>
    <a href="index.php">Dashboard</a>
    <a href="users.php">Foydalanuvchilar</a>
    <a href="drugs.php">Dorilar</a>
    <a href="categories.php">Kategoriyalar</a>
    <a href="news.php">Yangiliklar</a>
    <a href="discount.php">Chegirmalar</a>
    <a href="contact.php">Aloqa</a>
    <a href="/e-apteka/public/logout.php">Chiqish</a>
</div>

<div class="content">

<h2 class="mb-4">Dashboard</h2>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card stat-card p-3 text-center">
            <h5>Users</h5>
            <h3><?= $user_count ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3 text-center">
            <h5>Dorilar</h5>
            <h3><?= $drug_count ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3 text-center">
            <h5>Kategoriyalar</h5>
            <h3><?= $category_count ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3 text-center">
            <h5>Yangiliklar</h5>
            <h3><?= $news_count ?></h3>
        </div>
    </div>
</div>

<!-- DRUGS -->
<h3 class="mt-5">Dorilar (ombor)</h3>
<table class="table table-bordered mt-3">
<thead>
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Narx</th>
    <th>Kategoriya</th>
    <th>Miqdor</th>
    <th>Amallar</th>
</tr>
</thead>
<tbody>
<?php foreach ($drugs as $d): ?>
<tr>
    <td><?= $d['id'] ?></td>
    <td><?= htmlspecialchars($d['name']) ?></td>
    <td><?= number_format($d['price'],0,' ',' ') ?> so‘m</td>
    <td><?= htmlspecialchars($d['category_name']) ?></td>

    <td>
        <?php if ($d['stock'] > 10): ?>
            <span class="stock-good"><?= $d['stock'] ?></span>
        <?php elseif ($d['stock'] > 0): ?>
            <span class="stock-low"><?= $d['stock'] ?></span>
        <?php else: ?>
            <span class="stock-zero">0</span>
        <?php endif; ?>
    </td>

    <td>
        <a href="edit_drug.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
        <a href="delete_drug.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>

</body>
</html>