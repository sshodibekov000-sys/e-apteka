<?php
require_once "../../includes/auth.php";  // Foydalanuvchi sessiyasi
require_login(); // Foydalanuvchi bo‘lishi kerak
require_once "../../includes/db_connect.php"; // PDO ulanish

// ID olish URL orqali
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("Dori ID topilmadi.");
}

// Dori ma'lumotlarini olish (kategoriya bilan)
$stmt = $pdo->prepare("
    SELECT d.*, c.name AS category_name 
    FROM drugs d 
    LEFT JOIN categories c ON d.category_id = c.id
    WHERE d.id = :id
");
$stmt->execute([':id' => $id]);
$drug = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$drug) {
    die("Bunday dori topilmadi.");
}

// Dorixonalarni olish
$ph_stmt = $pdo->prepare("
    SELECT p.*, pd.price, pd.stock
    FROM pharmacy_drug pd
    JOIN pharmacies p ON pd.pharmacy_id = p.id
    WHERE pd.drug_id = :id
");
$ph_stmt->execute([':id' => $id]);
$pharmacies = $ph_stmt->fetchAll(PDO::FETCH_ASSOC);

// Reviews olish
$rev_stmt = $pdo->prepare("SELECT * FROM reviews WHERE drug_id = :id ORDER BY created_at DESC");
$rev_stmt->execute([':id' => $id]);
$reviews = $rev_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($drug['name']) ?> — Batafsil</title>
<style>
body { font-family: Arial,sans-serif; background:#f7f7fb; margin:0; padding:20px; }
.container { max-width:900px; margin:30px auto; background:#fff; border-radius:10px; padding:25px; box-shadow:0 6px 20px rgba(0,0,0,0.08); }
.flex { display:flex; gap:30px; flex-wrap:wrap; }
.image-box img { width:300px;height:300px;object-fit:contain;border-radius:8px;background:#fafafa;padding:10px; }
.info-box { flex:1; min-width:260px; }
h1 { color:#2b0eb0; margin-bottom:10px; }
.price { font-size:22px;color:#ff6600;font-weight:700;margin:10px 0; }
.desc { white-space:pre-wrap;color:#333;line-height:1.6;margin-bottom:10px; }
.meta { margin-bottom:5px;color:#555; }
.btns { display:flex; gap:12px; flex-wrap:wrap; margin-top:20px; }
.btn-back, .btn-cart { padding:10px 16px;border-radius:8px;text-decoration:none;font-weight:600; }
.btn-back { background:#eef0ff;color:#2b0eb0;border:1px solid #d6d8ff; }
.btn-cart { background:#3E1EE6;color:#fff; border:none; cursor:pointer; }
.btn-back:hover { background:#d6d8ff; }
.btn-cart:hover { background:#2c139e; }
.instruction { background-color:#cce0ff; padding:20px; border-radius:10px; margin-top:30px; }
.instruction h2 { color:#2b0eb0; margin-top:0; }
.review-section { margin-top:40px; padding:20px; background:#f0f0ff; border-radius:10px; }
.pharmacy { padding:10px; border-bottom:1px solid #ccc; margin-bottom:10px; }
</style>
</head>
<body>

<div class="container">
    <div class="flex">
        <div class="image-box">
            <?php if (!empty($drug['image']) && file_exists(__DIR__ . "/../uploads/" . $drug['image'])): ?>
                <img src="../uploads/<?= htmlspecialchars($drug['image']) ?>" alt="<?= htmlspecialchars($drug['name']) ?>">
            <?php else: ?>
                <img src="../uploads/no-image.png" alt="No image">
            <?php endif; ?>
        </div>
        <div class="info-box">
            <h1><?= htmlspecialchars($drug['name']) ?></h1>
            <div class="price"><?= number_format($drug['price'],0,' ',' ') ?> so‘m</div>
            <div class="desc"><?= nl2br(htmlspecialchars($drug['description'])) ?></div>
            <div class="meta"><strong>Kategoriya:</strong> <?= htmlspecialchars($drug['category_name'] ?? '-') ?></div>
            <div class="meta"><strong>Faol modda:</strong> <?= htmlspecialchars($drug['active_substance'] ?? '-') ?></div>
            <div class="meta"><strong>Ishlab chiqaruvchi:</strong> <?= htmlspecialchars($drug['manufacturer'] ?? '-') ?></div>
            <div class="meta"><strong>Ishlab chiqarilgan joyi:</strong> <?= htmlspecialchars($drug['manufacturer_place'] ?? '-') ?></div>

            <div class="btns">
                <a href="index.php" class="btn-back">← Orqaga</a>

                <!-- Savatga qo‘shish formasi -->
                <?php if(count($pharmacies) > 0): ?>
               <form method="POST" action="/e-apteka/cabinet/cart/cart_add.php" style="display:flex; gap:10px; flex-wrap:wrap;">
                    <input type="hidden" name="drug_id" value="<?= $drug['id'] ?>">
                    <select name="pharmacy_id" required>
                        <option value="">Dorixonani tanlang</option>
                        <?php foreach($pharmacies as $ph): ?>
                        <option value="<?= $ph['id'] ?>">
                            <?= htmlspecialchars($ph['name']) ?> — <?= number_format($ph['price'],0,' ',' ') ?> so‘m
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn-cart">Savatga qo‘shish</button>
                </form>
                <?php else: ?>
                    <span class="btn-cart" style="background:#ccc; cursor:not-allowed;">Dorixona mavjud emas</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="instruction">
        <h2>Qo'llanma</h2>
        <p><strong>Qadoqda soni:</strong> <?= htmlspecialchars($drug['quantity'] ?? '-') ?></p>
        <p><strong>Tarkibi va ishlab chiqarilish shakli:</strong> <?= nl2br(htmlspecialchars($drug['composition'] ?? '-')) ?></p>
        <p><strong>Qo'llanilishi:</strong> <?= nl2br(htmlspecialchars($drug['usage_text'] ?? '-')) ?></p>
        <p><strong>Qo'llanilmaydigan holatlar:</strong> <?= nl2br(htmlspecialchars($drug['contraindications'] ?? '-')) ?></p>
        <p><strong>Hajm/og‘irlik:</strong> <?= htmlspecialchars($drug['weight'] ?? '-') ?></p>
    </div>

    <h2>Dorixona va narx ma'lumotlari</h2>
    <?php if(count($pharmacies) > 0): ?>
        <?php foreach($pharmacies as $ph): ?>
        <div class="pharmacy">
            <h3><?= htmlspecialchars($ph['name']) ?></h3>
            <p><strong>Manzil:</strong> <?= htmlspecialchars($ph['address']) ?></p>
            <p><strong>Telefon:</strong> <?= htmlspecialchars($ph['phone']) ?></p>
            <p><strong>Ish vaqti:</strong> <?= htmlspecialchars($ph['working_hours']) ?></p>
            <p><strong>Narxi:</strong> <?= number_format($ph['price'],0,' ',' ') ?> so‘m</p>
            <p><strong>Omborda:</strong> <?= $ph['stock'] ?> dona</p>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Bu dori hech qanday dorixonada mavjud emas.</p>
    <?php endif; ?>

    <div class="review-section">
        <h2>Fikr va mulohazalar</h2>
        <form action="submit_review.php" method="POST" style="margin-bottom:20px;">
            <input type="hidden" name="drug_id" value="<?= $drug['id'] ?>">
            <p>
                <label>Ismingiz:</label><br>
                <input type="text" name="name" required>
            </p>
            <p>
                <label>Reyting:</label><br>
                <select name="rating" required>
                    <option value="">Tanlang</option>
                    <option value="1">⭐</option>
                    <option value="2">⭐⭐</option>
                    <option value="3">⭐⭐⭐</option>
                    <option value="4">⭐⭐⭐⭐</option>
                    <option value="5">⭐⭐⭐⭐⭐</option>
                </select>
            </p>
            <p>
                <label>Fikringiz:</label><br>
                <textarea name="comment" rows="4" required></textarea>
            </p>
            <button type="submit" style="padding:10px 16px; border:none; border-radius:6px; background:#3E1EE6; color:#fff;">Yuborish</button>
        </form>

        <div class="reviews">
            <h3>Mavjud fikrlar:</h3>
            <?php if(count($reviews) > 0): ?>
                <?php foreach($reviews as $rev): ?>
                    <div style="padding:10px; border-bottom:1px solid #ccc;">
                        <strong><?= htmlspecialchars($rev['name']) ?></strong> — <?= str_repeat("⭐", $rev['rating']) ?><br>
                        <?= nl2br(htmlspecialchars($rev['comment'])) ?><br>
                        <small style="color:#777;"><?= $rev['created_at'] ?></small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Hozircha fikrlar mavjud emas.</p>
            <?php endif; ?>
        </div>
    </div>

</div>

</body>
</html>
