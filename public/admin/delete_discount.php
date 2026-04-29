<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

/* ======================
   ID tekshirish
====================== */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: discount.php");
    exit;
}

$id = (int)$_GET['id'];

/* ======================
   Mavjudligini tekshirish
====================== */
$stmt = $pdo->prepare("SELECT id FROM discounts WHERE id = ?");
$stmt->execute([$id]);

if (!$stmt->fetch()) {
    header("Location: discount.php");
    exit;
}

/* ======================
   O‘chirish
====================== */
$stmt = $pdo->prepare("DELETE FROM discounts WHERE id = ?");
$stmt->execute([$id]);

/* ======================
   Qaytish
====================== */
header("Location: discount.php?deleted=1");
exit;
