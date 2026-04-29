<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: drugs.php");
    exit;
}

// Dori ma'lumotlarini olish
$stmt = $pdo->prepare("SELECT * FROM drugs WHERE id = ?");
$stmt->execute([$id]);
$drug = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$drug) {
    header("Location: drugs.php");
    exit;
}

// Kategoriyalar
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $stock = intval($_POST['stock']); // ✅ QO‘SHILDI

    // Rasm upload
    $image_name = $drug['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        if (!empty($drug['image'])) {
            $old_image = __DIR__ . "/../uploads/drugs/" . $drug['image'];
            if (file_exists($old_image)) unlink($old_image);
        }

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = uniqid() . '.' . $ext;
        $upload_dir = __DIR__ . "/../uploads/drugs/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
    }

    if ($name && $price > 0 && $category_id && $stock >= 0) {
        $stmt = $pdo->prepare("
            UPDATE drugs 
            SET name=?, price=?, category_id=?, image=?, stock=? 
            WHERE id=?
        ");
        $stmt->execute([$name, $price, $category_id, $image_name, $stock, $id]); // ✅ QO‘SHILDI

        header("Location: drugs.php");
        exit;
    } else {
        $message = "Iltimos, barcha maydonlarni to‘g‘ri to‘ldiring.";
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Dori tahrirlash</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
img.drug-img { width:100px; height:100px; object-fit:cover; border-radius:8px; margin-bottom:10px; }
</style>
</head>
<body>
<div class="container mt-5">
    <h2>Dori tahrirlash</h2>

    <?php if($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($drug['name']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Narx</label>
            <input type="number" name="price" class="form-control" value="<?= $drug['price'] ?>" min="0" step="0.01" required>
        </div>

        <!-- ✅ YANGI QO‘SHILDI -->
        <div class="mb-3">
            <label>Miqdori (stock)</label>
            <input type="number" name="stock" class="form-control" value="<?= $drug['stock'] ?>" min="0" required>
        </div>

        <div class="mb-3">
            <label>Kategoriya</label>
            <select name="category_id" class="form-control" required>
                <?php foreach($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $drug['category_id'] == $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Joriy rasm</label><br>
            <?php if(!empty($drug['image']) && file_exists(__DIR__ . "/../uploads/drugs/" . $drug['image'])): ?>
                <img src="/uploads/drugs/<?= htmlspecialchars($drug['image']) ?>" class="drug-img">
            <?php else: ?>
                <img src="/images/no-image.png" class="drug-img">
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label>Rasmni almashtirish</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-primary">Saqlash</button>
        <a href="drugs.php" class="btn btn-secondary">Orqaga</a>
    </form>
</div>
</body>
</html>