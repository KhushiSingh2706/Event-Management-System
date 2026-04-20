<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Total events
$sql_events = "SELECT COUNT(*) AS total_events FROM events";
$stmt_events = $conn->query($sql_events);
$row_events = $stmt_events->fetch(PDO::FETCH_ASSOC);
$total_events = $row_events['total_events'] ?? 0;

// Total registrations
$sql_regs = "SELECT COUNT(*) AS total_reg FROM event_registration";
$stmt_regs = $conn->query($sql_regs);
$row_regs = $stmt_regs->fetch(PDO::FETCH_ASSOC);
$total_regs = $row_regs['total_reg'] ?? 0;

// Branch-wise registrations (Bar chart)
$sql_branch_chart = "SELECT branch, COUNT(*) AS reg_count
                     FROM event_registration
                     GROUP BY branch
                     ORDER BY branch";
$stmt_branch_chart = $conn->query($sql_branch_chart);

$branch_labels = [];
$branch_data = [];
while ($row = $stmt_branch_chart->fetch(PDO::FETCH_ASSOC)) {
    $branch_labels[] = $row['branch'];
    $branch_data[] = (int)$row['reg_count'];
}

// Event-wise registrations (Pie chart)
$sql_event_chart = "
    SELECT e.event_name, COUNT(r.event_id) AS reg_count
    FROM events e
    LEFT JOIN event_registration r ON e.event_id = r.event_id
    GROUP BY e.event_name
    ORDER BY e.event_name
";
$stmt_event_chart = $conn->query($sql_event_chart);

$event_labels = [];
$event_data = [];
while ($row = $stmt_event_chart->fetch(PDO::FETCH_ASSOC)) {
    $event_labels[] = $row['event_name'];
    $event_data[] = (int)$row['reg_count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Joynify</title>
<link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { background:#f8f9fa; }
.sidebar { min-height:100vh; background:#343a40; color:white; position:fixed; width:240px; }
.sidebar a { color:white; display:block; padding:12px 20px; text-decoration:none; font-weight:500; }
.sidebar a:hover { background:#495057; }
.main-content { margin-left:240px; padding:30px; }
.card { border-radius:10px; }
.navbar { background:white; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
.chart-container { position: relative; height:400px; width:100%; }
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
        <h4 class="mb-0">Dashboard</h4>
        <div>
            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['admin']; ?>
            <a href="../logout.php" class="btn btn-sm btn-outline-danger ms-2">Logout</a>
        </div>
    </nav>

    <!-- Dashboard Cards -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card shadow p-3 text-center bg-primary text-white">
                <h5>Total Events</h5>
                <h2><?php echo $total_events; ?></h2>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card shadow p-3 text-center bg-success text-white">
                <h5>Total Registrations</h5>
                <h2><?php echo $total_regs; ?></h2>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow p-4">
                <h5 class="mb-3 text-center">Registrations per Branch (Bar Chart)</h5>
                <div class="chart-container">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card shadow p-4">
                <h5 class="mb-3 text-center">Registrations per Event (Pie Chart)</h5>
                <div class="chart-container">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row">
        <div class="col-md-6 mb-3">
            <a href="add_event.php" class="btn btn-success w-100 p-3">
                <i class="bi bi-plus-circle"></i> Add New Event
            </a>
        </div>
        <div class="col-md-6 mb-3">
            <a href="view_registrations.php" class="btn btn-primary w-100 p-3">
                <i class="bi bi-people"></i> View All Registrations
            </a>
        </div>
    </div>

</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
new Chart(document.getElementById('barChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($branch_labels); ?>,
        datasets: [{
            label: 'Registrations per Branch',
            data: <?php echo json_encode($branch_data); ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true, precision: 0 } }
    }
});

new Chart(document.getElementById('pieChart').getContext('2d'), {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($event_labels); ?>,
        datasets: [{
            label: 'Registrations per Event',
            data: <?php echo json_encode($event_data); ?>,
            backgroundColor: [
                'rgba(255, 99, 132, 0.7)',
                'rgba(54, 162, 235, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(75, 192, 192, 0.7)',
                'rgba(153, 102, 255, 0.7)',
                'rgba(255, 159, 64, 0.7)'
            ],
            borderColor: 'rgba(255, 255, 255, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

</body>
</html>
