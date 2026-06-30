<?php
require_once 'db.php';
session_start();if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied: You do not have administrator permissions to edit records!");
}

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if a valid post ID is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$message = '';

// Fetch the existing post data to populate the form fields
try {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        die("Post not found!");
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Handle form submission to update the post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($content)) {
        try {
            // Update operation SQL
            $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
            $stmt->execute([$title, $content, $id]);

            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $message = "<p style='color: red;'>Update failed: " . $e->getMessage() . "</p>";
        }
    } else {
        $message = "<p style='color: red;'>Fields cannot be empty.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Post</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background-color: #f4f4f4; }
        .form-container { background: white; padding: 20px; max-width: 600px; margin: auto; border-radius: 5px; box-shadow: 0px 0px 10px #ccc; }
        input[type="text"], textarea { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        textarea { height: 150px; resize: vertical; }
        .btn-update { background: #ffc107; color: black; border: none; padding: 10px 15px; cursor: pointer; font-weight: bold; border-radius: 4px; }
        .btn-cancel { background: #6c757d; color: white; text-decoration: none; padding: 10px 15px; margin-left: 10px; border-radius: 4px; font-weight: bold; display: inline-block; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Edit Blog Post</h2>
    <?php echo $message; ?>
    <form action="edit.php?id=<?php echo $id; ?>" method="POST">
        <label>Post Title:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
        
        <label>Content:</label>
        <textarea name="content" required><?php echo htmlspecialchars($post['content']); ?></textarea>
        
        <button type="submit" class="btn-update">Save Changes</button>
        <a href="index.php" class="btn-cancel">Cancel</a>
    </form>
</div>

</body>
</html>