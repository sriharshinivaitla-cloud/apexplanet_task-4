<?php
require_once 'db.php';
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($content)) {
        try {
            // SQL Insert statement (Create operation)
            $stmt = $pdo->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
            $stmt->execute([$title, $content]);
            
            // Redirect back to dashboard immediately
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $message = "<p style='color: red;'>Failed to save post: " . $e->getMessage() . "</p>";
        }
    } else {
        $message = "<p style='color: red;'>Please fill in all fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Post</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background-color: #f4f4f4; }
        .form-container { background: white; padding: 20px; max-width: 600px; margin: auto; border-radius: 5px; box-shadow: 0px 0px 10px #ccc; }
        input[type="text"], textarea { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        textarea { height: 150px; resize: vertical; }
        .btn-submit { background: #28a745; color: white; border: none; padding: 10px 15px; cursor: pointer; font-weight: bold; border-radius: 4px; }
        .btn-cancel { background: #6c757d; color: white; text-decoration: none; padding: 10px 15px; margin-left: 10px; border-radius: 4px; font-weight: bold; display: inline-block; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add New Blog Post</h2>
    <?php echo $message; ?>
    <form action="create.php" method="POST">
        <label>Post Title:</label>
        <input type="text" name="title" required placeholder="Enter an engaging title">
        
        <label>Content:</label>
        <textarea name="content" required placeholder="Write your post details here..."></textarea>
        
        <button type="submit" class="btn-submit">Publish Post</button>
        <a href="index.php" class="btn-cancel">Cancel</a>
    </form>
</div>

</body>
</html>