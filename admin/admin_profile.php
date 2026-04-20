<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";
$redirect = false;
$username = $_SESSION['admin'];

// Fetch admin details
$sql_admin = "SELECT * FROM admin WHERE username = :username";
$stmt_admin = $conn->prepare($sql_admin);
$stmt_admin->execute([':username' => $username]);
$admin = $stmt_admin->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $old_password     = trim($_POST['old_password']);
    $new_password     = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Get current password
    $sql_check = "SELECT password FROM admin WHERE username = :username";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->execute([':username' => $username]);
    $row_pass = $stmt_check->fetch(PDO::FETCH_ASSOC);

    if ($row_pass) {
        if ($row_pass['password'] !== $old_password) {
            $message = "<span class='text-danger'>Old password is incorrect!</span>";
        } elseif ($new_password !== $confirm_password) {
            $message = "<span class='text-danger'>New password and confirm password do not match!</span>";
        } else {
            $sql_update = "UPDATE admin SET password = :new_pass WHERE username = :username";
            $stmt_update = $conn->prepare($sql_update);
            $result = $stmt_update->execute([
                ':new_pass' => $new_password,
                ':username' => $username
            ]);

            if ($result) {
                $message = "<span class='text-success'>Password updated successfully! Redirecting in <span id='countdown'>3</span> seconds...</span>";
                $redirect = true;
            } else {
                $message = "<span class='text-danger'>Error updating password!</span>";
            }
        }
    } else {
        $message = "<span class='text-danger'>Admin not found!</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Profile | Joynify-</title>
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
.btn-update { background:#198754; border:none; color:white; font-weight:600; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3 class="text-center py-3">Joynify- Admin</h3>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="view_registrations.php"><i class="bi bi-people"></i> Student Registrations</a>
    <a href="view_event.php"><i class="bi bi-calendar-event"></i> View Events</a>
    <a href="admin_profile.php"><i class="bi bi-person-circle"></i> Profile</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="card shadow mx-auto" style="max-width:700px;">
        <div class="profile-header">
            <h3><?php echo htmlspecialchars($admin['name']); ?></h3>
            <p>Username: <?php echo htmlspecialchars($admin['username']); ?></p>
        </div>
        <div class="card-body">
            <h5 class="mb-3">Profile Details</h5>
            <table class="table table-borderless">
                <tr>
                    <th>Full Name:</th>
                    <td><?php echo htmlspecialchars($admin['name']); ?></td>
                </tr>
                <tr>
                    <th>Username:</th>
                    <td><?php echo htmlspecialchars($admin['username']); ?></td>
                </tr>
            </table>

            <h5 class="mt-4">Change Password</h5>
            <?php if($message): ?>
                <div class="alert alert-info" id="messageBox"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="post" id="passwordForm">
                <div class="mb-3">
                    <label for="old_password" class="form-label">Old Password</label>
                    <input type="password" name="old_password" id="old_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" name="new_password" id="new_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-update">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<?php if($redirect): ?>
<script>
let countdown = 3;
const countdownElem = document.getElementById('countdown');
const interval = setInterval(() => {
    countdown--;
    if (countdownElem) countdownElem.textContent = countdown;
    if (countdown <= 0) {
        clearInterval(interval);
        window.location.href = "admin_profile.php";
    }
}, 1000);
</script>
<?php endif; ?>

</body>
</html>
