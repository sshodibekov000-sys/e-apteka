<?php
require_once "../../includes/db_connect.php"; // PDO ulanish

$query = isset($_GET['query']) ? trim($_GET['query']) : '';
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

if ($query == '') {
    echo json_encode([]);
    exit;
}

// Faqat boshida query bilan boshlanadigan dorilar
$sql = "SELECT id, name FROM drugs WHERE name LIKE :query";
$params = [':query' => "$query%"]; // % oxirida, boshi bilan moslash

if ($category_id > 0) {
    $sql .= " AND category_id = :cat_id";
    $params[':cat_id'] = $category_id;
}

$sql .= " ORDER BY name ASC LIMIT 10";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);
?>
