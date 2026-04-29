<?php
session_start();
require_once "../../includes/CartService.php";
require_once "../../includes/db_connect.php";

$key = $_POST['key'] ?? null;

if (!$key) {
    http_response_code(400);
    exit('Xato: parametr yo‘q');
}

// CartService instance (guest)
$cartService = new CartService($pdo, null, $_SESSION['guest_cart']);

if (isset($_SESSION['guest_cart'][$key])) {
    unset($_SESSION['guest_cart'][$key]);
}

http_response_code(200);
exit('O‘chirildi');
