<?php
require_once '../config.php';
require_once 'includes/auth_check.php';

$db = \App\Database::getInstance();
$appointments = $db->query("SELECT * FROM appointments ORDER BY created_at DESC")->fetchAll();

$msg = $_GET['msg'] ?? '';
$page_title = "Manage Appointments";
include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Appointments</h1>
    </div>

    <?php if ($msg === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Appointment deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif ($msg === 'error'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Something went wrong while deleting the appointment.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Appointment Requests</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($appointments): ?>
                            <?php foreach($appointments as $app): ?>
                            <tr>
                                <td>#<?php echo $app['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($app['name'] ?? ''); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($app['email'] ?? ''); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($app['phone'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($app['service'] ?? ''); ?></td>
                                <td><?php echo date('d M, Y', strtotime($app['appointment_date'])); ?></td>
                                <td><small><?php echo nl2br(htmlspecialchars($app['message'] ?? '')); ?></small></td>
                                <td>
                                    <?php 
                                        $badgeClass = 'bg-warning text-dark';
                                        if($app['status'] == 'confirmed') $badgeClass = 'bg-success';
                                        if($app['status'] == 'completed') $badgeClass = 'bg-primary';
                                        if($app['status'] == 'cancelled') $badgeClass = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($app['status']); ?></span>
                                </td>
                                <td>
                                    <a href="tel:<?php echo $app['phone']; ?>" class="btn btn-sm btn-outline-primary" title="Call"><i class="fas fa-phone"></i></a>
                                    <a href="delete_appointment.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this appointment?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">No appointments found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>