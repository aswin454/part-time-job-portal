<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$where_clause = "1";

if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $where_clause .= " AND (job_title LIKE '%$search%' OR location LIKE '%$search%')";
}

$result = $conn->query("SELECT * FROM jobs WHERE $where_clause ORDER BY posted_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Job Portal</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .search-box {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="../index.php" class="brand">JobPortal</a>
        <div class="nav-links">
            <a href="dashboard.php">Jobs</a>
            <a href="my_applications.php">My Applications</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h2>Available Jobs</h2>
        </div>

        <form method="get" action="" class="search-box">
            <input type="text" name="search" placeholder="Search by Job Title or Location" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="padding: 10px; width: 300px;">
            <button type="submit" class="btn">Search</button>
        </form>

        <div class="jobs-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <h3><?php echo htmlspecialchars($row['job_title']); ?></h3>
                        <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
                        <p><strong>Salary:</strong> $<?php echo htmlspecialchars($row['salary']); ?></p>
                        <p><strong>Vacancies:</strong> <?php echo htmlspecialchars($row['employees_required']); ?></p>
                        <p style="margin: 10px 0;"><?php echo nl2br(htmlspecialchars(substr($row['job_description'], 0, 150))); ?>...</p>
                        <a href="apply.php?job_id=<?php echo $row['job_id']; ?>" class="btn">View Details & Apply</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No jobs found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
