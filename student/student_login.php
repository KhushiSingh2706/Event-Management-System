<?php
session_start();
include("../includes/db.php"); // PostgreSQL PDO connection

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM student WHERE userid = :e AND passwd = :p";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":e", $email);
    $stmt->bindParam(":p", $password);
    $stmt->execute();

    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
        $_SESSION['student_email'] = $email;
        header("Location: student_dashboard.php");
        exit;
    } else {
        $error = "Invalid Student Login";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Student Login | Joynify</title>
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/css/main.css" rel="stylesheet">
</head>
<body class="login-page">

  <!-- HEADER -->
 <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="../index.php" class="logo d-flex align-items-center">
        <h1>EMS</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="../index.php" class="active">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#schedule">Schedule</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="admin/login.php">Login</a>

    </div>
  </header>
  <div style="height: 100px;"></div>

  <!-- LOGIN FORM -->
  <main class="main py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
          <div class="card shadow">
            <div class="card-body p-4">
              <h3 class="text-center mb-4">Student Login</h3>

              <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

              <form method="post">
                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" name="email" id="email" class="form-control" required>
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
                <a href="../index.php">Back to Home</a>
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
