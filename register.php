<?php
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // 1. SERVER-SIDE VALIDATION
    if (empty($username) || empty($password)) {
        $error = "All fields are strictly required!";
    } elseif (strlen($password) < 6) {
        $error = "Security validation failed: Password must be at least 6 characters long!";
    } else {
        try {
            // 2. PREPARED STATEMENT to check if user exists safely
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
            $stmt->execute([$username]);
            
            if ($stmt->fetchColumn() > 0) {
                $error = "Username is already taken!";
            } else {
                // Securely hash password and save with default role 'editor'
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                
                $insert_stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'editor')");
                if ($insert_stmt->execute([$username, $hashed_password])) {
                    $success = "Account successfully registered! You can now login.";
                }
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Registration</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { margin-bottom: 20px; color: #1a202c; text-align: center; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; color: #4a5568; }
        .input-group input { width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 6px; }
        .btn { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .msg { padding: 10px; margin-bottom: 15px; border-radius: 6px; font-size: 14px; text-align: center; }
        .error { background: #fed7d7; color: #9b2c2c; }
        .success { background: #c6f6d5; color: #22543d; }
    </style>
</head>
<body>
<div class="card">
    <h2>Secure Signup</h2>
    <?php if($error): ?><div class="msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if($success): ?><div class="msg success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    
    <form action="register.php" method="POST">
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="input-group">
            <label>Password (Min 6 chars)</label>
            <input type="password" name="password" minlength="6" required>
        </div>
        <button type="submit" class="btn">Register</button>
    </form>
    <p style="text-align:center; margin-top:15px;"><a href="login.php">Back to Login</a></p>
</div>
</body>
</html>