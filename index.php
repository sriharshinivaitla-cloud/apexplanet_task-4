<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$posts_per_page = 3; 
$current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) { $current_page = 1; }
$offset = ($current_page - 1) * $posts_per_page;

// Establish active role metrics for authorization visibility checks
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'editor';

try {
    if (!empty($search)) {
        // Secure Prepared Statement query parsing
        $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE title LIKE ? OR content LIKE ?");
        $count_stmt->execute(["%$search%", "%$search%"]);
        $total_posts = $count_stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT * FROM posts WHERE title LIKE ? OR content LIKE ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $stmt->bindValue(1, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(2, "%$search%", PDO::PARAM_STR);
        $stmt->bindValue(3, $posts_per_page, PDO::PARAM_INT);
        $stmt->bindValue(4, $offset, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $total_posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();

        $stmt = $pdo->prepare("SELECT * FROM posts ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $stmt->bindValue(1, $posts_per_page, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
    }

    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total_pages = ceil($total_posts / $posts_per_page);

} catch (PDOException $e) {
    die("Security Engine Failure: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secured Enterprise Dashboard</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; color: #333; padding: 30px; }
        .container { max-width: 900px; margin: auto; }
        .navbar { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .welcome-txt { font-size: 1.1rem; color: #4a5568; }
        .role-badge { display: inline-block; padding: 3px 8px; font-size: 12px; font-weight: bold; border-radius: 12px; margin-left: 5px; text-transform: uppercase; }
        .badge-admin { background: #e2fbf0; color: #22c55e; }
        .badge-editor { background: #e0f2fe; color: #0284c7; }
        .btn { padding: 10px 16px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px; transition: 0.2s; display: inline-block; }
        .btn-create { background-color: #007bff; color: white; margin-right: 10px; }
        .btn-logout { background-color: #e53e3e; color: white; }
        .search-container { background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px; display: flex; gap: 10px; }
        .search-input { flex: 1; padding: 10px 15px; border: 1px solid #cbd5e0; border-radius: 6px; }
        .btn-search { background-color: #2d3748; color: white; border: none; cursor: pointer; padding: 0 20px; border-radius: 6px; }
        .btn-clear { background-color: #edf2f7; color: #4a5568; line-height: 40px; padding: 0 15px; border-radius: 6px; text-decoration: none; }
        .post-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .post-title { font-size: 1.4rem; color: #1a202c; margin-bottom: 8px; }
        .post-meta { font-size: 0.85rem; color: #718096; margin-bottom: 15px; }
        .post-content { color: #4a5568; line-height: 1.6; margin-bottom: 20px; }
        .post-actions { display: flex; gap: 10px; }
        .btn-edit { background-color: #ecc94b; color: #744210; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; }
        .btn-delete { background-color: #fed7d7; color: #9b2c2c; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; }
        .pagination { display: flex; justify-content: center; align-items: center; gap: 8px; margin-top: 30px; }
        .page-link { padding: 8px 14px; background: white; border: 1px solid #cbd5e0; color: #4a5568; text-decoration: none; border-radius: 6px; }
        .page-link.active { background-color: #007bff; color: white; border-color: #007bff; }
        .page-disabled { padding: 8px 14px; background: #e2e8f0; color: #a0aec0; border-radius: 6px; }
    </style>
</head>
<body>
<div class="container">

    <div class="navbar">
        <h2 class="welcome-txt">
            User: <strong><?= htmlspecialchars($_SESSION['username']); ?></strong> 
            <span class="role-badge <?= $user_role === 'admin' ? 'badge-admin' : 'badge-editor' ?>"><?= $user_role ?></span>
        </h2>
        <div>
            <!-- Only Admins can create posts -->
            <?php if ($user_role === 'admin'): ?>
                <a href="create.php" class="btn btn-create">+ Create Post</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-logout">Logout</a>
        </div>
    </div>

    <form action="index.php" method="GET" class="search-container">
        <input type="text" name="search" class="search-input" placeholder="Search posts securely..." value="<?= htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-search">Search</button>
        <?php if (!empty($search)): ?>
            <a href="index.php" class="btn btn-clear">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (count($posts) > 0): ?>
        <?php foreach ($posts as $post): ?>
            <div class="post-card">
                <h4 class="post-title"><?= htmlspecialchars($post['title']); ?></h4>
                <div class="post-meta">Published: <?= $post['created_at']; ?></div>
                <p class="post-content"><?= nl2br(htmlspecialchars($post['content'])); ?></p>
                
                <!-- 3. ROLE-BASED ACCESS CONTROL: Only show actions to Admin users -->
                <?php if ($user_role === 'admin'): ?>
                    <div class="post-actions">
                        <a href="edit.php?id=<?= $post['id']; ?>" class="btn btn-edit">Edit</a>
                        <a href="delete.php?id=<?= $post['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete this post permanently?');">Delete</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <!-- Pagination Footer links -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($current_page > 1): ?>
                    <a href="index.php?page=<?= $current_page - 1 ?>&search=<?= urlencode($search) ?>" class="page-link">&laquo; Prev</a>
                <?php else: ?>
                    <span class="page-disabled">&laquo; Prev</span>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="index.php?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="page-link <?= ($i === $current_page) ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>

                <?php if ($current_page < $total_pages): ?>
                    <a href="index.php?page=<?= $current_page + 1 ?>&search=<?= urlencode($search) ?>" class="page-link">Next &raquo;</a>
                <?php else: ?>
                    <span class="page-disabled">Next &raquo;</span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div style="text-align:center; padding:40px; background:white; border-radius:10px; color:#718096;">No records found.</div>
    <?php endif; ?>

</div>
</body>
</html>