<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (!isset($_GET['slug'])) {
    header("Location: index.php");
    exit;
}

$slug = $_GET['slug'];
$stmt = $pdo->prepare("SELECT posts.*, categories.name as category_name, users.username FROM posts 
                       LEFT JOIN categories ON posts.category_id = categories.id 
                       LEFT JOIN users ON posts.author_id = users.id 
                       WHERE posts.slug = ? AND status = 'published'");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    die("<div style='text-align:center; padding:50px;'><h1>404 - Article Not Found</h1><a href='index.php'>Return Home</a></div>");
}

$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post['id']]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - Dinesh Official</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .post-header {
            background-color: var(--color-navy);
            color: white;
            padding: 80px 0 60px;
            text-align: center;
        }

        .post-meta {
            color: var(--color-gold);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            display: block;
        }

        .post-container {
            max-width: 800px;
            /* Optimal reading width */
            margin: 0 auto;
            background: white;
            padding: 60px;
            margin-top: -50px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-card);
            position: relative;
        }

        .post-content {
            font-size: 1.15rem;
            color: var(--color-text-body);
            line-height: 1.8;
        }

        .post-content p {
            margin-bottom: 1.5rem;
        }

        .post-content h2 {
            margin-top: 2.5rem;
            color: var(--color-navy);
        }

        .post-image {
            width: 100%;
            height: auto;
            border-radius: 4px;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="nav-logo">DINESH <span style="color: var(--color-gold);">EXPORTER</span></a>
            <div class="nav-links">
                <a href="index.php">&larr; Back to Insights</a>
            </div>
        </div>
    </nav>

    <header class="post-header">
        <div class="container">
            <span class="post-meta"><?php echo htmlspecialchars($post['category_name']); ?></span>
            <h1 style="color: white; margin-bottom: 20px;"><?php echo htmlspecialchars($post['title']); ?></h1>
            <div style="opacity: 0.8; font-family: var(--font-body);">
                By <?php echo htmlspecialchars($post['username']); ?> &bull;
                <?php echo date('F d, Y', strtotime($post['created_at'])); ?>
            </div>
        </div>
    </header>

    <main class="container" style="padding-bottom: 80px;">
        <article class="post-container fade-in">
            <?php if (!empty($post['image'])): ?>
                <img src="uploads/<?php echo $post['image']; ?>" alt="Featured Image" class="post-image">
            <?php endif; ?>

            <div class="post-content">
                <p class="lead"
                    style="font-size: 1.25rem; font-weight: 500; font-family: var(--font-heading); margin-bottom: 40px; border-left: 3px solid var(--color-gold); padding-left: 20px; line-height: 1.6;">
                    <?php echo htmlspecialchars($post['excerpt']); ?>
                </p>

                <?php echo $post['content']; ?>
            </div>

            <div style="margin-top: 50px; padding-top: 30px; border-top: 1px solid #eee;">
                <h4>Share this Article</h4>
                <div style="display: flex; gap: 15px; margin-top: 15px;">
                    <a href="#" class="btn btn-outline" style="padding: 8px 15px;"><i class="fa-brands fa-linkedin"></i>
                        LinkedIn</a>
                    <a href="#" class="btn btn-outline" style="padding: 8px 15px;"><i class="fa-brands fa-twitter"></i>
                        Twitter</a>
                    <a href="#" class="btn btn-outline" style="padding: 8px 15px;"><i class="fa-brands fa-facebook"></i>
                        Facebook</a>
                </div>
            </div>
        </article>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Dinesh Official Exporter.</p>
        </div>
    </footer>

</body>

</html>