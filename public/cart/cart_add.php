
<?php
session_start();
require_once "../../includes/db_connect.php";
require_once "../../includes/helpers.php";
require_once "../../includes/CartService.php";

// POST ma'lumotlar
$drugId     = sanitize_int($_POST['drug_id'] ?? null);
$pharmacyId = sanitize_int($_POST['pharmacy_id'] ?? null);
$qty        = sanitize_int($_POST['qty'] ?? 1);

if (!$drugId || !$pharmacyId || $qty <= 0) {
    abort("Noto‘g‘ri so‘rov");
}

// CartService instance (guest)
$cartService = new CartService($pdo, null, $_SESSION['guest_cart'] ?? []);

try {
    // Savatga qo‘shish
    $cartService->addGuestItem($drugId, $pharmacyId, $qty);

    // Sessionga saqlash
    $_SESSION['guest_cart'] = $cartService->guestCart;

    // Redirect
    redirect("/e-apteka/public/cart/cart.php");

} catch (Throwable $e) {
    abort("Xato: " . $e->getMessage());
}
