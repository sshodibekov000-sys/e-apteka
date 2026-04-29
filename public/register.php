<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/auth.php';

secure_session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $role     = trim($_POST['role'] ?? 'user');
    $pharmacy_code = trim($_POST['pharmacy_code'] ?? '');

    $pharmacy_id = null;

    // 🔒 ROLE SAFE CHECK
    $role = ($role === 'admin') ? 'admin' : 'user';

    // =========================
    // 🔴 ADMIN BO‘LSA PHARMACY CODE SHART
    // =========================
    if ($role === 'admin') {

        if (empty($pharmacy_code)) {
            $message = "❌ Dorixona kodini kiriting!";
        } else {

            $stmt = $pdo->prepare("SELECT id FROM pharmacies WHERE code = ?");
            $stmt->execute([$pharmacy_code]);
            $pharmacy = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pharmacy) {
                $message = "❌ Dorixona kodi noto‘g‘ri!";
            } else {
                $pharmacy_id = $pharmacy['id'];
            }
        }
    }

    // =========================
    // 🔒 VALIDATION
    // =========================
    if (!$message) {

        if (!$username || !$password || !$phone) {
            $message = "❌ Barcha maydonlarni to‘ldiring!";
        }

        // 📱 PHONE VALIDATION (+998 majburiy)
        elseif (!preg_match('/^\+998[0-9]{9}$/', $phone)) {
            $message = "❌ Telefon formati: +998901234567";
        }

        else {

            // username check
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);

            if ($stmt->fetch()) {
                $message = "❌ Bu username band!";
            }

            else {

                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // =========================
                // 👇 INSERT USER
                // =========================
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, password, phone, role, pharmacy_id)
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $username,
                    $hashed_password,
                    $phone,
                    $role,
                    $pharmacy_id
                ]);

                header("Location: login.php?success=1");
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Register</title>

<style>
body {
    font-family: Arial;
    background:#f5f6ff;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

form {
    background:#fff;
    padding:30px;
    border-radius:12px;
    width:350px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2 {
    text-align:center;
    color:#3E1EE6;
}

input, select, button {
    width:100%;
    padding:10px;
    margin-bottom:12px;
    border-radius:6px;
    border:1px solid #ccc;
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
    color:red;
    text-align:center;
    margin-bottom:10px;
}
</style>
</head>

<body>

<form method="POST">

<h2>Ro‘yxatdan o‘tish</h2>

<?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Parol" required>

<!-- 📱 PHONE -->
<input
    type="tel"
    name="phone"
    placeholder="+998901234567"
    maxlength="13"
    required
>

<!-- 👤 ROLE -->
<select name="role" id="role" onchange="togglePharmacy()">
    <option value="user">User</option>
    <option value="admin">Admin</option>
</select>

<!-- 🏥 PHARMACY CODE (faqat admin uchun) -->
<input
    type="text"
    name="pharmacy_code"
    id="pharmacy_code"
    placeholder="Dorixona kodi"
    style="display:none;"
>

<button type="submit">Ro‘yxatdan o‘tish</button>
<a href="login.php">← Login</a>
</form>

<script>
// pharmacy code show/hide
function togglePharmacy(){
    let role = document.getElementById("role").value;
    document.getElementById("pharmacy_code").style.display =
        role === "admin" ? "block" : "none";
}

// phone fix (+998 majburiy)
const phoneInput = document.querySelector("input[name='phone']");

phoneInput.addEventListener("input", function () {

    let value = this.value.replace(/[^\d]/g, '');

    if (!value.startsWith('998')) {
        value = '998' + value;
    }

    this.value = '+' + value.substring(0, 12);
});
</script>

</body>
</html>