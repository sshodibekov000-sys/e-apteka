<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_user();

$user_id = $_SESSION['user_id'];

/* Buyurtmalarni olish */
$stmt = $pdo->prepare("
    SELECT * 
    FROM orders 
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Buyurtmalarim</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background:#f2f3f7;
    font-family: "Segoe UI", sans-serif;
}
.order-card {
    background:#fff;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    margin-bottom:30px;
    padding:20px;
}
.order-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:1px solid #eee;
    padding-bottom:10px;
    margin-bottom:15px;
}
.order-id {
    font-weight:700;
    color:#163E5C;
}
.order-status {
    padding:6px 14px;
    border-radius:20px;
    font-size:14px;
    font-weight:600;
}
.status-pending { background:#fff3cd; color:#856404; }
.status-paid { background:#d4edda; color:#155724; }

.order-item {
    display:flex;
    justify-content:space-between;
    border-bottom:1px dashed #ddd;
    padding:8px 0;
}
.order-item:last-child {
    border-bottom:none;
}
.total {
    text-align:right;
    font-size:18px;
    font-weight:700;
    color:#2b0eb0;
    margin-top:10px;
}
.back-btn {
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    color:#163E5C;
    font-weight:600;
}
.back-btn:hover {
    text-decoration:underline;
}
.empty {
    background:#fff;
    padding:40px;
    text-align:center;
    border-radius:16px;
    box-shadow:0 6px 16px rgba(0,0,0,0.08);
}
.btn-detail {
    background:#3E1EE6;
    color:#fff;
    border:none;
    padding:6px 14px;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    text-decoration:none;
}
.btn-detail:hover {
    background:#2c139e;
    color:#fff;
}
</style>
</head>
<body>

<div class="container py-4">
    <h2 class="mb-4">📦 Buyurtmalarim</h2>

<?php if (!$orders): ?>
    <div class="empty">
        <h4>Hozircha buyurtmalar yo‘q</h4>
        <p>Dorilar ro‘yxatidan savatga qo‘shib buyurtma berishingiz mumkin.</p>
        <a href="drugs.php" class="btn btn-primary mt-3">Dorilarni ko‘rish</a>
    </div>
<?php endif; ?>

<?php foreach ($orders as $order): ?>

<?php
    /* Buyurtma ichidagi mahsulotlar */
    $items_stmt = $pdo->prepare("
        SELECT 
            oi.quantity,
            oi.price,
            d.name AS drug_name,
            p.name AS pharmacy_name
        FROM order_items oi
        JOIN drugs d ON oi.drug_id = d.id
        LEFT JOIN pharmacies p ON oi.pharmacy_id = p.id
        WHERE oi.order_id = ?
    ");
    $items_stmt->execute([$order['id']]);
    $items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);

    $status_class = $order['status'] === 'paid' ? 'status-paid' : 'status-pending';
?>

<div class="order-card">
    <div class="order-header">
        <div class="order-id">Buyurtma #<?= $order['id'] ?></div>
        <div class="order-status <?= $status_class ?>"><?= htmlspecialchars($order['status']) ?></div>
    </div>

    <p class="text-muted mb-2">Sana: <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></p>

    <?php foreach ($items as $item): ?>
        <div class="order-item">
            <div>
                <strong><?= htmlspecialchars($item['drug_name']) ?></strong><br>
                <small class="text-muted">Dorixona: <?= htmlspecialchars($item['pharmacy_name'] ?? '-') ?></small>
            </div>
            <div><?= $item['quantity'] ?> × <?= number_format($item['price'],0,' ',' ') ?> so‘m</div>
        </div>
    <?php endforeach; ?>

    <div class="total">Jami: <?= number_format($order['total'],0,' ',' ') ?> so‘m</div>

    <!-- Batafsil / To'lov tugmasi -->
    <div class="d-flex justify-content-end mt-3">
        <a href="order_view.php?id=<?= $order['id'] ?>" class="btn btn-detail">
            🔍 Batafsil / To‘lov
        </a>
    </div>
</div>

<?php endforeach; ?>

<a href="index.php" class="back-btn">← Kabinetga qaytish</a>
</div>

</body>
</html> 