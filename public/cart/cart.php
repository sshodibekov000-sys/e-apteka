<?php
session_start();
require_once "../../includes/db_connect.php";

$cartItems = $_SESSION['guest_cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Savat</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body {
    font-family: Arial, sans-serif;
    background:#f4f6ff;
    margin:20px;
}

h1 {
    text-align:center;
    color:#3E1EE6;
}

/* TABLE */
table {
    border-collapse: collapse;
    width: 100%;
    max-width: 1000px;
    margin:auto;
    background:#fff;
    border-radius:10px;
    overflow:hidden;
}

th, td {
    border:1px solid #eee;
    padding:12px;
    text-align:left;
}

th {
    background:#3E1EE6;
    color:#fff;
}

/* BUTTON */
button {
    padding:6px 12px;
    border-radius:6px;
    background:#3E1EE6;
    color:#fff;
    border:none;
    cursor:pointer;
}

button:hover {
    background:#2c139e;
}

button:disabled {
    background:#999;
    cursor:not-allowed;
}

/* INPUT */
input[type=number] {
    width:60px;
    padding:5px;
}

/* STOCK */
.stock {
    font-size:12px;
    margin-top:5px;
}

.stock-ok { color:green; }
.stock-zero { color:red; }

/* TOTAL */
.total-box {
    text-align:center;
    margin-top:20px;
    font-size:20px;
    font-weight:bold;
    color:#3E1EE6;
}

/* CHECKOUT */
.checkout-btn {
    display:block;
    margin:20px auto;
    padding:12px 25px;
    font-size:16px;
}

/* MOBILE */
@media(max-width:600px){
    table, thead, tbody, th, td, tr {
        display:block;
    }

    th { display:none; }

    td {
        margin-bottom:10px;
        position:relative;
        padding-left:50%;
    }

    td:before {
        position:absolute;
        top:10px;
        left:10px;
        width:45%;
        font-weight:bold;
    }

    td:nth-of-type(1):before { content: "Dori"; }
    td:nth-of-type(2):before { content: "Dorixona"; }
    td:nth-of-type(3):before { content: "Narx"; }
    td:nth-of-type(4):before { content: "Soni"; }
    td:nth-of-type(5):before { content: "Jami"; }
    td:nth-of-type(6):before { content: "Harakat"; }
}
</style>

<script>
function updateQty(key) {
    const qty = document.getElementById('qty-'+key).value;

    fetch('cart_update.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body: 'key='+key+'&qty='+qty
    }).then(()=>location.reload());
}

function removeItem(key) {
    fetch('cart_remove.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body: 'key='+key
    }).then(()=>location.reload());
}
</script>
</head>

<body>

<h1>🛒 Savat</h1>

<?php if (!$cartItems): ?>
    <p style="text-align:center;">Savat bo‘sh</p>
<?php else: ?>

<table>
<tr>
    <th>Dori</th>
    <th>Dorixona</th>
    <th>Narx</th>
    <th>Soni</th>
    <th>Jami</th>
    <th>Harakat</th>
</tr>

<?php
foreach($cartItems as $key => $item):

    $stmt = $pdo->prepare("
        SELECT d.name AS drug_name, d.stock, p.name AS pharmacy_name, pd.price
        FROM drugs d
        JOIN pharmacy_drug pd ON pd.drug_id = d.id AND pd.pharmacy_id = ?
        JOIN pharmacies p ON p.id = pd.pharmacy_id
        WHERE d.id = ?
        LIMIT 1
    ");
    $stmt->execute([$item['pharmacy_id'], $item['drug_id']]);
    $row = $stmt->fetch();

    if (!$row) continue;

    // STOCK tekshiruv (server side correction)
    if ($item['qty'] > $row['stock']) {
        $_SESSION['guest_cart'][$key]['qty'] = $row['stock'];
        $item['qty'] = $row['stock'];
    }

    $subtotal = $row['price'] * $item['qty'];
    $total += $subtotal;
?>

<tr>

<td><?= htmlspecialchars($row['drug_name']) ?></td>

<td><?= htmlspecialchars($row['pharmacy_name']) ?></td>

<td><?= number_format($row['price'],0,' ',' ') ?> so‘m</td>

<td>
    <input type="number"
           id="qty-<?= $key ?>"
           value="<?= $item['qty'] ?>"
           min="1"
           max="<?= $row['stock'] ?>">

    <br>

    <?php if ($row['stock'] > 0): ?>
        <small class="stock stock-ok">
            Qolgan: <?= $row['stock'] ?>
        </small>
    <?php else: ?>
        <small class="stock stock-zero">
            Tugagan
        </small>
    <?php endif; ?>

    <br>

    <?php if ($row['stock'] > 0): ?>
        <button onclick="updateQty('<?= $key ?>')">Yangilash</button>
    <?php else: ?>
        <button disabled>Yo‘q</button>
    <?php endif; ?>
</td>

<td><?= number_format($subtotal,0,' ',' ') ?> so‘m</td>

<td>
    <button onclick="removeItem('<?= $key ?>')">O‘chirish</button>
</td>

</tr>

<?php endforeach; ?>

</table>

<div class="total-box">
    Jami: <?= number_format($total,0,' ',' ') ?> so‘m
</div>

<!-- CHECKOUT -->
<a href="/e-apteka/public/checkout.php">
    <button class="checkout-btn">Buyurtma berish</button>
</a>

<?php endif; ?>

</body>
</html>