<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['job_title']);
    $description = trim($_POST['job_description']);
    $employees = intval($_POST['employees_required']);
    $salary = floatval($_POST['salary']);
    $location = trim($_POST['location']);
    $admin_id = $_SESSION['admin_id'];

    if (empty($title) || empty($description) || empty($location)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO jobs (admin_id, job_title, job_description, employees_required, salary, location) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issids", $admin_id, $title, $description, $employees, $salary, $location);

        if ($stmt->execute()) {
            $success = "Job posted successfully!";
        } else {
            $error = "Error posting job.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job - Job Portal</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js"></script>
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
        <div class="form-container" style="max-width: 800px;">
            <h2 style="margin-bottom: 20px;">Post New Job</h2>
            
            <?php if($success): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="post" action="" onsubmit="return validateJobPost()">
                <div class="form-group">
                    <label>Job Title</label>
                    <input type="text" name="job_title" required>
                </div>
                <div class="form-group">
                    <label>Job Description</label>
                    <textarea name="job_description" rows="5" required></textarea>
                </div>
                <div class="form-group">
                    <label>Employees Required</label>
                    <input type="number" name="employees_required" id="employees_required" min="1" required>
                </div>
                <div class="form-group">
                    <label>Salary (Per Month/Job)</label>
                    <input type="number" name="salary" id="salary" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" required>
                </div>
                <button type="submit" class="btn btn-success">Post Job</button>
            </form>
        </div>
    </div>
</body>
</html>
