<?php
session_start();
include("../includes/db.php");

$error = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT admin_id, username FROM admin WHERE username = :u AND password = :p";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":u", $username);
    $stmt->bindParam(":p", $password);
    $stmt->execute();

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $_SESSION['admin'] = $admin['username'];
        $_SESSION['admin_id'] = $admin['admin_id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid Admin Login";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Admin Login | Joynify</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/css/main.css" rel="stylesheet">
</head>
<body class="login-page">

  <!-- HEADER -->
  <?php include("../includes/header.php"); ?>
<div style="height: 100px;"></div>
  <!-- LOGIN FORM -->
  <main class="main py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
          <div class="card shadow">
            <div class="card-body p-4">
              <h3 class="text-center mb-4">Admin Login</h3>

              <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

              <form method="post">
                <div class="mb-3">
                  <label for="username" class="form-label">Username</label>
                  <input type="text" name="username" id="username" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <div class="d-grid">
                  <button type="submit" name="login" class="btn btn-primary">Login</button>
                </div>
              </form>

              <p class="mt-3 text-center">
                <a href="../student/student_login.php">Student Login</a>
              </p>

            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- FOOTER -->
  <?php include("../includes/footer.php"); ?>

  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
