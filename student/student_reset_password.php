<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['student_email'])) {
    header("Location: student_login.php");
    exit;
}

$message = "";
$redirect = false;
$email = $_SESSION['student_email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $old_password     = trim($_POST['old_password']);
    $new_password     = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    $sql_check = "SELECT passwd FROM student WHERE email = :email";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bindParam(":email", $email);
    $stmt_check->execute();
    $row = $stmt_check->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        if ($row['passwd'] !== $old_password) {
            $message = "<span class='text-danger'>Old password is incorrect!</span>";
        } elseif ($new_password !== $confirm_password) {
            $message = "<span class='text-danger'>New password and confirm password do not match!</span>";
        } else {
            $sql_update = "UPDATE student SET passwd = :new_pass WHERE email = :email";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bindParam(":new_pass", $new_password);
            $stmt_update->bindParam(":email", $email);
            $result = $stmt_update->execute();

            if ($result) {
                $message = "<span class='text-success'>Password updated successfully! Redirecting to profile in <span id='countdown'>3</span> seconds...</span>";
                $redirect = true;
            } else {
                $message = "<span class='text-danger'>Password update failed!</span>";
            }
        }
    } else {
        $message = "<span class='text-danger'>User not found!</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Password Reset | Joynify</title>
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
    <div class="card shadow mx-auto" style="max-width:600px;">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Change Password</h3>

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
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>

            <p class="mt-3 text-center">
                <a href="student_dashboard.php">Back to Dashboard</a>
            </p>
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
        window.location.href = "student_profile.php";
    }
}, 1000);
</script>
<?php endif; ?>

</body>
</html>
