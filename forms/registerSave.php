<?php
session_start();
include("../includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $branch     = $_POST['branch'];
    $rollno     = $_POST['rollno'];
    $event_id   = $_POST['event_id'];

    if (empty($event_id)) {
        die("Invalid event selected.");
    }

    // 🔐 Generate random password
    function generatePassword($length = 8) {
        return substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, $length);
    }

    $generated_password = generatePassword();

    // 🔍 Check if student already exists
    $check = $conn->prepare("SELECT * FROM student WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() == 0) {

        // ✅ Insert into student table
        $stmt = $conn->prepare("
            INSERT INTO student 
            (first_name, last_name, phone, branch, rollno, email, userid, passwd)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $first_name,
            $last_name,
            $phone,
            $branch,
            $rollno,
            $email,
            $email, // userid = email
            $generated_password
        ]);

    } else {
        // If already exists → use existing password
        $user = $check->fetch(PDO::FETCH_ASSOC);
        $generated_password = $user['passwd'];
    }

    // 🔍 Get event name
    $stmt = $conn->prepare("SELECT event_name FROM events WHERE event_id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    $event_name = $event['event_name'];

    // ✅ Insert into event_registration
    $stmt = $conn->prepare("
        INSERT INTO event_registration 
        (first_name, last_name, email, phone, branch, rollno, event_name, event_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $first_name,
        $last_name,
        $email,
        $phone,
        $branch,
        $rollno,
        $event_name,
        $event_id
    ]);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registration Success</title>
<link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f5f5f5;">

<div class="container mt-5">
    <div class="card p-5 text-center shadow" style="background:#d1e7dd; border-radius:15px;">
        
        <h2 class="text-success mb-3">Registration Successful!</h2>

        <p><strong>User ID:</strong> <?= htmlspecialchars($email) ?></p>

        <p>
            <strong>System Generated Password:</strong> 
            <span style="color:red; font-weight:bold;">
                <?= htmlspecialchars($generated_password) ?>
            </span>
        </p>

        <p>Please remember this password. You can use it to log in.</p>

        <a href="http://localhost/ems3/student/student_login.php" class="btn btn-primary mt-3">
            Go to Login
        </a>

    </div>
</div>

</body>
</html>