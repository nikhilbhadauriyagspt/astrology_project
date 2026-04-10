<?php
require_once '../config.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

$db = \App\Database::getInstance();
$blogs = $db->query("SELECT * FROM blogs ORDER BY created_at DESC")->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Manage Blogs</h4>
        <a href="add_blog.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i> Add New Blog</a>
    </div>

    <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($blogs): ?>
                        <?php foreach ($blogs as $blog): ?>
                            <tr>
                                <td><?php echo $blog['id']; ?></td>
                                <td>
                                    <?php if ($blog['image']): ?>
                                        <img src="../<?php echo $blog['image']; ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                    <?php else: ?>
                                        <div class="bg-light text-center" style="width: 50px; height: 50px; line-height: 50px; border-radius: 5px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($blog['title']); ?></strong>
                                    <br>
                                    <small class="text-muted">/<?php echo $blog['slug']; ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($blog['author']); ?></td>
                                <td>
                                    <span class="badge <?php echo $blog['status'] == 'published' ? 'bg-success' : 'bg-warning'; ?>">
                                        <?php echo ucfirst($blog['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M, Y', strtotime($blog['created_at'])); ?></td>
                                <td class="text-end">
                                    <a href="add_blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-sm btn-outline-info me-2"><i class="fas fa-edit"></i></a>
                                    <a href="delete_blog.php?id=<?php echo $blog['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this blog?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center p-5 text-muted">No blogs found. Click "Add New Blog" to get started.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
