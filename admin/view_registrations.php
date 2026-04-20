<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT 
            r.first_name, 
            r.last_name, 
            r.email, 
            r.phone, 
            r.branch, 
            r.rollno, 
            e.event_name
        FROM event_registration r
        LEFT JOIN events e ON r.event_id = e.event_id
        ORDER BY r.first_name";

$stmt = $conn->prepare($sql);
$stmt->execute();

$registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Registrations | Joynify- Admin</title>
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

    <!-- Top Navbar -->
    <nav class="navbar mb-4 p-3 d-flex justify-content-between">
        <h4 class="mb-0">All Registrations</h4>
        <div>
            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['admin']); ?>
            <a href="../logout.php" class="btn btn-sm btn-outline-danger ms-2">Logout</a>
        </div>
    </nav>

    <!-- Table -->
    <div class="table-container card shadow p-3">
        <table id="registrationsTable" class="table table-striped table-bordered" style="width:100%">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Branch</th>
                    <th>Roll No</th>
                    <th>Event</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($registrations as $reg): ?>
                <tr>
                    <td><?php echo htmlspecialchars($reg['first_name'] . ' ' . $reg['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($reg['email']); ?></td>
                    <td><?php echo htmlspecialchars($reg['phone']); ?></td>
                    <td><?php echo htmlspecialchars($reg['branch']); ?></td>
                    <td><?php echo htmlspecialchars($reg['rollno']); ?></td>
                    <td><?php echo htmlspecialchars($reg['event_name']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- JS Scripts -->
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
    $('#registrationsTable').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        pageLength: 10,
        order: [[0, 'asc']]
    });
});
</script>

</body>
</html>
