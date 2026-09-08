<?php
session_start();
if(empty($_SESSION['admin_id'])){
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/db.php';
$id = (int) ($_GET['id'] ?? 0);
if ($id > 0){
    $stmt = $pdo->prepare('DELETE FROM termos_glossario WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: glossario.php');
exit;