<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Fetch published posts
$stmt = $pdo->query("SELECT posts.*, categories.name as category_name FROM posts 
                     LEFT JOIN categories ON posts.category_id = categories.id 
                     WHERE status = 'published' ORDER BY created_at DESC");
$posts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Global Trade Insights</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="nav-logo">DINESH <span style="color: var(--color-gold);">EXPORTER</span></a>
            <div class="nav-links">
                <a href="index.php" class="active">Insights</a>
                <a href="#">Company</a>
                <a href="#">Services</a>
                <a href="#">Contact</a>
                <?php if (isLoggedIn()): ?>
                    <a href="admin/dashboard.php">Admin Panel</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
        <div class="container fade-in">
            <h1>Excellence in Global Trade</h1>
            <p>Providing premium export solutions with reliability and integrity. Discover the latest trends in
                logistics and international markets.</p>
        </div>
    </header>

    <!-- Main Content -->
    <section class="section-padding">
        <div class="container">
            <div class="grid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px;">
                <?php if (count($posts) > 0): ?>
                    <?php foreach ($posts as $index => $post): ?>
                        <article class="card fade-in delay-<?php echo ($index + 1) * 100; ?>">
                            <div class="card-img-container">
                                <img src="<?php echo (!empty($post['image']) && file_exists('uploads/' . $post['image'])) ? 'uploads/' . $post['image'] : 'https://placehold.co/800x600/0A2463/FFFFFF.png?text=Dinesh+Exporter'; ?>"
                                    alt="<?php echo htmlspecialchars($post['title']); ?>" class="card-img">
                            </div>
                            <div class="card-body">
                                <span class="card-meta">
                                    <?php echo htmlspecialchars($post['category_name'] ?? 'General'); ?>
                                </span>
                                <h3 class="card-title">
                                    <a
                                        href="post.php?slug=<?php echo $post['slug']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
                                </h3>
                                <p class="card-excerpt">
                                    <?php echo substr(htmlspecialchars($post['excerpt']), 0, 120) . '...'; ?>
                                </p>
                                <a href="post.php?slug=<?php echo $post['slug']; ?>" class="btn btn-outline"
                                    style="margin-top: 10px; padding: 10px 20px; font-size: 0.8rem;">Read Analysis</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                        <h3>No insights published yet.</h3>
                        <p>Check back soon for market updates.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <h4 style="color: var(--color-gold); margin-bottom: 20px;">DINESH OFFICIAL EXPORTER</h4>
            <div class="footer-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Contact Support</a>
            </div>
            <p style="margin-top: 30px; font-size: 0.9rem; opacity: 0.6;">&copy; <?php echo date('Y'); ?> All Rights
                Reserved.</p>
        </div>
    </footer>

</body>

</html>