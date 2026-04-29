<?php
require_once __DIR__ . '/../../includes/db_connect.php';
require_once __DIR__ . '/../../includes/auth.php';
secure_session_start();
require_user();

// POST ma'lumotlari
$drug_id = intval($_POST['drug_id'] ?? 0);
$pharmacy_id = intval($_POST['pharmacy_id'] ?? 0);
$quantity = intval($_POST['quantity'] ?? 1);

if ($drug_id <= 0 || $pharmacy_id <= 0 || $quantity <= 0) {
    header("Location: cart.php");
    exit;
}

// Savat sessiyada
$cart = $_SESSION['cart'] ?? [];

// Agar dori allaqachon bor bo'lsa, miqdorni oshiramiz
$key = null;
foreach($cart as $k => $item){
    if($item['drug_id']==$drug_id && $item['pharmacy_id']==$pharmacy_id){
        $key = $k;
        break;
    }
}

if($key !== null){
    $cart[$key]['quantity'] += $quantity;
}else{
    $cart[] = [
        'drug_id' => $drug_id,
        'pharmacy_id' => $pharmacy_id,
        'quantity' => $quantity
    ];
}

$_SESSION['cart'] = $cart;

header("Location: cart.php");
exit;
