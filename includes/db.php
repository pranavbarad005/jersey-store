<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host   = "localhost";
$dbname = "jerseystore_db";
$dbuser = "root";
$dbpass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // alias for legacy code
    $conn = $pdo;
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
