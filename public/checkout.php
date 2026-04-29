<?php
session_start();
require_once "../includes/db_connect.php";

$cart = $_SESSION['guest_cart'] ?? [];

if (empty($cart)) {
    die("❌ Savat bo‘sh");
}

try {
    $pdo->beginTransaction();

    $total = 0;

    // ORDER yaratish
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
    $stmt->execute([null, 0]);
    $order_id = $pdo->lastInsertId();

    foreach ($cart as $item) {

        // ❗ ENDI pharmacy_id ham tekshiriladi
        if (!isset($item['drug_id'], $item['pharmacy_id'], $item['qty'])) {
            throw new Exception("❌ Cart format xato");
        }

        $drug_id = (int)$item['drug_id'];
        $pharmacy_id = (int)$item['pharmacy_id'];
        $qty = (int)$item['qty'];

        if ($qty <= 0) {
            throw new Exception("❌ Miqdor noto‘g‘ri");
        }

        // ✅ ENDI pharmacy_drug dan olinadi
        $stmt = $pdo->prepare("
            SELECT price, stock 
            FROM pharmacy_drug 
            WHERE drug_id=? AND pharmacy_id=?
        ");
        $stmt->execute([$drug_id, $pharmacy_id]);
        $drug = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$drug) {
            throw new Exception("❌ Dori topilmadi");
        }

        // STOCK TEKSHIR
        if ($drug['stock'] < $qty) {
            throw new Exception("❌ Yetarli stock yo‘q");
        }

        $subtotal = $drug['price'] * $qty;
        $total += $subtotal;

        // ORDER ITEMS
        $stmt = $pdo->prepare("
            INSERT INTO order_items (order_id, drug_id, qty, price)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$order_id, $drug_id, $qty, $drug['price']]);

        // ✅ ENG MUHIM JOY — STOCK KAMAYADI
        $stmt = $pdo->prepare("
            UPDATE pharmacy_drug 
            SET stock = stock - ?
            WHERE drug_id=? AND pharmacy_id=?
        ");
        $stmt->execute([$qty, $drug_id, $pharmacy_id]);
    }

    // TOTAL update
    $stmt = $pdo->prepare("UPDATE orders SET total=? WHERE id=?");
    $stmt->execute([$total, $order_id]);

    // savat tozalash
    unset($_SESSION['guest_cart']);

    $pdo->commit();

    echo "<h2 style='color:green'>✅ Buyurtma muvaffaqiyatli!</h2>";
    echo "<a href='index.php'>Bosh sahifa</a>";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "<h3 style='color:red'>❌ Xatolik: " . $e->getMessage() . "</h3>";
}
?>