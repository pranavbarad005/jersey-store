<?php
require_once 'includes/db.php';
$stmt = $pdo->query("DESCRIBE hero_section");
$schema = $stmt->fetchAll();
echo json_encode($schema, JSON_PRETTY_PRINT);
