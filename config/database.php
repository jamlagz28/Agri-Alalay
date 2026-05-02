<?php
$host = 'localhost';
$dbname = 'agri_alalay';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session only if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>