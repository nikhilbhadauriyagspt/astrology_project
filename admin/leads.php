<?php
require_once '../config.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

$db = \App\Database::getInstance();
$leads = $db->query("SELECT * FROM leads ORDER BY created_at DESC")->fetchAll();

$msg = $_GET['msg'] ?? '';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">User Leads (Calculators)</h4>
        <button class="btn btn-sm btn-success" onclick="window.print()"><i class="fas fa-print"></i> Export List</button>
    </div>

    <?php if ($msg === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Lead deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif ($msg === 'error'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Something went wrong while deleting the lead.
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
                        <th>Birth Details</th>
                        <th>Place</th>
                        <th>Calculation</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($leads): ?>
                        <?php foreach ($leads as $lead): ?>
                            <tr>
                                <td>#<?php echo $lead['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($lead['full_name'] ?? ''); ?></strong><br>
                                    <small class="text-muted"><?php echo ucfirst($lead['gender'] ?? ''); ?></small>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($lead['phone'] ?? ''); ?><br>
                                    <small><?php echo htmlspecialchars($lead['email'] ?? ''); ?></small>
                                </td>
                                <td>
                                    <?php echo date('d M, Y', strtotime($lead['dob'])); ?><br>
                                    <small><?php echo date('h:i A', strtotime($lead['tob'])); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($lead['birth_place'] ?? ''); ?></td>
                                <td><span class="badge bg-info text-dark"><?php echo ucfirst($lead['calculation_type'] ?? ''); ?></span></td>
                                <td><?php echo date('d M, Y', strtotime($lead['created_at'])); ?></td>
                                <td>
                                    <a href="view_lead.php?id=<?php echo $lead['id']; ?>" class="btn btn-sm btn-outline-primary" title="View Full Details"><i class="fas fa-eye"></i></a>
                                    <a href="delete_lead.php?id=<?php echo $lead['id']; ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this lead?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center py-4 text-muted">No leads found yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
