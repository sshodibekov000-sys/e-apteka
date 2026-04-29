<?php
// public/cabinet/profile.php
require_once '../../includes/auth.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/helpers.php';

secure_session_start();
require_user(); // Faqat login bo‘lgan foydalanuvchi

$user_id = $_SESSION['user_id'];

// Foydalanuvchi ma'lumotlarini olish
$stmt = $pdo->prepare("SELECT id, username, role, phone, created_at FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    // foydalanuvchi topilmasa logout
    header("Location: ../../logout.php");
    exit;
}

// Agar tahrirdan keyin info xabari kelgan bo‘lsa
$info = $_GET['info'] ?? '';
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profil — <?= htmlspecialchars($user['username']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f7f8fb; font-family: Arial, sans-serif; }
.container { max-width: 1200px; margin: 30px auto; display:flex; flex-wrap:wrap; }
.sidebar { width: 260px; min-width:260px; background:#163E5C; color:#fff; padding:20px; border-radius:12px; margin-right:20px; flex-shrink:0; }
.sidebar a { display:block; color:#fff; margin-bottom:12px; text-decoration:none; font-weight:500; }
.sidebar a:hover { text-decoration:underline; }
.content { flex:1; min-width:300px; }
.card { border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.06); }
.profile-img { width:140px; height:140px; border-radius:50%; object-fit:cover; border:4px solid #163E5C; }
.alert { border-radius:12px; }
</style>
</head>
<body>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Kabinet</h4>
        <hr style="border-color: rgba(255,255,255,0.2)">
        <a href="index.php">🏠 Bosh sahifa</a>
        <a href="orders.php">🛒 Buyurtmalar</a>
        <a href="wishlist.php">⭐ Saralanganlar</a>
        <a href="cart.php">🛍 Savat</a>
      
    </div>

    <!-- Kontent -->
    <div class="content">
        <?php if ($info): ?>
            <div class="alert alert-success"><?= htmlspecialchars($info) ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Profil kartasi -->
            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="Avatar" class="profile-img mb-3">
                    <h4 class="mb-1"><?= htmlspecialchars($user['username']) ?></h4>
                    <p class="text-muted mb-1">Roli: <strong><?= htmlspecialchars($user['role']) ?></strong></p>
                    <p class="text-muted">Telefon: <strong><?= htmlspecialchars($user['phone'] ?? '-') ?></strong></p>
                    <a href="profile_edit.php" class="btn btn-primary w-100 mt-3">Profilni tahrirlash</a>
                </div>
            </div>

            <!-- Ma'lumotlar kartasi -->
            <div class="col-md-8">
                <div class="card p-4">
                    <h5>Mening ma'lumotlarim</h5>
                    <table class="table table-borderless mt-3">
                        <tr><th width="180">Foydalanuvchi ID</th><td><?= $user['id'] ?></td></tr>
                        <tr><th>Username</th><td><?= htmlspecialchars($user['username']) ?></td></tr>
                        <tr><th>Telefon</th><td><?= htmlspecialchars($user['phone'] ?? '-') ?></td></tr>
                        <tr><th>Roʻyhatdan oʻtgan</th><td><?= htmlspecialchars($user['created_at']) ?></td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
