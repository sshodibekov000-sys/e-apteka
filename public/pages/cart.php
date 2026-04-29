<?php
session_start(); // Savat ma'lumotlarini saqlash uchun
include "../includes/db.php";

// Dorini savatga qo‘shish
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['id'];
    $qty = $_POST['qty'];

    // Dorining ma’lumotlarini bazadan olish
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);
    $product = $result->fetch_assoc();

    if ($product) {
        $item = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'qty' => $qty
        ];
        $_SESSION['cart'][] = $item; // Savatga qo‘shamiz
    }
}

// Savatni tozalash
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Savat</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <h1>🛒 Savat</h1>
    <nav>
        <a href="../public/index.php">Bosh sahifa</a> | 
        <a href="profile.php">Profil</a>
    </nav>
    <hr>

    <?php
    if (!empty($_SESSION['cart'])) {
        $total = 0;
        echo "<table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr><th>Nomi</th><th>Narxi</th><th>Miqdori</th><th>Jami</th></tr>";

        foreach ($_SESSION['cart'] as $item) {
            $sum = $item['price'] * $item['qty'];
            $total += $sum;

            echo "<tr>";
            echo "<td>{$item['name']}</td>";
            echo "<td>{$item['price']} so‘m</td>";
            echo "<td>{$item['qty']}</td>";
            echo "<td>{$sum} so‘m</td>";
            echo "</tr>";
        }

        echo "</table>";
        echo "<h3>Umumiy summa: $total so‘m</h3>";
        echo "<a href='cart.php?clear=true' style='color:red;'>🗑 Savatni tozalash</a>";
    } else {
        echo "<p>Savat hozircha bo‘sh 😔</p>";
    }
    ?>
</body>
</html>
