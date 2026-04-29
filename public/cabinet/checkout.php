<?php
require_once "../../includes/auth.php";
require_once "../../includes/db_connect.php";

secure_session_start();
require_user();

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'] ?? [];

if (!$cart) {
    die("Savat bo‘sh. <a href='../drugs.php'>Dorilar ro‘yxati</a>");
}

$total = 0;
$cart_items = [];

// ==========================
// 1. DORILARNI OLISH
// ==========================
$ids = array_column($cart, 'drug_id');

if ($ids) {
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

        if ($drug) {

            // ❗ STOCK TEKSHIRISH
            if ($drug['stock'] < $item['quantity']) {
                die("❌ Yetarli dori yo‘q: " . htmlspecialchars($drug['name']));
            }

            $cart_items[] = [
                'drug' => $drug,
                'quantity' => $item['quantity'],
                'pharmacy_id' => $item['pharmacy_id']
            ];

            $total += $drug['price'] * $item['quantity'];
        }
    }
}

// ==========================
// 2. BUYURTMA BERISH
// ==========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $pdo->beginTransaction();

        // order yaratish
        $stmt = $pdo->prepare("
            INSERT INTO orders (user_id, total, created_at)
            VALUES (?, ?, NOW())
        ");
        $stmt->execute([$user_id, $total]);
        $order_id = $pdo->lastInsertId();

        // item + stock kamaytirish
        $stmt_item = $pdo->prepare("
            INSERT INTO order_items (order_id, drug_id, pharmacy_id, quantity, price)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt_stock = $pdo->prepare("
            UPDATE drugs SET stock = stock - ? WHERE id = ?
        ");

        foreach ($cart_items as $item) {

            $stmt_item->execute([
                $order_id,
                $item['drug']['id'],
                $item['pharmacy_id'],
                $item['quantity'],
                $item['drug']['price']
            ]);

            // 🔥 MUHIM QISM (ADMIN bilan ulanadi)
            $stmt_stock->execute([
                $item['quantity'],
                $item['drug']['id']
            ]);
        }

        $pdo->commit();

        // savatni tozalash
        unset($_SESSION['cart']);

        header("Location: orders.php?success=1");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Xatolik: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<style>
body { font-family: Arial; background:#f7f7fb; padding:20px; }
.container { max-width:800px; margin:auto; background:#fff; padding:20px; border-radius:10px; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th, td { padding:10px; border-bottom:1px solid #ccc; }
th { background:#f0f0f0; }
.total { text-align:right; font-weight:bold; margin-top:20px; }
button { padding:10px 20px; background:#28a745; color:#fff; border:none; border-radius:6px; }
button:hover { background:#218838; }
a { color:#3E1EE6; display:inline-block; margin-top:15px; }
</style>
</head>
<body>

<div class="container">

<h2>Checkout</h2>

<table>
<tr>
<th>Dori</th>
<th>Miqdor</th>
<th>Narx</th>
<th>Jami</th>
</tr>

<?php foreach ($cart_items as $item): ?>
<tr>
<td><?= htmlspecialchars($item['drug']['name']) ?></td>
<td><?= $item['quantity'] ?></td>
<td><?= number_format($item['drug']['price'],0,' ',' ') ?> so‘m</td>
<td><?= number_format($item['drug']['price'] * $item['quantity'],0,' ',' ') ?> so‘m</td>
</tr>
<?php endforeach; ?>

</table>

<div class="total">
    Jami: <?= number_format($total,0,' ',' ') ?> so‘m
</div>

<form method="POST">
    <button>✅ Buyurtma berish</button>
</form>

<a href="cart.php">← Savatga qaytish</a>

</div>

</body>
</html>