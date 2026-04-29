<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $phone    = trim($_POST['phone']); // yangi maydon
    $role     = $_POST['role'];

    if ($username && $password && $role && $phone) { // phone qo‘shildi
        // Username mavjudligini tekshirish
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $message = "Bu username allaqachon mavjud.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, phone, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $hashed, $phone, $role]);
            header("Location: users.php");
            exit;
        }
    } else {
        $message = "Iltimos, barcha maydonlarni to‘ldiring.";
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Yangi foydalanuvchi qo‘shish</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Yangi foydalanuvchi qo‘shish</h2>
    <?php if($message): ?><div class="alert alert-danger"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Parol" required>
        </div>
        <div class="mb-3">
            <input type="text" name="phone" class="form-control" placeholder="Telefon raqami" required>
        </div>
        <div class="mb-3">
            <select name="role" class="form-control" required>
                <option value="">Rolni tanlang</option>
                <option value="user">Foydalanuvchi</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button class="btn btn-success">Qo‘shish</button>
        <a href="users.php" class="btn btn-secondary">Orqaga</a>
    </form>
</div>
</body>
</html>
