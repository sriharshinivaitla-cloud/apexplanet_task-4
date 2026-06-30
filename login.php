<?php
require_once 'db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "All fields are required!";
    } else {
        try {
            // Securely fetch account details using Prepared Statements
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                // Store user context and role globally into the session matrix
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role']; // Storing 'admin' or 'editor'
                
                header("Location: index.php");
                exit;
            } else {
                $error = "Invalid username or password details.";
            }
        } catch (PDOException $e) {
            $error = "Connection error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Login</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { margin-bottom: 20px; color: #1a202c; text-align: center; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; color: #4a5568; }
        .input-group input { width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 6px; }
        .btn { width: 100%; padding: 10px; background: #2d3748; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .error { background: #fed7d7; color: #9b2c2c; padding: 10px; margin-bottom: 15px; border-radius: 6px; text-align: center; font-size: 14px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Secure Login</h2>
    <?php if($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    
    <form action="login.php" method="POST">
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
    <p style="text-align:center; margin-top:15px;"><a href="register.php">Create an Account</a></p>
</div>
</body>
</html>