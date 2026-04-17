<?php
require_once '../includes/db.php';
if(!isset($_SESSION['admin_logged_in'])) { header('Location: /jerseystore/login.php'); exit; }

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if($p && $p['image']) {
    @unlink('../assets/uploads/' . $p['image']);
}

$pdo->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
header('Location: products.php?deleted=1');
exit;