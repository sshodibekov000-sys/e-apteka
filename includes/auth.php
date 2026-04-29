<?php
// includes/auth.php

/* ===============================
   XAVFSIZ SESSIYA BOSHLASH
================================ */
function secure_session_start()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    } elseif (time() - $_SESSION['created'] > 1800) { // 30 daqiqa
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}

/* ===============================
   LOGIN
================================ */
function login_user($username, $password)
{
    global $pdo;

    $stmt = $pdo->prepare("
        SELECT id, username, password, role
        FROM users
        WHERE username = ?
        LIMIT 1
    ");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        secure_session_start();

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        return true;
    }

    return false;
}

/* ===============================
   HOLAT TEKSHIRISH
================================ */
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function is_admin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/* ===============================
   RUXSATLAR
================================ */
function require_login()
{
    if (!is_logged_in()) {
        header("Location: /e-apteka/public/login.php");
        exit;
    }
}

function require_user()
{
    require_login();
}

function require_admin()
{
    require_login();

    if (!is_admin()) {
        header("Location: /e-apteka/public/cabinet/index.php");
        exit;
    }
}

/* ===============================
   LOGOUT
================================ */
function logout_user()
{
    secure_session_start();

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
}
