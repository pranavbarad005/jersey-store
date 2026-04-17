<?php
require_once 'includes/db.php';

try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'hero_section'");
    $tableExists = $stmt->rowCount() > 0;

    if ($tableExists) {
        $stmt = $pdo->query("SELECT * FROM hero_section LIMIT 1");
        $hero = $stmt->fetch();
        echo "Table exists and data found: " . json_encode($hero);
    } else {
        echo "Table 'hero_section' does not exist.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
