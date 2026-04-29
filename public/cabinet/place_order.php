<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_user();

$user_id = $_SESSION['user_id'];

/* 1️⃣ Savatdan dorilarni olish */
$cart = $pdo->prepare("
    SELECT 
        c.drug_id,
        c.quantity,
        d.price
    FROM cart c
    JOIN drugs d ON c.drug_id = d.id
    WHERE c.user_id = ?
");
$cart->execute([$user_id]);
$items = $cart->fetchAll(PDO::FETCH_ASSOC);

if (!$items) {
    die("Savat bo‘sh");
}

/* 2️⃣ Jami summa */
$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}

/* 3️⃣ ORDERS ga yozish */
$pdo->beginTransaction();

$order_stmt = $pdo->prepare("
    INSERT INTO orders (user_id, total, status)
    VALUES (?, ?, 'pending')
");
$order_stmt->execute([$user_id, $total]);

$order_id = $pdo->lastInsertId();

/* 4️⃣ ORDER_ITEMS ga yozish */
$item_stmt = $pdo->prepare("
    INSERT INTO order_items (order_id, drug_id, quantity, price)
    VALUES (?, ?, ?, ?)
");

foreach ($items as $item) {
    $item_stmt->execute([
        $order_id,
        $item['drug_id'],
        $item['quantity'],
        $item['price']
    ]);
}

/* 5️⃣ Savatni tozalash */
$pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$user_id]);

$pdo->commit();

/* 6️⃣ ORDERS ga yo‘naltirish */
header("Location: orders.php");
exit;
