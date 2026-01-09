<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
$message = '';

// Handle status update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $app_id = intval($_GET['id']);
    $status = ($action == 'approve') ? 'Approved' : 'Rejected';
    
    // Ensure this application belongs to a job posted by this admin
    $check = $conn->prepare("SELECT application_id FROM applications a JOIN jobs j ON a.job_id = j.job_id WHERE a.application_id = ? AND j.admin_id = ?");
    $check->bind_param("ii", $app_id, $admin_id);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE applications SET status = ? WHERE application_id = ?");
        $stmt->bind_param("si", $status, $app_id);
        $stmt->execute();
        $message = "Application status updated.";
    }
}

$query = "SELECT a.*, j.job_title, u.email as user_email 
          FROM applications a 
          JOIN jobs j ON a.job_id = j.job_id 
          JOIN users u ON a.user_id = u.user_id 
          WHERE j.admin_id = $admin_id 
          ORDER BY a.application_id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications - Job Portal</title>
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
        <h2>Job Applications</h2>
        
        <?php if($message): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Applicant</th>
                        <th>Details</th>
                        <th>ID Proof</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['job_title']); ?></td>
                                <td>
                                    <strong>Name:</strong> <?php echo htmlspecialchars($row['name']); ?><br>
                                    <strong>Email:</strong> <?php echo htmlspecialchars($row['user_email']); ?><br>
                                    <strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?><br>
                                    <strong>Address:</strong> <?php echo htmlspecialchars($row['address']); ?>
                                </td>
                                <td>
                                    Age: <?php echo htmlspecialchars($row['age']); ?><br>
                                    Gender: <?php echo htmlspecialchars($row['gender']); ?>
                                </td>
                                <td>
                                    <a href="../uploads/<?php echo htmlspecialchars($row['id_proof']); ?>" target="_blank" class="btn" style="padding: 5px 10px; font-size: 0.8rem;">View ID</a>
                                </td>
                                <td>
                                    <span style="font-weight: bold; color: <?php echo ($row['status'] == 'Approved') ? 'green' : (($row['status'] == 'Rejected') ? 'red' : 'orange'); ?>">
                                        <?php echo htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($row['status'] == 'Pending'): ?>
                                        <a href="applications.php?action=approve&id=<?php echo $row['application_id']; ?>" class="btn btn-success" style="padding: 5px 10px;">Approve</a>
                                        <a href="applications.php?action=reject&id=<?php echo $row['application_id']; ?>" class="btn btn-danger" style="padding: 5px 10px;">Reject</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No applications received yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
