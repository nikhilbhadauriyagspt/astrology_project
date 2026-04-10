<?php require_once 'auth_check.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Acharya Rajeev Kaushik</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background: #111; color: #fff; padding: 20px; }
        .sidebar a { color: #fff; text-decoration: none; display: block; padding: 10px; margin-bottom: 10px; border-radius: 5px; }
        .sidebar a:hover, .sidebar a.active { background: #f37335; }
        .main-content { margin-left: 260px; padding: 30px; }
        .card-stat { border: none; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar-top { background: #fff; padding: 15px 30px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center mb-4">Astro Admin</h4>
    <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
    <a href="leads.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'leads.php' ? 'active' : ''; ?>"><i class="fas fa-users me-2"></i> Leads</a>
    <a href="queries.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'queries.php' ? 'active' : ''; ?>"><i class="fas fa-envelope me-2"></i> Queries</a>
    <a href="appointments.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'active' : ''; ?>"><i class="fas fa-calendar-alt me-2"></i> Appointments</a>
    <a href="blogs.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'blogs.php' ? 'active' : ''; ?>"><i class="fas fa-newspaper me-2"></i> Manage Blogs</a>
    <a href="newsletters.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'newsletters.php' ? 'active' : ''; ?>"><i class="fas fa-paper-plane me-2"></i> Newsletters</a>
    <hr>
    <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
</div>

<div class="main-content">
    <div class="navbar-top d-flex justify-content-between">
        <h5 class="mb-0">Welcome, <?php echo $_SESSION['admin_user']; ?></h5>
        <span><?php echo date('D, d M Y'); ?></span>
    </div>
