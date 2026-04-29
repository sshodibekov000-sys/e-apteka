<?php
require_once "../../includes/db_connect.php"; // PDO ulanish
require_once "../../includes/auth.php";
secure_session_start();
require_user(); // foydalanuvchi kirgan bo‘lishi kerak

// Aksiyalarni olish (so‘nggi 10 ta)
$stmt = $pdo->query("SELECT * FROM discounts ORDER BY created_at DESC LIMIT 10");
$discounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Aksiya va Chegirmalar</title>
<style>
body { font-family: Arial, sans-serif; background:#f5f5f5; padding:20px; margin:0; }
.container { max-width:1000px; margin:0 auto; }
h1 { text-align:center; color:#3E1EE6; margin-bottom:30px; }
.discounts-container { display:flex; flex-wrap:wrap; gap:20px; justify-content:center; }
.discount-card { background:#fff; border-radius:10px; overflow:hidden; width:300px; box-shadow:0 3px 10px rgba(0,0,0,0.1); }
.discount-card img { width:100%; height:180px; object-fit:cover; }
.discount-content { padding:15px; }
.discount-content h3 { margin:0 0 10px; color:#2b0eb0; font-size:18px; }
.discount-content p { font-size:14px; color:#333; margin-bottom:10px; }
.discount-date { font-size:12px; color:#555; display:block; margin-bottom:10px; }
.btn-view { display:inline-block; padding:6px 12px; background:#3E1EE6; color:#fff; border-radius:6px; text-decoration:none; }
.btn-view:hover { background:#2c139e; }
.back-btn { display:inline-block; margin:20px 0; padding:6px 12px; background:#ccc; color:#000; border-radius:6px; text-decoration:none; }
.timer { font-size:13px; color:#ff6600; margin-bottom:10px; }
</style>
</head>
<body>

<div class="container">
    <h1>Aksiya va Chegirmalar</h1>

    <a href="../index.php" class="back-btn">← Asosiy sahifaga</a>

    <div class="discounts-container">
        <?php if(empty($discounts)): ?>
            <p>Hozircha aksiyalar mavjud emas.</p>
        <?php else: ?>
            <?php foreach($discounts as $d): ?>
                <div class="discount-card">
                    <?php if(!empty($d['image']) && file_exists(__DIR__ . "/../../uploads/" . $d['image'])): ?>
                        <img src="../../uploads/<?= htmlspecialchars($d['image']) ?>" alt="<?= htmlspecialchars($d['title']) ?>">
                    <?php else: ?>
                        <img src="../../uploads/no-image.png" alt="No image">
                    <?php endif; ?>
                    <div class="discount-content">
                        <h3><?= htmlspecialchars($d['title']) ?></h3>
                        <p><?= htmlspecialchars($d['content']) ?></p>
                        <span class="discount-date">Amal qilish muddati: <?= date("d M Y", strtotime($d['created_at'])) ?></span>
                        <div class="timer" data-deadline="<?= htmlspecialchars($d['deadline'] ?? $d['created_at']) ?>"></div>
                        <a href="view.php?id=<?= $d['id'] ?>" class="btn-view">Batafsil →</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function startCountdown() {
    const timers = document.querySelectorAll(".timer");
    timers.forEach(timer => {
        const deadline = new Date(timer.getAttribute("data-deadline")).getTime();

        function updateTimer() {
            const now = new Date().getTime();
            const diff = deadline - now;

            if (diff <= 0) {
                timer.innerHTML = "⏰ Aksiya tugadi!";
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            timer.innerHTML = `⏳ ${days} kun, ${hours} soat, ${minutes} daqiqa, ${seconds} soniya qoldi`;
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    });
}
document.addEventListener("DOMContentLoaded", startCountdown);
</script>

</body>
</html>
