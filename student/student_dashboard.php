<?php 
session_start();
include("../includes/db.php");

// Check if student is logged in
if (!isset($_SESSION['student_email'])) {
    header("Location: student_login.php");
    exit;
}

$email = $_SESSION['student_email'];

// ✅ FIXED (Oracle → PDO)
$sql_student = "SELECT first_name, last_name, userid, phone, branch, rollno 
                FROM student 
                WHERE email = ?";
$stmt_student = $conn->prepare($sql_student);
$stmt_student->execute([$email]);
$student = $stmt_student->fetch(PDO::FETCH_ASSOC);

// If no student record found, force logout
if (!$student) {
    session_destroy();
    header("Location: student_login.php");
    exit;
}

// ✅ FIXED (Oracle → PDO)
$sql_events = "SELECT 
                    e.event_name,
                    e.event_date,
                    e.venue,
                    e.start_time,
                    e.end_time,
                    e.capacity
               FROM event_registration r
               LEFT JOIN events e ON r.event_id = e.event_id
               WHERE r.email = ?
               ORDER BY e.event_date ASC";

$stmt_events = $conn->prepare($sql_events);
$stmt_events->execute([$email]);

$events = $stmt_events->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard | EMS</title>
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
.navbar { background:white; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
.table th, .table td { vertical-align: middle; }
</style>
</head>
<body>

<div class="sidebar">
    <h3 class="text-center py-3">EMS Student</h3>
    <a href="student_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="student_profile.php"><i class="bi bi-person-circle"></i> Profile</a>
    <a href="student_reset_password.php"><i class="bi bi-key"></i> Reset Password</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="main-content">
    <nav class="navbar mb-4 p-3 d-flex justify-content-between">
        <!-- ✅ FIXED lowercase -->
        <h4 class="mb-0">Welcome, <?php echo htmlspecialchars($student['first_name']); ?></h4>
        <div>
            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($student['userid']); ?>
            <a href="../logout.php" class="btn btn-sm btn-outline-danger ms-2">Logout</a>
        </div>
    </nav>

    <!-- Registered Events -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow p-3">
                <h5 class="mb-3">My Event Registrations</h5>
                <?php if(count($events) > 0): ?>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Event Name</th>
                            <th>Date</th>
                            <th>Venue</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Capacity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($events as $event): ?>
                        <tr>
                            <!-- ✅ FIXED lowercase -->
                            <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                            <td><?php echo date('d-M-Y', strtotime($event['event_date'])); ?></td>
                            <td><?php echo htmlspecialchars($event['venue']); ?></td>
                            <td><?php echo htmlspecialchars($event['start_time']); ?></td>
                            <td><?php echo htmlspecialchars($event['end_time']); ?></td>
                            <td><?php echo htmlspecialchars($event['capacity']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p>You have not registered for any events yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>