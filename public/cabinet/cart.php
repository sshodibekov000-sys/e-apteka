<?php
require_once __DIR__ . '/../../includes/db_connect.php';
require_once __DIR__ . '/../../includes/auth.php';

secure_session_start();
require_user();

$cart = $_SESSION['cart'] ?? [];

$cart_items = [];
$total = 0;
$can_order = true;

if ($cart) {

    $ids = array_column($cart, 'drug_id');

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM drugs WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $drugs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $map = [];
    foreach ($drugs as $d) {
        $map[$d['id']] = $d;
    }

    foreach ($cart as $key => $item) {

        $drug = $map[$item['drug_id']] ?? null;
        if (!$drug) continue;

        $qty = (int)$item['quantity'];

        if ($qty > $drug['stock']) {
            $can_order = false;
        }

        $cart_items[$key] = [
            'drug' => $drug,
            'quantity' => $qty,
            'over' => ($qty > $drug['stock'])
        ];

        $total += $drug['price'] * $qty;
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Savat</title>

<style>
body { font-family: Arial; background:#f4f6ff; padding:20px; }

.container {
    max-width:900px;
    margin:auto;
    background:#fff;
    padding:20px;
    border-radius:12px;
}

h2 { color:#3E1EE6; text-align:center; }

table { width:100%; border-collapse:collapse; margin-top:20px; }

th, td { padding:12px; border-bottom:1px solid #eee; }

th { background:#3E1EE6; color:#fff; }

input {
    width:70px;
    padding:5px;
}

.btn {
    padding:8px 12px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    color:#fff;
}

.btn-danger { background:#e74c3c; }
.btn-update { background:#3E1EE6; }

.btn-order {
    background:#2ecc71;
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    padding:10px 15px;
    color:#fff;
    border-radius:6px;
}

.btn-disabled {
    background:#999;
    display:inline-block;
    margin-top:15px;
    padding:10px 15px;
    color:#fff;
    border-radius:6px;
}

.btn-back {
    display:inline-block;
    background:#3E1EE6;
    color:#fff;
    padding:8px 14px;
    border-radius:6px;
    text-decoration:none;
    margin-bottom:15px;
}

.btn-back:hover {
    background:#2c139e;
}

.stock-ok { color:green; font-size:12px; }
.stock-bad { color:red; font-size:12px; }

.warning {
    background:#ffe5e5;
    color:#c0392b;
    padding:10px;
    margin-top:10px;
    border-radius:6px;
}
</style>

</head>
<body>

<div class="container">

<!-- 🔥 CABINETGA QAYTISH -->
<a href="/e-apteka/public/cabinet/index.php" class="btn-back">
    ⬅ Cabinetga qaytish
</a>

<h2>🛒 Savat</h2>

<?php if (!$cart_items): ?>

<p style="text-align:center;">Savat bo‘sh</p>

<?php else: ?>

<?php if (!$can_order): ?>
<div class="warning">
    ❌ Ba’zi dorilar miqdori ombordagi stockdan ko‘p!
</div>
<?php endif; ?>

<form action="cart_update.php" method="POST">

<table>
<tr>
    <th>Dori</th>
    <th>Narx</th>
    <th>Miqdor</th>
    <th>Holat</th>
    <th>Amal</th>
</tr>

<?php foreach ($cart_items as $key => $item):
    $drug = $item['drug'];
?>

<tr>
<td><?= htmlspecialchars($drug['name']) ?></td>

<td><?= number_format($drug['price'],0,' ',' ') ?> so‘m</td>

<td>
    <input type="number"
           name="quantities[<?= $key ?>]"
           value="<?= $item['quantity'] ?>"
           min="1"
           max="<?= $drug['stock'] ?>">
</td>

<td>
    <?php if ($item['over']): ?>
        <span class="stock-bad">
            ❌ Yetarli emas (<?= $drug['stock'] ?>)
        </span>
    <?php else: ?>
        <span class="stock-ok">✔ OK</span>
    <?php endif; ?>
</td>

<td>
    <form action="cart_remove.php" method="POST">
        <input type="hidden" name="key" value="<?= $key ?>">
        <button class="btn btn-danger">O‘chirish</button>
    </form>
</td>

</tr>

<?php endforeach; ?>

</table>

<button class="btn btn-update">💾 Yangilash</button>

</form>

<h3 style="text-align:right;">
    Jami: <?= number_format($total,0,' ',' ') ?> so‘m
</h3>

<?php if ($can_order): ?>
    <a href="checkout.php" class="btn-order">✅ Buyurtma berish</a>
<?php else: ?>
    <span class="btn-disabled">❌ Buyurtma berib bo‘lmaydi</span>
<?php endif; ?>

<?php endif; ?>

</div>

</body>
</html>