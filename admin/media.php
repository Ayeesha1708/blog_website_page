<?php
// admin/media.php
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/upload.php';

requireLogin();

$error = '';
$success = '';

// Handle Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $uploadResult = uploadFile($_FILES['file']);
    if ($uploadResult['success']) {
        $success = "File uploaded successfully: " . $uploadResult['filename'];
    } else {
        $error = $uploadResult['message'];
    }
}

// List Files
$uploadDir = '../uploads/';
$files = array_diff(scandir($uploadDir), array('.', '..'));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Media Gallery - Dinesh Official</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="admin-body">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">DINESH</div>
        <nav>
            <a href="dashboard.php" class="nav-item"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
            <a href="posts.php" class="nav-item"><i class="fa-solid fa-pen-nib"></i> Posts</a>
            <a href="media.php" class="nav-item active"><i class="fa-solid fa-images"></i> Media</a>
            <a href="../index.php" target="_blank" class="nav-item"><i class="fa-solid fa-external-link-alt"></i> View
                Site</a>
            <a href="logout.php" class="nav-item" style="margin-top: auto; color: #ffab00;"><i
                    class="fa-solid fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="admin-header">
            <h2>Media Gallery</h2>
        </div>

        <?php if ($success): ?>
            <div
                style="background: #e1f7e7; color: #2ecc71; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div
                style="background: #ffebeb; color: #d63031; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Upload Area -->
        <div class="table-container"
            style="text-align: center; border: 2px dashed #ddd; background: #fafafa; margin-bottom: 30px;">
            <form method="POST" enctype="multipart/form-data">
                <i class="fa-solid fa-cloud-upload-alt" style="font-size: 3rem; color: #ccc; margin-bottom: 15px;"></i>
                <p style="color: #666;">Drag files here or click to upload</p>
                <div style="margin: 20px 0;">
                    <input type="file" name="file" id="fileinput" style="display: none;" onchange="this.form.submit()">
                    <label for="fileinput" class="btn btn-outline" style="cursor: pointer;">Select File</label>
                </div>
            </form>
        </div>

        <!-- Gallery Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px;">
            <?php foreach ($files as $file): ?>
                <div
                    style="background: white; padding: 10px; border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); text-align: center;">
                    <?php
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])):
                        ?>
                        <img src="../uploads/<?php echo $file; ?>"
                            style="width: 100%; height: 100px; object-fit: cover; border-radius: 4px; margin-bottom: 10px;">
                    <?php else: ?>
                        <div
                            style="height: 100px; display: flex; align-items: center; justify-content: center; background: #f9f9f9; border-radius: 4px; margin-bottom: 10px;">
                            <i class="fa-solid fa-file" style="font-size: 2rem; color: #ccc;"></i>
                        </div>
                    <?php endif; ?>
                    <p style="font-size: 0.8rem; word-break: break-all; color: #666;"><?php echo $file; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>

</html>