<?php
session_start();

// Foydalanuvchi tizimga kirmagan bo‘lsa
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Admin bo‘lsa admin panelga yo‘naltirish
if ($_SESSION['role'] === 'admin') {
    header('Location: admin/dashboard.php'); // admin bosh sahifa
    exit;
}

// Foydalanuvchi bo‘lsa foydalanuvchi interfeysiga
header('Location: index.php');
exit;
?>
