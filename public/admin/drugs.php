<?php
// public/admin/drugs.php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

/* ===== DORILAR ===== */
$drugs = $pdo->query("
    SELECT d.*, c.name AS category_name
    FROM drugs d
    LEFT JOIN categories c ON d.category_id = c.id
    ORDER BY d.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Dorilar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
img.drug-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}
</style>
</head>
<body>

<div class="container mt-5">

    <!-- Orqaga tugma yuqori -->
    <div class="mb-3">
        <a href="index.php" class="btn btn-secondary">← Cabinetga qaytish</a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>💊 Dorilar ro‘yxati</h2>
        <a href="add_drug.php" class="btn btn-success">➕ Dori qo‘shish</a>
    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Rasm</th>
                <th>Nom</th>
                <th>Narx</th>
                <th>Kategoriya</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>

        <?php if(!$drugs): ?>
            <tr>
                <td colspan="6" class="text-center text-muted">
                    Dorilar mavjud emas
                </td>
            </tr>
        <?php endif; ?>

        <?php foreach ($drugs as $d): ?>
<?php
// Rasm yo'lini aniqlash
$imagePath = __DIR__ . "/../uploads/drugs/" . $d['image']; // server uchun to'liq yo'l

if (!empty($d['image']) && file_exists($imagePath)) {
    $img = "/uploads/drugs/" . $d['image']; // brauzer uchun URL
} else {
    $img = "/images/no-image.png";
}
?>

            <tr>
                <td><?= $d['id'] ?></td>
                <td><img src="<?= $img ?>" class="drug-img"></td>
                <td><?= htmlspecialchars($d['name']) ?></td>
                <td><?= number_format($d['price'], 0, ' ', ' ') ?> so‘m</td>
                <td><?= htmlspecialchars($d['category_name'] ?? '-') ?></td>
                <td>
                    <a href="edit_drug.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-primary">✏️ Tahrirlash</a>
                    <a href="delete_drug.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Rostdan o‘chirasizmi?')">🗑 O‘chirish</a>
                </td>
            </tr>

        <?php endforeach; ?>

        </tbody>
    </table>

    <!-- Orqaga tugma pastki -->
    <div class="mt-3">
        <a href="index.php" class="btn btn-secondary">← Cabinetga qaytish</a>
    </div>

</div>

</body>
</html>
