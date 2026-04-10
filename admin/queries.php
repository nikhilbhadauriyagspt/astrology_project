<?php
require_once '../config.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

$db = \App\Database::getInstance();
$queries = $db->query("SELECT * FROM contact_queries ORDER BY created_at DESC")->fetchAll();

$msg = $_GET['msg'] ?? '';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Contact Queries</h4>
    </div>

    <?php if ($msg === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Query deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($queries): ?>
                        <?php foreach ($queries as $query): ?>
                            <tr>
                                <td>#<?php echo $query['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($query['name'] ?? ''); ?></strong></td>
                                <td>
                                    <?php echo htmlspecialchars($query['phone'] ?? ''); ?><br>
                                    <small><?php echo htmlspecialchars($query['email'] ?? ''); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($query['subject'] ?? 'No Subject'); ?></td>
                                <td><?php echo date('d M, Y', strtotime($query['created_at'])); ?></td>
                                <td>
                                    <a href="view_query.php?id=<?php echo $query['id']; ?>" class="btn btn-sm btn-outline-primary" title="View Message"><i class="fas fa-eye"></i></a>
                                    <a href="delete_query.php?id=<?php echo $query['id']; ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this query?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted">No queries found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
