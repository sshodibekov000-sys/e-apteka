<?php
require_once "../../includes/db_connect.php"; // PDO ulanish

$message = '';

// Forma yuborilganini tekshirish
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($name && $email && $subject && $content) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, content) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $content]);
        $message = "Xabaringiz muvaffaqiyatli yuborildi. Rahmat!";
    } else {
        $message = "Iltimos, barcha maydonlarni to‘ldiring.";
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Aloqa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial,sans-serif; background:#f5f5f5; padding:20px; }
.container { max-width:700px; margin:50px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
h1 { color:#3E1EE6; margin-bottom:20px; text-align:center; }
.btn-back { margin-bottom:20px; background:#ccc; color:#000; border:none; padding:10px 16px; border-radius:6px; text-decoration:none; display:inline-block; }
.btn-back:hover { background:#aaa; }
.alert { margin-bottom:20px; }
</style>
</head>
<body>

<div class="container">
    <a href="../index.php" class="btn-back">← Asosiy sahifaga qaytish</a>
    <h1>Aloqa</h1>

    <?php if($message): ?>
        <div class="alert <?= strpos($message, 'muvaffaqiyatli') !== false ? 'alert-success' : 'alert-danger' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Ismingiz</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mavzu</label>
            <input type="text" name="subject" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Xabar</label>
            <textarea name="content" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Yuborish</button>
    </form>
</div>

</body>
</html>
