<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

// Get counts
$jobs_query = $conn->query("SELECT count(*) as total FROM jobs WHERE admin_id = $admin_id");
$jobs_count = $jobs_query->fetch_assoc()['total'];

$apps_query = $conn->query("SELECT count(*) as total FROM applications WHERE job_id IN (SELECT job_id FROM jobs WHERE admin_id = $admin_id)");
$apps_count = $apps_query->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Job Portal</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="../index.php" class="brand">JobPortal Admin</a>
        <div class="nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="post_job.php">Post Job</a>
            <a href="manage_jobs.php">Manage Jobs</a>
            <a href="applications.php">Applications</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></h2>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Jobs Posted</h3>
                <div class="stat-number"><?php echo $jobs_count; ?></div>
                <a href="manage_jobs.php" class="btn" style="margin-top: 10px;">View Jobs</a>
            </div>
            <div class="stat-card">
                <h3>Total Applications</h3>
                <div class="stat-number"><?php echo $apps_count; ?></div>
                <a href="applications.php" class="btn" style="margin-top: 10px;">View Applications</a>
            </div>
        </div>
    </div>
</body>
</html>
