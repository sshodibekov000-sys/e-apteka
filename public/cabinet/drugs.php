<?php
require_once "../../includes/db_connect.php";
require_once "../../includes/auth.php";
secure_session_start();
require_user();

// Qidiruv va kategoriya filtri
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

// Kategoriyalarni olish
$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

// Dorilarni olish (filter bilan)
$query = "SELECT * FROM drugs WHERE 1=1";
$params = [];

if ($search != '') {
    $query .= " AND name LIKE :search";
    $params[':search'] = $search . '%';
}

if ($category_id > 0) {
    $query .= " AND category_id = :cat_id";
    $params[':cat_id'] = $category_id;
}

$query .= " ORDER BY name ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$drugs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Dorilar ro‘yxati – Cabinet</title>
<style>
body { font-family: Arial, sans-serif; background:#f5f5f5; padding:20px; margin:0; }
.header { background:#fff; padding:20px; box-shadow:0 2px 6px rgba(0,0,0,0.1); position:sticky; top:0; z-index:100; display:flex; flex-direction:column; align-items:center; }
.header h1 { margin:0 0 10px 0; color:#3E1EE6; }
.filter-form { position:relative; display:flex; gap:10px; width:100%; max-width:600px; }
.filter-form input, .filter-form select, .filter-form button { padding:8px; font-size:16px; border-radius:6px; border:1px solid #ccc; }
#suggestions { background:#fff; border:1px solid #ccc; border-radius:6px; max-height:200px; overflow-y:auto; position:absolute; top:100%; left:0; right:0; z-index:101; display:none; }
#suggestions div:hover { background:#eef; cursor:pointer; }
.drug-container { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; margin-top:20px; }
.drug-card { background:#fff; border-radius:10px; padding:15px; width:220px; text-align:center; box-shadow:0 3px 8px rgba(0,0,0,0.1); transition: transform 0.2s; }
.drug-card:hover { transform: translateY(-5px); }
.drug-card img { width:150px; height:150px; object-fit:contain; margin-bottom:10px; }
.drug-title { font-size:18px; font-weight:bold; margin-bottom:8px; }
.drug-price { color:#3E1EE6; font-weight:bold; margin-bottom:10px; }
.btn-view { display:inline-block; padding:5px 10px; background:#3E1EE6; color:#fff; text-decoration:none; border-radius:5px; }
.btn-view:hover { background:#2c139e; }
</style>
</head>
<body>

<div class="header">
    <h1>Dorilar ro‘yxati</h1>

    <!-- Orqaga tugma -->
    <div style="width:100%; text-align:left; margin-bottom:10px;">
        <a href="index.php" class="btn-view" style="background:#ccc; color:#000;">← Cabinetga qaytish</a>
    </div>

    <!-- Qidiruv formasi -->
    <form method="GET" class="filter-form" onsubmit="return false;">
        <input type="text" id="searchInput" name="search" placeholder="Dorilarni qidirish..." value="<?= htmlspecialchars($search) ?>" autocomplete="off">
        <select name="category_id" id="categorySelect">
            <option value="0">Barcha kategoriyalar</option>
            <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= $category_id === intval($cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" id="filterBtn">Filtrlash</button>
        <div id="suggestions"></div>
    </form>
</div>

<div class="drug-container" id="drugContainer">
    <?php if (empty($drugs)): ?>
        <p>Hech qanday dori topilmadi.</p>
    <?php else: ?>
        <?php foreach ($drugs as $drug): ?>
            <div class="drug-card">
                <?php
                $imagePath = __DIR__ . "/../../public/uploads/drugs/" . $drug['image'];
                if (!empty($drug['image']) && file_exists($imagePath)) {
                    $imgSrc = "/e-apteka/public/uploads/drugs/" . $drug['image'];
                } else {
                    $imgSrc = "/e-apteka/public/images/no-image.png";
                }
                ?>
                <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($drug['name']) ?>">
                <div class="drug-title"><?= htmlspecialchars($drug['name']) ?></div>
                <div class="drug-price"><?= number_format($drug['price'],0,' ',' ') ?> so‘m</div>
                <a href="drug-view.php?id=<?= $drug['id'] ?>" class="btn-view">Batafsil</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Pastki orqaga tugma -->
<div style="text-align:center; margin-top:20px;">
    <a href="index.php" class="btn-view" style="background:#ccc; color:#000;">← Cabinetga qaytish</a>
</div>

<script>
const searchInput = document.getElementById('searchInput');
const suggestions = document.getElementById('suggestions');
const categorySelect = document.getElementById('categorySelect');

// Qidiruv bo‘yicha tavsiyalar
function fetchSuggestions(query) {
    let category = categorySelect.value;
    fetch(`search_suggest.php?query=${encodeURIComponent(query)}&category_id=${category}`)
    .then(res => res.json())
    .then(data => {
        suggestions.innerHTML = '';
        if(data.length > 0){
            suggestions.style.display = 'block';
            data.forEach(item => {
                let div = document.createElement('div');
                div.textContent = item.name;
                div.addEventListener('click', function(){
                    window.location.href = 'drug-view.php?id=' + item.id;
                });
                suggestions.appendChild(div);
            });
        } else {
            suggestions.style.display = 'none';
        }
    });
}

searchInput.addEventListener('input', function() {
    let query = this.value.trim();
    if(query.length > 0){
        fetchSuggestions(query);
    } else {
        suggestions.innerHTML = '';
        suggestions.style.display = 'none';
    }
});

searchInput.addEventListener('blur', function(){
    setTimeout(() => { suggestions.style.display = 'none'; }, 200);
});

// Filter button click
document.getElementById('filterBtn').addEventListener('click', function(){
    window.location.href = `?search=${encodeURIComponent(searchInput.value)}&category_id=${categorySelect.value}`;
});
</script>

</body>
</html>
