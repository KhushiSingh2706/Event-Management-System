<?php
session_start();
include("../includes/db.php"); // should now return a PDO connection in $conn

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = "";

if (isset($_POST['add_event'])) {
    $evt_name   = $_POST['event_name'];
    $evt_date   = $_POST['event_date'];    // YYYY-MM-DD
    $start_time = $_POST['start_time'];    // HH:MM
    $end_time   = $_POST['end_time'];      // HH:MM
    $venue      = $_POST['venue'];
    $capacity   = $_POST['capacity'];
    $evt_desc   = $_POST['event_desc'];

    $sql = "INSERT INTO events
            (event_name, event_date, start_time, end_time, venue, capacity, event_descp)
            VALUES
            (:evt_name, :evt_date, :start_time, :end_time, :venue, :capacity, :evt_desc)";

    $stmt = $conn->prepare($sql);

    $result = $stmt->execute([
        ':evt_name'   => $evt_name,
        ':evt_date'   => $evt_date,
        ':start_time' => $start_time,
        ':end_time'   => $end_time,
        ':venue'      => $venue,
        ':capacity'   => $capacity,
        ':evt_desc'   => $evt_desc
    ]);

    if ($result) {
        $message = "Event added successfully!";
    } else {
        $message = "Error: Unable to add event.";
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
.sidebar a { color:white; display:block; padding:12px 15px; text-decoration:none; font-weight:500; }
.sidebar a:hover { background:#495057; }
.main-content { margin-left:220px; padding:30px; }
.card { border-radius:8px; }
</style>
</head>
<body>

<div class="sidebar">
    <h3 class="text-center py-3">Joynify- Admin</h3>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="view_registrations.php"><i class="bi bi-people"></i> Student Registrations</a>
    <a href="add_event.php"><i class="bi bi-plus-circle"></i> Add Event</a>
    <a href="admin_profile.php"><i class="bi bi-person-circle"></i> Profile</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <h2 class="mb-4">Add New Event</h2>

    <?php if(!empty($message)) echo "<div class='alert alert-info'>$message</div>"; ?>

    <div class="card p-4 shadow-sm">
        <form method="post">
            <div class="mb-3">
                <label for="event_name" class="form-label">Event Name</label>
                <input type="text" name="event_name" id="event_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="event_date" class="form-label">Event Date</label>
                <input type="date" name="event_date" id="event_date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="start_time" class="form-label">Start Time</label>
                <input type="time" name="start_time" id="start_time" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="end_time" class="form-label">End Time</label>
                <input type="time" name="end_time" id="end_time" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="venue" class="form-label">Venue</label>
                <input type="text" name="venue" id="venue" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="capacity" class="form-label">Capacity</label>
                <input type="number" name="capacity" id="capacity" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="event_desc" class="form-label">Description</label>
                <textarea name="event_desc" id="event_desc" class="form-control" rows="4"></textarea>
            </div>
            <div class="d-grid">
                <button type="submit" name="add_event" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Add Event
                </button>
            </div>
        </form>
    </div>
</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
