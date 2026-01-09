<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

// Handle delete
if (isset($_GET['delete'])) {
    $job_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM jobs WHERE job_id = ? AND admin_id = ?");
    $stmt->bind_param("ii", $job_id, $admin_id);
    $stmt->execute();
    header("Location: manage_jobs.php");
    exit();
}

$result = $conn->query("SELECT * FROM jobs WHERE admin_id = $admin_id ORDER BY posted_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Jobs - Job Portal</title>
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
        <h2>Manage Jobs</h2>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Location</th>
                        <th>Employees Needed</th>
                        <th>Salary</th>
                        <th>Posted Date</th>
                        <th>Applicants</th> <!-- Showing applicant count might be useful -->
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <?php
                                // Get applicant count for this job
                                $job_id = $row['job_id'];
                                $app_count = $conn->query("SELECT count(*) as count FROM applications WHERE job_id = $job_id")->fetch_assoc()['count'];
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['job_title']); ?></td>
                                <td><?php echo htmlspecialchars($row['location']); ?></td>
                                <td><?php echo htmlspecialchars($row['employees_required']); ?></td>
                                <td>$<?php echo htmlspecialchars($row['salary']); ?></td>
                                <td><?php echo date('Y-m-d', strtotime($row['posted_date'])); ?></td>
                                <td><?php echo $app_count; ?></td>
                                <td>
                                    <a href="manage_jobs.php?delete=<?php echo $row['job_id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7">No jobs posted yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
