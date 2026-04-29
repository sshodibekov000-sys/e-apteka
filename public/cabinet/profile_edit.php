<?php
// public/cabinet/profile_edit.php
require_once '../../includes/auth.php';
require_once '../../includes/db_connect.php';
require_once '../../includes/helpers.php';

secure_session_start();
require_user();

$user_id = $_SESSION['user_id'];

// Foydalanuvchi ma'lumotlarini olish
$stmt = $pdo->prepare("SELECT id, username, phone FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: ../../logout.php");
    exit;
}

// Form yuborilganda
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (!$username) $errors[] = "Username bo‘sh bo‘lishi mumkin emas.";

    // Telefon validatsiya (faqat raqam va +)
    if ($phone && !preg_match('/^\+?[0-9]{7,15}$/', $phone)) {
        $errors[] = "Telefon raqam noto‘g‘ri formatda.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET username = :username, phone = :phone WHERE id = :id");
        $stmt->execute([
            ':username' => $username,
            ':phone' => $phone,
            ':id' => $user_id
        ]);

        // POST/Redirect/GET pattern
        redirect("profile.php?info=Profil muvaffaqiyatli yangilandi");
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profilni tahrirlash — <?= htmlspecialchars($user['username']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f7f8fb; font-family: Arial, sans-serif; }
.container { max-width: 1200px; margin: 30px auto; display:flex; flex-wrap:wrap; }
.sidebar { width: 260px; min-width:260px; background:#163E5C; color:#fff; padding:20px; border-radius:12px; margin-right:20px; flex-shrink:0; }
.sidebar a { display:block; color:#fff; margin-bottom:12px; text-decoration:none; font-weight:500; }
.sidebar a:hover { text-decoration:underline; }
.content { flex:1; min-width:300px; }
.card { border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.06); padding:20px; }
.alert { border-radius:12px; }
</style>
</head>
<body>

<div class="container">
    <div class="sidebar">
        <h4>Kabinet</h4>
        <hr style="border-color: rgba(255,255,255,0.2)">
        <a href="index.php">🏠 Bosh sahifa</a>
        <a href="orders.php">🛒 Buyurtmalar</a>
        <a href="wishlist.php">⭐ Saralanganlar</a>
        <a href="cart.php">🛍 Savat</a>
        <a href="../../logout.php" class="mt-3">🚪 Chiqish</a>
    </div>

    <div class="content">
        <h3>Profilni tahrirlash</h3>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Telefon</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" pattern="\+?[0-9]{7,15}" title="Raqamlar va + belgi ishlatilishi mumkin">
                </div>

                <button type="submit" class="btn btn-primary">Saqlash</button>
                <a href="profile.php" class="btn btn-secondary">← Orqaga</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
