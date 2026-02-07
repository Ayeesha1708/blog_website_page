<?php
// admin/posts.php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/upload.php';

requireLogin();

$action = $_GET['action'] ?? 'list';
$error = '';
$success = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_post'])) {
        $title = $_POST['title'];
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        $content = $_POST['content'];
        $excerpt = $_POST['excerpt'];
        $category_id = $_POST['category_id'];
        $status = $_POST['status'];
        $author_id = $_SESSION['user_id'];
        $image = $_POST['current_image'] ?? '';

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $uploadResult = uploadFile($_FILES['image']);
            if ($uploadResult['success']) {
                $image = $uploadResult['filename'];
            } else {
                $error = $uploadResult['message'];
            }
        }

        if (!$error) {
            if (isset($_POST['post_id']) && !empty($_POST['post_id'])) {
                // Update
                $stmt = $pdo->prepare("UPDATE posts SET title=?, slug=?, content=?, excerpt=?, category_id=?, status=?, image=? WHERE id=?");
                $stmt->execute([$title, $slug, $content, $excerpt, $category_id, $status, $image, $_POST['post_id']]);
                $success = "Post updated successfully.";
            } else {
                // Insert
                $stmt = $pdo->prepare("INSERT INTO posts (title, slug, content, excerpt, category_id, author_id, status, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $slug, $content, $excerpt, $category_id, $author_id, $status, $image]);
                $success = "Post published successfully.";
            }
            $action = 'list';
        }
    }
    
    if (isset($_POST['delete_post'])) {
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$_POST['post_id']]);
        $success = "Post deleted.";
    }
}

// Fetch Data for List
$posts = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT posts.*, categories.name as category_name FROM posts LEFT JOIN categories ON posts.category_id = categories.id ORDER BY created_at DESC");
    $posts = $stmt->fetchAll();
}

// Fetch Data for Edit
$post = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $post = $stmt->fetch();
}

// Fetch Categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Posts - Dinesh Official</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js" referrerpolicy="no-referrer"></script>
    <script>
        tinymce.init({
            selector: 'textarea#content',
            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table help wordcount',
            toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            height: 500,
            menubar: false,
            content_style: 'body { font-family:Inter,sans-serif; font-size:16px; color: #333; background-color: #fff; padding: 10px; } p { margin: 0 0 10px; }'
        });
    </script>
</head>
<body class="admin-body">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">DINESH</div>
        <nav>
            <a href="dashboard.php" class="nav-item"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
            <a href="posts.php" class="nav-item active"><i class="fa-solid fa-pen-nib"></i> Posts</a>
            <a href="media.php" class="nav-item"><i class="fa-solid fa-images"></i> Media</a>
            <a href="../index.php" target="_blank" class="nav-item"><i class="fa-solid fa-external-link-alt"></i> View Site</a>
            <a href="logout.php" class="nav-item" style="margin-top: auto; color: #ffab00;"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="admin-header">
            <h2><?php echo ucfirst($action); ?> Posts</h2>
            <?php if ($action === 'list'): ?>
                <a href="posts.php?action=create" class="btn btn-primary">Create New</a>
            <?php else: ?>
                <a href="posts.php" class="btn btn-outline">Cancel</a>
            <?php endif; ?>
        </div>

        <?php if ($success): ?>
            <div style="background: #e1f7e7; color: #2ecc71; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div style="background: #ffebeb; color: #d63031; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($action === 'list'): ?>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['title']); ?></td>
                            <td><?php echo htmlspecialchars($p['category_name'] ?? 'Uncategorized'); ?></td>
                            <td>
                                <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; background: <?php echo $p['status'] === 'published' ? '#e1f7e7; color: #27ae60;' : '#fff3cd; color: #856404;'; ?>">
                                    <?php echo ucfirst($p['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($p['created_at'])); ?></td>
                            <td>
                                <a href="posts.php?action=edit&id=<?php echo $p['id']; ?>" style="color: var(--color-navy); margin-right: 15px;"><i class="fa-solid fa-edit"></i></a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                    <input type="hidden" name="post_id" value="<?php echo $p['id']; ?>">
                                    <button type="submit" name="delete_post" style="background:none; border:none; color: #e74c3c; cursor: pointer;"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="table-container">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="post_id" value="<?php echo $post['id'] ?? ''; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $post['image'] ?? ''; ?>">
                    
                    <div class="form-group">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($post['title'] ?? ''); ?>" required>
                    </div>
                    
                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo (isset($post) && $post['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="published" <?php echo (isset($post) && $post['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                                <option value="draft" <?php echo (isset($post) && $post['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Featured Image</label>
                        <input type="file" name="image" class="form-control">
                        <?php if (isset($post['image']) && $post['image']): ?>
                            <p style="margin-top: 5px; font-size: 0.8rem; color: #666;">Current: <?php echo $post['image']; ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Excerpt (Brief Summary)</label>
                        <textarea name="excerpt" class="form-control" rows="3"><?php echo htmlspecialchars($post['excerpt'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Content</label>
                        <textarea id="content" name="content"><?php echo htmlspecialchars($post['content'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" name="save_post" class="btn btn-primary">Save Content</button>
                </form>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>
