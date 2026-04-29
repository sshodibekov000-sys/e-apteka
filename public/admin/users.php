<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

// Foydalanuvchilar ro'yxati
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Foydalanuvchilar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f2f3f7; }
.sidebar { width: 250px; height: 100vh; background: #3E1EE6; color: #fff; position: fixed; padding: 25px; }
.sidebar h3 { margin-bottom: 30px; }
.sidebar a { display:block; color:#fff; padding:10px; margin-bottom:10px; border-radius:8px; text-decoration:none; }
.sidebar a:hover { background:#2c139e; }
.content { margin-left: 270px; padding:30px; }
</style>
</head>
<body>

<div class="sidebar">
    <h3>Admin Panel</h3>
    <a href="index.php">🏠 Dashboard</a>
    <a href="users.php">👤 Foydalanuvchilar</a>
    <a href="../logout.php" style="background:#d9534f;">🚪 Chiqish</a>
	
</div>

<div class="content">
    <h2>Foydalanuvchilar ro‘yxati</h2>
    <a href="add_user.php" class="btn btn-success mb-3">+ Yangi foydalanuvchi qo‘shish</a>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Rol</th>
                <th>Qo‘shilgan sana</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= $u['role'] ?></td>
                <td><?= $u['created_at'] ?></td>
                <td>
                    <a href="edit_user.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-primary">Tahrirlash</a>
                    <a href="delete_user.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('O‘chirasizmi?')">O‘chirish</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
