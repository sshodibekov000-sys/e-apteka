<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

$message = '';

// Kategoriyalar ro'yxati
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $stock = intval($_POST['stock']); // ✅ QO‘SHILDI

    // Rasm upload
    $image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = uniqid() . '.' . $ext;
        $upload_dir = __DIR__ . "/../uploads/drugs/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
    }

    if ($name && $price > 0 && $category_id && $stock >= 0) { // ✅ SHARTGA QO‘SHILDI
        $stmt = $pdo->prepare("
            INSERT INTO drugs (name, price, category_id, image, stock) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $price, $category_id, $image_name, $stock]); // ✅ QO‘SHILDI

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
<title>Yangi dori qo‘shish</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Yangi dori qo‘shish</h2>

    <?php if($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="name" class="form-control" placeholder="Dori nomi" required>
        </div>

        <div class="mb-3">
            <label>Narx</label>
            <input type="number" name="price" class="form-control" placeholder="Narx" min="0" step="0.01" required>
        </div>

        <!-- ✅ YANGI QO‘SHILDI -->
        <div class="mb-3">
            <label>Miqdori (stock)</label>
            <input type="number" name="stock" class="form-control" placeholder="Masalan: 100" min="0" required>
        </div>

        <div class="mb-3">
            <label>Kategoriya</label>
            <select name="category_id" class="form-control" required>
                <option value="">Kategoriya tanlang</option>
                <?php foreach($categories as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Dori rasmi</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-success">Qo‘shish</button>
        <a href="drugs.php" class="btn btn-secondary">Orqaga</a>
    </form>
</div>
</body>
</html>