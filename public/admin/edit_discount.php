<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

/* ======================
   ID tekshirish
====================== */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: discount.php");
    exit;
}

$id = (int)$_GET['id'];

/* ======================
   Maʼlumotni olish
====================== */
$stmt = $pdo->prepare("SELECT * FROM discounts WHERE id = ?");
$stmt->execute([$id]);
$discount = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$discount) {
    header("Location: discount.php");
    exit;
}

/* ======================
   Saqlash
====================== */
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title']);
    $content  = trim($_POST['content']);
    $deadline = trim($_POST['deadline']);

    if ($title === '')   $errors[] = "Sarlavha kiritilishi shart";
    if ($content === '') $errors[] = "Kontent kiritilishi shart";
    if ($deadline === '') $errors[] = "Muddati kiritilishi shart";

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE discounts
            SET title = ?, content = ?, deadline = ?
            WHERE id = ?
        ");
        $stmt->execute([$title, $content, $deadline, $id]);

        $success = "Aksiya/chegirma muvaffaqiyatli yangilandi!";

        // yangilangan maʼlumotni qayta olish
        $stmt = $pdo->prepare("SELECT * FROM discounts WHERE id = ?");
        $stmt->execute([$id]);
        $discount = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aksiya/chegirmani tahrirlash</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f2f3f7; font-family: Arial, sans-serif; }
.sidebar {
    width:220px; background:#3E1EE6; color:#fff;
    position:fixed; height:100vh; padding:25px;
}
.sidebar h3 { margin-bottom:30px; }
.sidebar a {
    display:block; color:#fff; padding:10px;
    margin-bottom:10px; border-radius:8px;
    text-decoration:none;
}
.sidebar a:hover { background:#5a39d8; }
.content { margin-left:240px; padding:30px; }
.btn-primary { background:#3E1EE6; border:none; }
.btn-primary:hover { background:#5a39d8; }
</style>
</head>
<body>

<div class="sidebar">
    <h3>Admin Panel</h3>
    <a href="index.php">🏠 Dashboard</a>
    <a href="discount.php">💰 Aksiya/chegirmalar</a>
    <a href="/e-apteka/public/logout.php" style="background:#d9534f;">🚪 Chiqish</a>
</div>

<div class="content">
<h2 class="mb-4">Aksiya/chegirmani tahrirlash</h2>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <ul>
        <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php if ($success): ?>
<div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label class="form-label">Sarlavha</label>
        <input type="text" name="title" class="form-control"
               value="<?= htmlspecialchars($discount['title']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Kontent</label>
        <textarea name="content" class="form-control" rows="5" required><?= htmlspecialchars($discount['content']) ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Muddati</label>
        <input type="date" name="deadline" class="form-control"
               value="<?= htmlspecialchars($discount['deadline']) ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">💾 Saqlash</button>
    <a href="discount.php" class="btn btn-secondary">⬅ Orqaga</a>
</form>
</div>

</body>
</html>
