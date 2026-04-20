<?php
session_start();
include("../includes/db.php"); // PDO connection in $conn

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if (isset($_POST['add_event'])) {
    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date']; // YYYY-MM-DD
    $start_time = $_POST['start_time']; // HH:MM
    $end_time   = $_POST['end_time'];   // HH:MM
    $venue      = $_POST['venue'];
    $capacity   = $_POST['capacity'];

    $sql = "INSERT INTO events 
            (event_name, event_date, start_time, end_time, venue, capacity) 
            VALUES 
            (:name, :date, :start, :end, :venue, :capacity)";

    $stmt = $conn->prepare($sql);

    $result = $stmt->execute([
        ':name'     => $event_name,
        ':date'     => $event_date,
        ':start'    => $start_time,
        ':end'      => $end_time,
        ':venue'    => $venue,
        ':capacity' => $capacity
    ]);

    if ($result) {
        $message = "Event added successfully!";
    } else {
        $message = "Error adding event.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Event | Joynify- Admin</title>
<link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="../assets/css/main.css" rel="stylesheet">
<style>
body { background:#f8f9fa; }
.sidebar { min-height: 100vh; background:#343a40; color:white; position:fixed; width:220px; }
.sidebar a { color:white; display:block; padding:12px 20px; text-decoration:none; }
.sidebar a:hover { background:#495057; }
.main-content { margin-left:240px; padding:30px; }
</style>
</head>
<body>

<div class="sidebar">
    <h3 class="text-center py-3">Joynify- Admin</h3>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="view_registrations.php"><i class="bi bi-people"></i> Student Registrations</a>
    <a href="add_event.php"><i class="bi bi-plus-circle"></i> Add Event</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <h2>Add New Event</h2>

    <?php if(!empty($message)) echo "<div class='alert alert-info'>$message</div>"; ?>

    <div class="card p-4 shadow-sm mt-3">
        <form method="post">
            <div class="mb-3">
                <label for="event_name" class="form-label">Event Name</label>
                <input type="text" name="event_name" id="event_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="event_date" class="form-label">Event Date</label>
                <input type="date" name="event_date" id="event_date" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_time" class="form-label">Start Time</label>
                    <input type="time" name="start_time" id="start_time" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="end_time" class="form-label">End Time</label>
                    <input type="time" name="end_time" id="end_time" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="venue" class="form-label">Venue</label>
                <input type="text" name="venue" id="venue" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="capacity" class="form-label">Capacity</label>
                <input type="number" name="capacity" id="capacity" class="form-control" min="1" required>
            </div>
            <div class="d-grid">
                <button type="submit" name="add_event" class="btn btn-success">Add Event</button>
            </div>
        </form>
    </div>
</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
