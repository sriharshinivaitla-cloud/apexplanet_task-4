<?php
require_once 'db.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied: You do not have administrator permissions to delete records!");
}

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Execute deletion if an ID parameter exists
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Delete operation SQL
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        die("Failed to delete post: " . $e->getMessage());
    }
}

// Redirect right back to the dashboard list view
header("Location: index.php");
exit;
?>