<?php
require_once "../../includes/db_connect.php";
require_once "../../includes/auth.php";
secure_session_start();
require_user();

header('Content-Type: application/json');

$query = isset($_GET['query']) ? trim($_GET['query']) : '';
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

if ($query === '') { echo json_encode([]); exit; }

$sql = "SELECT id, name FROM drugs WHERE name LIKE :query";
$params = [':query' => $query . '%'];

if ($category_id > 0) {
    $sql .= " AND category_id = :cat_id";
    $params[':cat_id'] = $category_id;
}

$sql .= " ORDER BY name ASC LIMIT 10";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
