<?php
// admin/dashboard.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireLogin();

// Get stats
$postCount = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$publishedCount = $pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
$totalViews = $pdo->query("SELECT SUM(views) FROM posts")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Dinesh Official</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="admin-body">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            DINESH
        </div>
        <nav>
            <a href="dashboard.php" class="nav-item active"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
            <a href="posts.php" class="nav-item"><i class="fa-solid fa-pen-nib"></i> Posts</a>
            <a href="media.php" class="nav-item"><i class="fa-solid fa-images"></i> Media</a>
            <a href="../index.php" target="_blank" class="nav-item"><i class="fa-solid fa-external-link-alt"></i> View
                Site</a>
            <a href="logout.php" class="nav-item" style="margin-top: auto; color: #ffab00;"><i
                    class="fa-solid fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="admin-header">
            <h2>Overview</h2>
            <div>
                Welcome, <strong><?php echo $_SESSION['username']; ?></strong>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Posts</h3>
                <div class="value"><?php echo $postCount; ?></div>
            </div>
            <div class="stat-card" style="border-left-color: var(--color-gold);">
                <h3>Published</h3>
                <div class="value"><?php echo $publishedCount; ?></div>
            </div>
            <div class="stat-card" style="border-left-color: #2ecc71;">
                <h3>Total Views</h3>
                <div class="value"><?php echo $totalViews ?? 0; ?></div>
            </div>
        </div>

        <div class="table-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3>Quick Actions</h3>
                <a href="posts.php?action=create" class="btn btn-primary">Create New Post</a>
            </div>
            <p style="color: #666;">Select an action from the sidebar to manage content.</p>
        </div>
    </main>

</body>

</html>