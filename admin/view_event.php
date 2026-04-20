<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Delete Event
if (isset($_POST['delete_event'])) {
    $event_id = intval($_POST['event_id']);
    $del_sql = "DELETE FROM events WHERE event_id = :id";
    $del_stmt = $conn->prepare($del_sql);
    if ($del_stmt->execute([':id' => $event_id])) {
        $message = "Event deleted successfully!";
    } else {
        $message = "Error deleting event!";
    }
}

// Fetch Events
$sql = "SELECT 
            event_id, 
            event_name, 
            event_date, 
            venue, 
            start_time, 
            end_time, 
            capacity, 
            event_descp
        FROM events
        ORDER BY event_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Events | Joynify- Admin</title>
<link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="../assets/css/main.css" rel="stylesheet">

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">

<style>
body { background:#f8f9fa; }
.sidebar { min-height:100vh; background:#343a40; color:white; position:fixed; width:240px; }
.sidebar a { color:white; display:block; padding:12px 20px; text-decoration:none; font-weight:500; }
.sidebar a:hover { background:#495057; }
.main-content { margin-left:240px; padding:30px; }
.table-container { overflow-x:auto; }
.alert { margin-bottom:20px; }
</style>
</head>
<body>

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

    <nav class="navbar mb-4 p-3 d-flex justify-content-between bg-light shadow-sm rounded">
        <h4 class="mb-0">All Events</h4>
        <div>
            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['admin']); ?>
            <a href="add_event.php" class="btn btn-sm btn-success ms-2">
                <i class="bi bi-plus-circle"></i> Add New Event
            </a>
        </div>
    </nav>

    <?php if(!empty($message)): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="table-container card shadow p-3">
        <table id="eventsTable" class="table table-striped table-bordered" style="width:100%">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Capacity</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($events as $event): ?>
                <tr>
                    <td><?php echo $event['event_id']; ?></td>
                    <td><?php echo htmlspecialchars($event['event_name']); ?></td>
                    <td><?php echo date('d-M-Y', strtotime($event['event_date'])); ?></td>
                    <td><?php echo htmlspecialchars($event['venue']); ?></td>
                    <td><?php echo htmlspecialchars($event['start_time']); ?></td>
                    <td><?php echo htmlspecialchars($event['end_time']); ?></td>
                    <td><?php echo htmlspecialchars($event['capacity']); ?></td>
                    <td><?php echo htmlspecialchars($event['event_descp']); ?></td>
                    <td class="d-flex gap-1">
                        <a href="edit_event.php?id=<?php echo $event['event_id']; ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this event?');">
                            <input type="hidden" name="event_id" value="<?php echo $event['event_id']; ?>">
                            <button type="submit" name="delete_event" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
    $('#eventsTable').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        pageLength: 10,
        order: [[2, 'desc']] // Sort by date descending
    });
});
</script>

</body>
</html>
