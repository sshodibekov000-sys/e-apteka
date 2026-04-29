<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';
secure_session_start();
require_user();

$cart = $_SESSION['cart'] ?? [];
$quantities = $_POST['quantities'] ?? [];

foreach($quantities as $key => $qty){
    $qty = intval($qty);
    if(isset($cart[$key])){
        if($qty > 0){
            $cart[$key]['quantity'] = $qty;
        }else{
            unset($cart[$key]);
        }
    }
}

$_SESSION['cart'] = array_values($cart);
header("Location: cart.php");
exit;
