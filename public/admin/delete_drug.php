<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

$id = $_GET['id'] ?? null;

if ($id) {

    // 1️⃣ Avval dorining rasmini olamiz
    $stmt = $pdo->prepare("SELECT image FROM drugs WHERE id = ?");
    $stmt->execute([$id]);
    $drug = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($drug && !empty($drug['image'])) {
        $image_path = __DIR__ . '/../uploads/drugs/' . $drug['image'];

        // 2️⃣ Agar rasm mavjud bo‘lsa — o‘chiramiz
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // 3️⃣ Endi dorini bazadan o‘chiramiz
    $stmt = $pdo->prepare("DELETE FROM drugs WHERE id = ?");
    $stmt->execute([$id]);
}

// 4️⃣ Dorilar sahifasiga qaytish
header("Location: drugs.php");
exit;
