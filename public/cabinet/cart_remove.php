<?php
require_once __DIR__ . '/../../includes/auth.php';
secure_session_start();
require_user();

$key = intval($_POST['key'] ?? -1);
$cart = $_SESSION['cart'] ?? [];

if(isset($cart[$key])){
    unset($cart[$key]);
    $_SESSION['cart'] = array_values($cart);
}

header("Location: cart.php");
exit;
