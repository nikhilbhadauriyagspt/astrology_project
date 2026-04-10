<?php
require_once '../config.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

$db = \App\Database::getInstance();
$id = $_GET['id'] ?? null;
$blog = null;
$error = '';
$success = '';

if ($id) {
    $stmt = $db->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $blog = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $slug = $_POST['slug'] ?: strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    $content = $_POST['content'];
    $author = $_POST['author'] ?: 'Admin';
    $status = $_POST['status'];
    $image = $blog['image'] ?? '';

    // Image Upload
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/images/blog_images/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $file_name = time() . "_" . $slug . "." . $file_ext;
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = "assets/images/blog_images/" . $file_name;
        } else {
            $error = "Error uploading image.";
        }
    }

    if (!$error) {
        try {
            if ($id) {
                $stmt = $db->prepare("UPDATE blogs SET title = ?, slug = ?, content = ?, image = ?, author = ?, status = ? WHERE id = ?");
                $stmt->execute([$title, $slug, $content, $image, $author, $status, $id]);
                $success = "Blog updated successfully!";
            } else {
                $stmt = $db->prepare("INSERT INTO blogs (title, slug, content, image, author, status) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $slug, $content, $image, $author, $status]);
                $success = "Blog created successfully!";
                header("Location: blogs.php");
                exit;
            }
        } catch (Exception $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><?php echo $id ? 'Edit Blog' : 'Add New Blog'; ?></h4>
        <a href="blogs.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i> Back to List</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm p-4">
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Blog Title</label>
                        <input type="text" name="title" class="form-control" id="blog_title" value="<?php echo htmlspecialchars($blog['title'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug (URL friendly)</label>
                        <input type="text" name="slug" class="form-control" id="blog_slug" value="<?php echo htmlspecialchars($blog['slug'] ?? ''); ?>" placeholder="e.g. how-to-know-your-future">
                        <small class="text-muted">Leave blank to auto-generate from title.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control" rows="15" required><?php echo htmlspecialchars($blog['content'] ?? ''); ?></textarea>
                        <small class="text-muted">Use HTML for formatting.</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        <input type="file" name="image" class="form-control mb-2">
                        <?php if ($blog && $blog['image']): ?>
                            <img src="../<?php echo $blog['image']; ?>" class="img-fluid rounded shadow-sm mt-2" alt="Preview">
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author Name</label>
                        <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($blog['author'] ?? 'Admin'); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="published" <?php echo ($blog['status'] ?? '') == 'published' ? 'selected' : ''; ?>>Published</option>
                            <option value="draft" <?php echo ($blog['status'] ?? '') == 'draft' ? 'selected' : ''; ?>>Draft</option>
                        </select>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary w-100 p-3 fs-5"><?php echo $id ? 'Update Blog' : 'Publish Blog'; ?></button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('blog_title').addEventListener('keyup', function() {
    if (!document.getElementById('blog_slug').value || <?php echo $id ? 'false' : 'true'; ?>) {
        let slug = this.value.toLowerCase()
            .replace(/[^a-z0-9-]+/g, '-')
            .replace(/^-+|-+$/g, '');
        document.getElementById('blog_slug').value = slug;
    }
});
</script>

<?php include 'includes/footer.php'; ?>
