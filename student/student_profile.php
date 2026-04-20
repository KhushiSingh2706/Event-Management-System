<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['student_email'])) {
    header("Location: student_login.php");
    exit;
}

$email = $_SESSION['student_email'];

$sql_student = "SELECT first_name, last_name, email, phone, branch, rollno, userid 
                FROM student 
                WHERE userid = :e";
$stmt_student = $conn->prepare($sql_student);
$stmt_student->bindParam(":e", $email);
$stmt_student->execute();
$student = $stmt_student->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student profile not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Profile | Joynify</title>
<link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="../assets/css/main.css" rel="stylesheet">
<style>
body { background:#f8f9fa; }
.sidebar { min-height:100vh; background:#343a40; color:white; position:fixed; width:240px; }
.sidebar a { color:white; display:block; padding:12px 20px; text-decoration:none; font-weight:500; }
.sidebar a:hover { background:#495057; }
.main-content { margin-left:240px; padding:30px; }
.card { border-radius:10px; }
.profile-header { background:#0d6efd; color:white; border-radius:10px 10px 0 0; padding:20px; text-align:center; }
.profile-header h3 { margin-bottom:5px; }
.profile-header p { margin-bottom:0; font-size:14px; }
.btn-reset { background:#ffc107; border:none; color:#343a40; font-weight:600; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3 class="text-center py-3">Joynify- Student</h3>
    <a href="student_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="student_profile.php"><i class="bi bi-person-circle"></i> Profile</a>
    <a href="student_reset_password.php"><i class="bi bi-key"></i> Reset Password</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="card shadow mx-auto" style="max-width:700px;">
        <div class="profile-header">
            <h3><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h3>
            <p><?php echo htmlspecialchars($student['email']); ?></p>
        </div>
        <div class="card-body">
            <h5 class="mb-3">Profile Details</h5>
            <table class="table table-borderless">
                <tr>
                    <th>First Name:</th>
                    <td><?php echo htmlspecialchars($student['first_name']); ?></td>
                </tr>
                <tr>
                    <th>Last Name:</th>
                    <td><?php echo htmlspecialchars($student['last_name']); ?></td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                </tr>
                <tr>
                    <th>Phone:</th>
                    <td><?php echo htmlspecialchars($student['phone']); ?></td>
                </tr>
                <tr>
                    <th>Branch:</th>
                    <td><?php echo htmlspecialchars($student['branch']); ?></td>
                </tr>
                <tr>
                    <th>Roll No.:</th>
                    <td><?php echo htmlspecialchars($student['rollno']); ?></td>
                </tr>
                <tr>
                    <th>User ID:</th>
                    <td><?php echo htmlspecialchars($student['userid']); ?></td>
                </tr>
            </table>
            <div class="text-center mt-4">
                <a href="student_reset_password.php" class="btn btn-reset btn-lg">
                    <i class="bi bi-key me-2"></i> Reset Password
                </a>
            </div>
        </div>
    </div>
</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
