<?php
require_once 'includes/db.php';
$stmt = $pdo->query("DESCRIBE hero_section");
while($row = $stmt->fetch()) {
    echo $row['Field'] . "\n";
}
echo "---DATA---\n";
$stmt = $pdo->query("SELECT * FROM hero_section LIMIT 1");
$data = $stmt->fetch();
print_r($data);
