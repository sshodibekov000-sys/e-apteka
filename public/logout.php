<?php
require_once __DIR__ . '/../includes/auth.php';

secure_session_start();

// sessiyani tozalash
$_SESSION = [];

// cookie o‘chirish
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// sessiyani tugatish
session_destroy();

// 🔥 QAYTISH JOYI (BU MUHIM)
header("Location: /e-apteka/public/login.php");
exit;