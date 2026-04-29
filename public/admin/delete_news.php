<?php
require_once "../../includes/auth.php";
require_once "../../includes/db_connect.php";

secure_session_start();
require_admin();

$id = $_GET['id'] ?? null;
if($id){
    $stmt = $pdo->prepare("DELETE FROM news WHERE id=?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;
