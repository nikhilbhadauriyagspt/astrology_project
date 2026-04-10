<?php
require_once '../config.php';
require_once 'includes/auth_check.php';
include 'includes/header.php';

$db = \App\Database::getInstance();

// Stats
$totalLeads = $db->query("SELECT COUNT(*) FROM leads")->fetchColumn();
$totalQueries = $db->query("SELECT COUNT(*) FROM contact_queries")->fetchColumn();
$totalAppointments = $db->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$pendingAppointments = $db->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn();

// Recent Activity
$recentLeads = $db->query("SELECT * FROM leads ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<div class="container-fluid">
    <div class="row">
        <!-- Dashboard Stats -->
        <div class="col-md-3 mb-4">
            <div class="card card-stat p-4 text-center">
                <h2 class="text-primary"><?php echo $totalLeads; ?></h2>
                <p class="text-muted mb-0">Total Leads</p>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card card-stat p-4 text-center">
                <h2 class="text-info"><?php echo $totalQueries; ?></h2>
                <p class="text-muted mb-0">Contact Queries</p>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card card-stat p-4 text-center">
                <h2 class="text-success"><?php echo $totalAppointments; ?></h2>
                <p class="text-muted mb-0">Total Appointments</p>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card card-stat p-4 text-center">
                <h2 class="text-warning"><?php echo $pendingAppointments; ?></h2>
                <p class="text-muted mb-0">Pending Bookings</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card p-4 border-0 shadow-sm">
                <h5 class="mb-4">Recent Activity (Leads)</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Calculation</th>
                                <th>Location</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recentLeads): ?>
                                <?php foreach ($recentLeads as $lead): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($lead['full_name']); ?></td>
                                        <td><?php echo ucfirst($lead['gender'] ?? ''); ?></td>
                                        <td><span class="badge bg-info"><?php echo ucfirst($lead['calculation_type'] ?? ''); ?></span></td>
                                        <td><?php echo htmlspecialchars($lead['birth_place'] ?? ''); ?></td>
                                        <td><?php echo date('d M, h:i A', strtotime($lead['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center text-muted">No recent activity.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-end mt-2">
                    <a href="leads.php" class="btn btn-sm btn-outline-primary">View All Leads</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
