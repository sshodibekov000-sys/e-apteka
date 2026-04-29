<?php
require_once "../../includes/auth.php";
require_once "../../includes/db_connect.php";

secure_session_start();
require_admin();

$id = $_GET['id'] ?? null;
if(!$id) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$news){ header("Location: index.php"); exit; }

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $url = trim($_POST['url']);

    if($title && $content){
        $stmt = $pdo->prepare("UPDATE news SET title=?, content=?, url=? WHERE id=?");
        $stmt->execute([$title, $content, $url, $id]);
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
<title>Yangilikni tahrirlash – Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Yangilikni tahrirlash</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Orqaga</a>

    <?php if($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Sarlavha</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($news['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Mazmun</label>
            <textarea name="content" class="form-control" rows="6" required><?= htmlspecialchars($news['content']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>URL (ixtiyoriy)</label>
            <input type="text" name="url" class="form-control" value="<?= htmlspecialchars($news['url']) ?>">
        </div>
        <button class="btn btn-primary">Saqlash</button>
    </form>
</div>
</body>
</html>
