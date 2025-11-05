<?php
require '../config.php';
$id = $_GET['id'] ?? null;
if($id){
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE user_id=?");
    $stmt->execute([$id]);
}
header('Location:list.php'); exit;
