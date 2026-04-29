<?php
// public/cabinet/index.php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';
require_once __DIR__ . '/../../includes/helpers.php';

secure_session_start();
require_user();

// Foydalanuvchi ma'lumotlarini olish
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: /e-apteka/public/logout.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kabinet – <?= htmlspecialchars($user['username']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f2f3f7; font-family: 'Segoe UI', sans-serif; margin:0; }

/* Sidebar */
.sidebar { width: 260px; height: 100vh; background: #163E5C; color: #fff; position: fixed; padding: 25px; }
.sidebar h3 { margin-bottom: 30px; }
.sidebar a { display:block; color:#fff; padding:10px; margin-bottom:10px; border-radius:8px; text-decoration:none; transition:0.3s; }
.sidebar a:hover { background:#0f2d49; }

/* Content */
.content { margin-left: 280px; padding:30px; }

/* Kartalar */
.card { border-radius:20px; overflow: hidden; background: #fff; box-shadow: 0 8px 20px rgba(0,0,0,0.1); min-height:220px; text-align:center; transition:0.3s; }
.card:hover { transform: translateY(-5px); }

.profile-img { width: 120px; height: 120px; border-radius:50%; object-fit:cover; border:4px solid #163E5C; margin-bottom:15px; }

.btn-primary { background:#163E5C; border:none; }
.btn-primary:hover { background:#0f2d49; }
.btn-outline-primary { border-color:#163E5C; color:#163E5C; }
.btn-outline-primary:hover { background:#163E5C; color:#fff; }
.btn-danger { background:#d9534f; border:none; }
.btn-danger:hover { background:#c9302c; }
</style>
</head>
<body>

<div class="sidebar">
    <h3>Kabinet</h3>
    <a href="index.php">Bosh sahifa</a>
    <a href="orders.php">Buyurtmalar</a>
    <a href="drugs.php">Dorilar ro‘yxati</a>
    <a href="cart.php" class="btn btn-outline-primary w-100 mt-2">Savat</a>
    <a href="checkout.php" class="btn btn-outline-primary w-100 mt-2">Checkout</a>
    <a href="/e-apteka/public/logout.php" class="btn btn-danger mt-3">Chiqish</a>
</div>

<div class="content">
    <h2 class="mb-4">Assalomu alaykum, <strong><?= htmlspecialchars($user['username']) ?></strong></h2>

    <div class="row g-4">
        <!-- PROFIL -->
        <div class="col-md-4">
            <div class="card p-4">
                <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="profile-img" alt="Profil rasm">
                <h4><?= htmlspecialchars($user['username']) ?></h4>
                <p class="text-muted">Roli: <strong><?= htmlspecialchars($user['role']) ?></strong></p>
                <p class="text-muted">Telefon: <strong><?= htmlspecialchars($user['phone'] ?? '-') ?></strong></p>
                <a href="profile_edit.php" class="btn btn-primary w-100 mt-2">Profilni tahrirlash</a>
            </div>
        </div>

        <!-- BUYURTMALAR -->
        <div class="col-md-4">
            <div class="card p-4">
                <h5>Buyurtmalar</h5>
                <p class="text-muted">Oxirgi buyurtmalaringiz</p>
                <a href="orders.php" class="btn btn-outline-primary w-100 mt-2">Buyurtmalarim</a>
            </div>
        </div>
        <!-- SAVAT -->
        <div class="col-md-4">
            <div class="card p-4">
                <h5>Savat</h5>
                <p class="text-muted">Savatdagi mahsulotlar</p>
                <a href="cart.php" class="btn btn-outline-primary w-100 mt-2">Ko‘rish</a>
            </div>
        </div>

        <!-- DORILAR -->
        <div class="col-md-4">
            <div class="card p-4">
                <h5>Dorilar</h5>
                <p class="text-muted">Dorilar ro‘yxati</p>
                <a href="drugs.php" class="btn btn-outline-primary w-100 mt-2">Ko‘rish</a>
            </div>
        </div>

        <!-- CHECKOUT -->
        <div class="col-md-4">
            <div class="card p-4">
                <h5>Buyurtma berish</h5>
                <p class="text-muted">To‘lovga o‘tish</p>
                <a href="checkout.php" class="btn btn-outline-primary w-100 mt-2">Checkout</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
