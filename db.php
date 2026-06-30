<?php
$host = "127.0.0.1";
$port = 3307; // Your custom XAMPP MySQL port
$user = "root";
$password = "";
$dbname = "blog";

try {
    // Establishing connection using PDO on port 3307
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password);
    
    // Set error mode to exception to catch issues easily
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>