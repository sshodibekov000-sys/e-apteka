<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: users.php"); exit; }

$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$id]);
$user = $user->fetch();
if (!$user) { header("Location: users.php"); exit; }

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $role = $_POST['role'];
    $password = trim($_POST['password']);

    if ($username && $role) {
        if ($password) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username = ?, role = ?, password = ? WHERE id = ?");
            $stmt->execute([$username, $role, $hashed, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, role = ? WHERE id = ?");
            $stmt->execute([$username, $role, $id]);
        }
        header("Location: users.php");
        exit;
    } else {
        $message = "Iltimos, barcha maydonlarni to‘ldiring.";
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Foydalanuvchini tahrirlash</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Foydalanuvchini tahrirlash</h2>
    <?php if($message): ?><div class="alert alert-danger"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Yangi parol (agar o‘zgarmasa bo‘sh qoldiring)">
        </div>
        <div class="mb-3">
            <select name="role" class="form-control" required>
                <option value="user" <?= $user['role']=='user'?'selected':'' ?>>Foydalanuvchi</option>
                <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
            </select>
        </div>
        <button class="btn btn-primary">Saqlash</button>
        <a href="users.php" class="btn btn-secondary">Orqaga</a>
    </form>
</div>
</body>
</html>
