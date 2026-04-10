<?php
require_once '../config.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

$db = \App\Database::getInstance();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $db->prepare("DELETE FROM newsletters WHERE id = ?");
    $stmt->execute([$id]);
    echo "<script>alert('Subscriber deleted!'); window.location.href='newsletters.php';</script>";
}

// Fetch Subscribers
$subscribers = $db->query("SELECT * FROM newsletters ORDER BY created_at DESC")->fetchAll();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card p-4 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">Newsletter Subscribers (<?php echo count($subscribers); ?>)</h5>
                    <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="fas fa-print"></i> Export / Print</button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#ID</th>
                                <th>Email Address</th>
                                <th>Status</th>
                                <th>Date Subscribed</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($subscribers): ?>
                                <?php foreach ($subscribers as $sub): ?>
                                    <tr>
                                        <td><?php echo $sub['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($sub['email']); ?></strong></td>
                                        <td>
                                            <?php if ($sub['status'] == 'active'): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Unsubscribed</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d M Y, h:i A', strtotime($sub['created_at'])); ?></td>
                                        <td>
                                            <a href="?delete=<?php echo $sub['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to remove this subscriber?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center text-muted p-4">No subscribers found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
