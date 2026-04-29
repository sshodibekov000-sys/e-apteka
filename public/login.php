<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';

secure_session_start();

$message = '';
$username = '';

if (isset($_GET['info'])) {
    $message = trim($_GET['info']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$username || !$password) {
        $message = "Iltimos, barcha maydonlarni to‘ldiring.";
    } else {

        // 🔴 MUHIM: pharmacy_id ham olinadi
        $stmt = $pdo->prepare("
            SELECT id, username, password, role, pharmacy_id
            FROM users
            WHERE username = :username
        ");

        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

            // ======================
            // 🔐 SESSION
            // ======================
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['pharmacy_id'] = $user['pharmacy_id'];

            // ======================
            // 🔀 REDIRECT
            // ======================
            if ($user['role'] === 'admin') {
                header("Location: ../public/admin/index.php");
                exit;
            } else {
                header("Location: ../public/cabinet/index.php");
                exit;
            }

        } else {
            $message = "❌ Username yoki parol noto‘g‘ri.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>
body {
    font-family: Arial;
    background:#f5f5f5;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

form {
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    width:100%;
    max-width:400px;
}

h2 {
    text-align:center;
    color:#3E1EE6;
}

input, button {
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:16px;
}

button {
    background:#3E1EE6;
    color:#fff;
    border:none;
    cursor:pointer;
}

button:hover {
    background:#2c139e;
}

.message {
    text-align:center;
    color:red;
    margin-bottom:10px;
}

a {
    display:block;
    text-align:center;
    margin-top:10px;
    color:#3E1EE6;
    text-decoration:none;
}

a:hover {
    text-decoration:underline;
}
</style>
</head>

<body>

<form method="POST">

<h2>Login</h2>

<?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($username) ?>" required>

<input type="password" name="password" placeholder="Parol" required>

<button type="submit">Kirish</button>

<a href="register.php">Ro‘yxatdan o‘tish →</a>
<a href="/e-apteka/public/index.php">← Bosh sahifa</a>

</form>

</body>
</html>