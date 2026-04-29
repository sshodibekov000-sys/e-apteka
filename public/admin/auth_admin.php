<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Faqat login qilinganini tekshiruvchi funksiya
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /e-apteka/public/login.php");
        exit;
    }
}

// Faqat admin kirishi uchun
function require_admin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header("Location: /e-apteka/public/login.php");
        exit;
    }
}
?>
