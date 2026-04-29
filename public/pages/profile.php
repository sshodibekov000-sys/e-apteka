<?php
session_start();
include "../includes/db.php";

// Login jarayoni
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user'] = $user;
        header("Location: profile.php");
        exit;
    } else {
        $error = "Email yoki parol xato!";
    }
}

// Chiqish (logout)
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: profile.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Profil</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <h1>👤 Profil sahifasi</h1>
    <nav>
        <a href="../public/index.php">Bosh sahifa</a> | 
        <a href="cart.php">Savat</a>
    </nav>
    <hr>

    <?php if (isset($_SESSION['user'])): ?>
        <h2>Salom, <?php echo $_SESSION['user']['name']; ?>!</h2>
        <p>Email: <?php echo $_SESSION['user']['email']; ?></p>
        <p>Buyurtmalar soni: 0 (hozircha test)</p>
        <a href="profile.php?logout=true">🚪 Chiqish</a>
    <?php else: ?>
        <h2>Tizimga kirish</h2>
        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST">
            <label>Email:</label><br>
            <input type="email" name="email" required><br><br>
            <label>Parol:</label><br>
            <input type="password" name="password" required><br><br>
            <button type="submit" name="login">Kirish</button>
        </form>
        <p>Agar profilingiz bo‘lmasa, <a href="#">ro‘yxatdan o‘ting</a>.</p>
    <?php endif; ?>
</body>
</html>
