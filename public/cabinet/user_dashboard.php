<?php
// public/cabinet/drugs_list.php
require_once '../../includes/auth.php';
require_once '../../includes/db_connect.php';

secure_session_start();
require_user(); // faqat login qilgan foydalanuvchi

$user_id = $_SESSION['user_id'];

// Dorilar + har bir dorixona + kategoriya + narx, stock
$drugs = $pdo->query("
    SELECT pd.id AS pd_id, d.id AS drug_id, d.name AS drug_name,
           c.name AS category_name, p.id AS pharmacy_id, p.name AS pharmacy_name,
           pd.price, pd.stock
    FROM pharmacy_drug pd
    JOIN drugs d ON pd.drug_id = d.id
    LEFT JOIN categories c ON d.category_id = c.id
    JOIN pharmacies p ON pd.pharmacy_id = p.id
    ORDER BY d.name ASC
")->fetchAll(PDO::FETCH_ASSOC);

// Foydalanuvchi ma'lumotlari
$stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dorilar ro‘yxati</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f7f8fb; font-family: Arial, sans-serif; }
.sidebar { width:260px; position:fixed; top:0; left:0; bottom:0; background:#163E5C; color:#fff; padding:20px; }
.sidebar a { color:#fff; display:block; margin-bottom:10px; text-decoration:none; }
.sidebar a:hover { text-decoration:underline; }
.content { margin-left:280px; padding:20px; }
.table th, .table td { vertical-align: middle; }
.stock-out { color:red; font-weight:bold; }
</style>
<script>
function addToCart(drugId, pharmacyId) {
    fetch('../cabinet/cart_add.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body: 'drug_id='+drugId+'&pharmacy_id='+pharmacyId+'&qty=1'
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        location.reload();
    });
}
</script>
</head>
<body>

<div class="sidebar">
    <h4>Kabinet</h4>
    <hr style="border-color: rgba(255,255,255,0.1)">
    <a href="index.php">Dashboard</a>
    <a href="orders.php">Buyurtmalar</a>
    <a href="cart.php">Savat</a>
    <a href="profile.php">Profil</a>
    <a href="../../logout.php">Chiqish</a>
</div>

<div class="content">
    <h2>Salom, <?= htmlspecialchars($user['username']) ?></h2>
    <h3>Dorilar ro‘yxati</h3>

    <?php if (!$drugs): ?>
        <div class="alert alert-info">Hech qanday dori topilmadi.</div>
    <?php else: ?>
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Dori</th>
                <th>Kategoriya</th>
                <th>Dorixona</th>
                <th>Narx</th>
                <th>Mavjud</th>
                <th>Harakat</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($drugs as $index => $d): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($d['drug_name']) ?></td>
                <td><?= htmlspecialchars($d['category_name'] ?? '-') ?></td>
                <td><?= htmlspecialchars($d['pharmacy_name']) ?></td>
                <td><?= number_format($d['price'],0,' ',' ') ?> so‘m</td>
                <td>
                    <?php if($d['stock']>0): ?>
                        <?= $d['stock'] ?>
                    <?php else: ?>
                        <span class="stock-out">Tugagan</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($d['stock']>0): ?>
                        <button class="btn btn-sm btn-primary" 
                                onclick="addToCart(<?= $d['drug_id'] ?>, <?= $d['pharmacy_id'] ?>)">
                            Savatga qo‘shish
                        </button>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

</body>
</html>
