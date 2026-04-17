<?php
require_once 'includes/db.php';
$stmt = $pdo->query("DESCRIBE hero_section");
$fields = [];
while($row = $stmt->fetch()) {
    $fields[] = $row['Field'];
}
echo "FIELDS: " . implode(", ", $fields) . PHP_EOL;

$stmt = $pdo->query("SELECT * FROM hero_section LIMIT 1");
$data = $stmt->fetch();
echo "DATA: " . json_encode($data, JSON_PRETTY_PRINT) . PHP_EOL;
