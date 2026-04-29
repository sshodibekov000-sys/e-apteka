<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_user();

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$order_id = (int)$_GET['id'];

/* Buyurtma */
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Buyurtma topilmadi");
}

/* Itemlar */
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
$items_stmt->execute([$order_id]);
$items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);

/* To‘lov */
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $order['status'] === 'pending') {

    $card_number = preg_replace('/\D/', '', $_POST['card_number'] ?? '');
    $expiry = $_POST['expiry'] ?? '';
    $cvv = preg_replace('/\D/', '', $_POST['cvv'] ?? '');

    // VALIDATION
    if (
        strlen($card_number) !== 16 ||
        !preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $expiry) ||
        strlen($cvv) !== 3
    ) {
        $error_message = "Karta ma'lumotlari noto‘g‘ri!";
    } else {

        $pay = $pdo->prepare("UPDATE orders SET status='paid' WHERE id=?");
        $pay->execute([$order_id]);

        header("Location: order_view.php?id=$order_id&paid=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Buyurtma #<?= $order_id ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f6fa; font-family:Segoe UI; }

.card {
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    padding:20px;
    margin-bottom:20px;
}

.badge-paid {
    background:#28a745;
    color:#fff;
    padding:5px 12px;
    border-radius:20px;
}

.badge-pending {
    background:#ffc107;
    color:#000;
    padding:5px 12px;
    border-radius:20px;
}

.receipt {
    background:#fff;
    border:2px dashed #2b0eb0;
    padding:20px;
    border-radius:10px;
}

.line { border-bottom:1px dashed #aaa; margin:10px 0; }

.total {
    text-align:right;
    font-weight:bold;
    font-size:18px;
    color:#163E5C;
}
</style>

<script>
function printReceipt() {
    const content = document.getElementById('receipt').innerHTML;
    const original = document.body.innerHTML;
    document.body.innerHTML = content;
    window.print();
    document.body.innerHTML = original;
}

/* EXPIRY FORMAT + LIMIT */
function formatExpiry(el) {
    let v = el.value.replace(/\D/g, '');

    if (v.length >= 2) {
        let m = v.substring(0,2);
        let y = v.substring(2,4);

        if (parseInt(m) > 12) m = "12";
        if (parseInt(m) === 0) m = "01";

        el.value = y ? m + "/" + y : m;
    } else {
        el.value = v;
    }
}
</script>

</head>
<body>

<div class="container py-4">

<a href="orders.php" class="btn btn-light mb-3">← Buyurtmalarga qaytish</a>

<!-- ORDER INFO -->
<div class="card">
    <h4>📄 Buyurtma #<?= $order_id ?></h4>
    <p>Sana: <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></p>

    <span class="<?= $order['status']=='paid'?'badge-paid':'badge-pending' ?>">
        <?= strtoupper($order['status']) ?>
    </span>

    <hr>

    <?php foreach($items as $item): ?>
        <div class="d-flex justify-content-between">
            <div>
                <b><?= htmlspecialchars($item['drug_name']) ?></b><br>
                <small><?= htmlspecialchars($item['pharmacy_name'] ?? '-') ?></small>
            </div>
            <div><?= $item['quantity'] ?> × <?= number_format($item['price'],0,' ',' ') ?> so‘m</div>
        </div>
    <?php endforeach; ?>

    <hr>
    <h5 class="text-end">Jami: <?= number_format($order['total'],0,' ',' ') ?> so‘m</h5>
</div>

<!-- PAYMENT -->
<?php if ($order['status'] === 'pending'): ?>
<div class="card">

<h5>💳 To‘lov qilish</h5>

<?php if ($error_message): ?>
<div class="alert alert-danger"><?= $error_message ?></div>
<?php endif; ?>

<form method="POST">

<input type="text"
       name="card_number"
       class="form-control mb-2"
       placeholder="1234123412341234"
       maxlength="16"
       oninput="this.value=this.value.replace(/\D/g,'')"
       required>

<div class="row">
    <div class="col">
        <input type="text"
               name="expiry"
               id="expiry"
               class="form-control mb-2"
               placeholder="MM/YY"
               maxlength="5"
               oninput="formatExpiry(this)"
               required>
    </div>

    <div class="col">
        <input type="text"
               name="cvv"
               class="form-control mb-2"
               placeholder="CVV"
               maxlength="3"
               oninput="this.value=this.value.replace(/\D/g,'')"
               required>
    </div>
</div>

<button class="btn btn-success w-100">💳 To‘lov qilish</button>

</form>
</div>
<?php endif; ?>

<!-- RECEIPT -->
<?php if ($order['status'] === 'paid' || isset($_GET['paid'])): ?>
<div id="receipt" class="receipt">

<h5 class="text-center">🧾 CHEK</h5>

<p>Buyurtma: #<?= $order_id ?></p>

<div class="line"></div>

<?php foreach($items as $item): ?>
<div class="d-flex justify-content-between">
    <div><?= htmlspecialchars($item['drug_name']) ?></div>
    <div><?= number_format($item['price']*$item['quantity'],0,' ',' ') ?> so‘m</div>
</div>
<?php endforeach; ?>

<div class="line"></div>

<div class="total">
    Jami: <?= number_format($order['total'],0,' ',' ') ?> so‘m
</div>

<button onclick="printReceipt()" class="btn btn-primary w-100 mt-2">
🖨️ Chop etish
</button>

</div>
<?php endif; ?>

</div>

</body>
</html>