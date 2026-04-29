<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db_connect.php';

secure_session_start();
require_admin();

/* ======================
   Xabarlar
====================== */
$messages = $pdo->query("
    SELECT id, name, email, message, created_at
    FROM contact_messages
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Aloqa xabarlari</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f2f6ff; font-family: Arial; }
.container { margin-top:40px; }
.btn-primary { background:#3E1EE6; border:none; }
.btn-primary:hover { background:#5a39d8; }
.btn-danger { border:none; }
</style>
</head>
<body>

<div class="container">

<div class="d-flex justify-content-between mb-3">
    <h2>✉️ Aloqa xabarlari</h2>
    <a href="index.php" class="btn btn-primary">⬅ Orqaga</a>
</div>

<table class="table table-bordered table-striped">
<thead style="background:#3E1EE6;color:white">
<tr>
    <th>ID</th>
    <th>Ism</th>
    <th>Email</th>
    <th>Xabar</th>
    <th>Sana</th>
    <th>Amallar</th>
</tr>
</thead>
<tbody>

<?php if (!$messages): ?>
<tr>
    <td colspan="6" class="text-center">Hozircha xabarlar yo‘q</td>
</tr>
<?php endif; ?>

<?php foreach ($messages as $m): ?>
<tr>
    <td><?= $m['id'] ?></td>
    <td><?= htmlspecialchars($m['name']) ?></td>
    <td><?= htmlspecialchars($m['email']) ?></td>
    <td><?= nl2br(htmlspecialchars($m['message'])) ?></td>
    <td><?= $m['created_at'] ?></td>
    <td>
        <a href="delete_contact.php?id=<?= $m['id'] ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('Xabarni o‘chirasizmi?')">
           O‘chirish
        </a>
    </td>
</tr>
<?php endforeach; ?>

</tbody>
</table>

</div>
</body>
</html>
