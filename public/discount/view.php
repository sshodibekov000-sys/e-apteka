<?php
require_once "../../includes/db_connect.php"; // PDO ulanish

// ID olish
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("Aksiya topilmadi.");
}

// Aksiya ma’lumotlarini olish
$stmt = $pdo->prepare("SELECT * FROM discounts WHERE id = :id");
$stmt->execute([':id' => $id]);
$discount = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$discount) {
    die("Bunday aksiya mavjud emas.");
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($discount['title']) ?></title>
<style>
body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:20px; }
.container { max-width:800px; margin:30px auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
h1 { color:#3E1EE6; margin-bottom:15px; }
p { color:#333; line-height:1.6; }
img { width:100%; max-height:400px; object-fit:cover; border-radius:8px; margin-bottom:15px; }
.discount-date { font-size:14px; color:#777; margin-bottom:10px; display:block; }
.timer { font-weight:bold; color:#ff6600; margin-bottom:20px; }
.btn-back { display:inline-block; margin-top:20px; padding:6px 12px; background:#ccc; color:#000; border-radius:6px; text-decoration:none; }
.btn-back:hover { background:#aaa; }
</style>
</head>
<body>

<div class="container">
    <h1><?= htmlspecialchars($discount['title']) ?></h1>
    <?php if(!empty($discount['image']) && file_exists(__DIR__ . "/../../uploads/" . $discount['image'])): ?>
        <img src="../../uploads/<?= htmlspecialchars($discount['image']) ?>" alt="<?= htmlspecialchars($discount['title']) ?>">
    <?php endif; ?>
    <span class="discount-date">Amal qilish muddati: <?= date('d-m-Y', strtotime($discount['deadline'])) ?></span>
    <div class="timer" data-deadline="<?= htmlspecialchars($discount['deadline']) ?>"></div>
    <p><?= nl2br(htmlspecialchars($discount['content'])) ?></p>

    <a href="index.php" class="btn-back">← Orqaga</a>
</div>

<script>
// Countdown funksiyasi
function startCountdown() {
    const timers = document.querySelectorAll(".timer");

    timers.forEach(timer => {
        if (timer.countdownInterval) clearInterval(timer.countdownInterval);

        const deadline = new Date(timer.getAttribute("data-deadline")).getTime();

        function updateTimer() {
            const now = new Date().getTime();
            const diff = deadline - now;

            if (diff <= 0) {
                timer.innerHTML = "⏰ Aksiya tugadi!";
                clearInterval(timer.countdownInterval);
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            timer.innerHTML = `⏳ ${days} kun, ${hours} soat, ${minutes} daqiqa, ${seconds} soniya qoldi`;
        }

        updateTimer();
        timer.countdownInterval = setInterval(updateTimer, 1000);
    });
}

document.addEventListener("DOMContentLoaded", startCountdown);
</script>

</body>
</html>
