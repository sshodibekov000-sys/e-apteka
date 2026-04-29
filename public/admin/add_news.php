<?php
require_once "../../includes/auth.php";
require_once "../../includes/db_connect.php";

secure_session_start();
require_admin();

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $url = trim($_POST['url']);

    if($title && $content){
        $stmt = $pdo->prepare("INSERT INTO news (title, content, url) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $url]);
        header("Location: index.php");
        exit;
    } else {
        $message = "Iltimos, sarlavha va mazmun maydonlarini to‘ldiring.";
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Yangilik qo‘shish – Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Yangilik qo‘shish</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Orqaga</a>

    <?php if($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Sarlavha</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mazmun</label>
            <textarea name="content" class="form-control" rows="6" required></textarea>
        </div>
        <div class="mb-3">
            <label>URL (ixtiyoriy)</label>
            <input type="text" name="url" class="form-control">
        </div>
        <button class="btn btn-success">Qo‘shish</button>
    </form>
</div>
</body>
</html>
