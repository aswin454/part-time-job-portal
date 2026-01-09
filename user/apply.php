<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
$user_id = $_SESSION['user_id'];

// Check if already applied
$check = $conn->prepare("SELECT application_id FROM applications WHERE job_id = ? AND user_id = ?");
$check->bind_param("ii", $job_id, $user_id);
$check->execute();
$check->store_result();
$already_applied = $check->num_rows > 0;
$check->close();

$job_query = $conn->query("SELECT * FROM jobs WHERE job_id = $job_id");
if ($job_query->num_rows == 0) {
    echo "Job not found.";
    exit();
}
$job = $job_query->fetch_assoc();

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && !$already_applied) {
    $name = trim($_POST['name']);
    $age = intval($_POST['age']);
    $gender = trim($_POST['gender']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']); // Not in DB schema but requested in form. We can discard or add to DB.
    // Based on schema 'applications' table: name, age, gender, phone, id_proof, status.
    // Address is strictly not in the schema provided in request "Create the following tables...".
    // "Job Application Form Fields: ... Address".
    // I will ignore Address column in DB as it's not in the requested schema list, but I will keep it in form.

    if (isset($_FILES['id_proof']) && $_FILES['id_proof']['error'] == 0) {
        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
        $filename = $_FILES['id_proof']['name'];
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed)) {
            $new_filename = uniqid('proof_') . '.' . $file_ext;
            $upload_dir = '../uploads/';
            
            if (move_uploaded_file($_FILES['id_proof']['tmp_name'], $upload_dir . $new_filename)) {
                $stmt = $conn->prepare("INSERT INTO applications (job_id, user_id, name, age, gender, phone, address, id_proof) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("iissssss", $job_id, $user_id, $name, $age, $gender, $phone, $address, $new_filename);
                
                if ($stmt->execute()) {
                    $success = "Application submitted successfully!";
                    $already_applied = true;
                } else {
                    $error = "Database error.";
                }
                $stmt->close();
            } else {
                $error = "Failed to upload file.";
            }
        } else {
            $error = "Invalid file type. Only PDF and Images allowed.";
        }
    } else {
        $error = "Please upload ID proof.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply Job - Job Portal</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="../index.php" class="brand">JobPortal</a>
        <div class="nav-links">
            <a href="dashboard.php">Back to Jobs</a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2><?php echo htmlspecialchars($job['job_title']); ?></h2>
            <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($job['job_description'])); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
            <p><strong>Salary:</strong> $<?php echo htmlspecialchars($job['salary']); ?></p>
        </div>

        <div class="form-container" style="margin-top: 20px;">
            <h3>Application Form</h3>
            
            <?php if($already_applied): ?>
                <div class="message success">You have already applied for this job. Check status in <a href="my_applications.php">My Applications</a>.</div>
            <?php else: ?>
                <?php if($error): ?>
                    <div class="message error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="post" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" required value="<?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Age</label>
                        <input type="number" name="age" required min="18">
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" required>
                            <option value="">Select</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" required>
                    </div>
                     <div class="form-group">
                        <label>Email ID</label>
                        <input type="email" value="<?php echo htmlspecialchars($conn->query("SELECT email FROM users WHERE user_id=$user_id")->fetch_object()->email); ?>" readonly style="background: #f9f9f9;">
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" rows="2" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>ID Proof (Aadhaar/College ID - PDF/Image)</label>
                        <input type="file" name="id_proof" required accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <button type="submit" class="btn btn-success" style="width: 100%;">Submit Application</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
