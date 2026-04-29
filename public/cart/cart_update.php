<?php
session_start();
require_once "../../includes/CartService.php";
require_once "../../includes/db_connect.php";

$key = $_POST['key'] ?? null;
$qty = intval($_POST['qty'] ?? 0);

if (!$key || $qty <= 0) {
    http_response_code(400);
    exit('Xato: parametrlar noto‘g‘ri');
}

// CartService instance yaratish (guest)
$cartService = new CartService($pdo, null, $_SESSION['guest_cart']);

// Update
if (!isset($_SESSION['guest_cart'][$key])) {
    http_response_code(404);
    exit('Item topilmadi');
}

$_SESSION['guest_cart'][$key]['qty'] = $qty;

http_response_code(200);
exit('Yangilandi');
