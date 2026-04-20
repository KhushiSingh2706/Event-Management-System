<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: view_event.php");
    exit;
}

$event_id = intval($_GET['id']);
$message = "";

// Fetch event
$sql = "SELECT 
            event_name, 
            event_date, 
            venue, 
            start_time, 
            end_time, 
            capacity, 
            event_descp
        FROM events 
        WHERE event_id = :eid";

$stmt = $conn->prepare($sql);
$stmt->execute([':eid' => $event_id]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    header("Location: view_event.php");
    exit;
}

// Update event
if (isset($_POST['update_event'])) {
    $ename  = $_POST['event_name'];
    $edate  = $_POST['event_date']; // YYYY-MM-DD
    $evenue = $_POST['venue'];
    $estart = $_POST['start_time'];
    $eend   = $_POST['end_time'];
    $ecap   = intval($_POST['capacity']);
    $edesc  = $_POST['event_desc'];

    $update_sql = "UPDATE events SET
        event_name  = :ename,
        event_date  = :edate,
        venue       = :evenue,
        start_time  = :estart,
        end_time    = :eend,
        capacity    = :ecap,
        event_descp = :edesc
        WHERE event_id = :eid";

    $update_stmt = $conn->prepare($update_sql);
    $result = $update_stmt->execute([
        ':ename'  => $ename,
        ':edate'  => $edate,
        ':evenue' => $evenue,
        ':estart' => $estart,
        ':eend'   => $eend,
        ':ecap'   => $ecap,
        ':edesc'  => $edesc,
        ':eid'    => $event_id
    ]);

    if ($result) {
        $message = "Event updated successfully!";

        // Re-fetch updated record
        $stmt2 = $conn->prepare($sql);
        $stmt2->execute([':eid' => $event_id]);
        $event = $stmt2->fetch(PDO::FETCH_ASSOC);
    } else {
        $message = "Error updating event.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Event | Joynify- Admin</title>
<link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="../assets/css/main.css" rel="stylesheet">
<style>
.sidebar { min-height:100vh; background:#343a40; color:white; position:fixed; width:240px; }
.sidebar a { color:white; display:block; padding:12px 20px; text-decoration:none; font-weight:500; }
.sidebar a:hover { background:#495057; }
.main-content { margin-left:240px; padding:30px; }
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
    <h3>Edit Event: <?php echo htmlspecialchars($event['event_name']); ?></h3>

    <?php if(!empty($message)): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="card p-4 shadow">
        <form method="post">
            <div class="mb-3">
                <label for="event_name" class="form-label">Event Name</label>
                <input type="text" name="event_name" id="event_name" class="form-control"
                       value="<?php echo htmlspecialchars($event['event_name']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="event_date" class="form-label">Event Date</label>
                <input type="date" name="event_date" id="event_date" class="form-control"
                       value="<?php echo htmlspecialchars($event['event_date']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="venue" class="form-label">Venue</label>
                <input type="text" name="venue" id="venue" class="form-control"
                       value="<?php echo htmlspecialchars($event['venue']); ?>" required>
            </div>

            <div class="mb-3 row">
                <div class="col-md-6">
                    <label for="start_time" class="form-label">Start Time</label>
                    <input type="time" name="start_time" id="start_time" class="form-control"
                           value="<?php echo htmlspecialchars($event['start_time']); ?>">
                </div>
                <div class="col-md-6">
                    <label for="end_time" class="form-label">End Time</label>
                    <input type="time" name="end_time" id="end_time" class="form-control"
                           value="<?php echo htmlspecialchars($event['end_time']); ?>">
                </div>
            </div>

            <div class="mb-3">
                <label for="capacity" class="form-label">Capacity</label>
                <input type="number" name="capacity" id="capacity" class="form-control"
                       value="<?php echo htmlspecialchars($event['capacity']); ?>">
            </div>

            <div class="mb-3">
                <label for="event_desc" class="form-label">Description</label>
                <textarea name="event_desc" id="event_desc" class="form-control"><?php echo htmlspecialchars($event['event_descp']); ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" name="update_event" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update Event
                </button>
                <a href="view_event.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Events
                </a>
            </div>
        </form>
    </div>
</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
