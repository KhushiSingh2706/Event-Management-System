<?php 
session_start();
include("includes/db.php");

$event = null;
$registeredCount = 0;
$isFull = false;

// ✅ Get event details
if (isset($_GET['event_id'])) {
    $event_id = (int) $_GET['event_id'];

    $sql = "SELECT event_id, event_name, event_descp, start_time, end_time, venue, capacity 
            FROM events 
            WHERE event_id = :event_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':event_id' => $event_id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($event) {
        $countStmt = $conn->prepare("
            SELECT COUNT(*) 
            FROM event_registration 
            WHERE event_id = :event_id
        ");
        $countStmt->execute([':event_id' => $event_id]);
        $registeredCount = (int) $countStmt->fetchColumn();

        $isFull = ($registeredCount >= $event['capacity']);
    }
}

// ✅ FIXED: branch_id instead of id
$branchStmt = $conn->prepare("SELECT branch_id, branch_name FROM branch ORDER BY branch_name");
$branchStmt->execute();
$branches = $branchStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>

<link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="assets/vendor/aos/aos.css" rel="stylesheet">
<link href="assets/css/main.css" rel="stylesheet">
</head>

<body>

<main class="container mt-5">

<?php if ($event): ?>
<div class="alert alert-info">
    <h4><?= htmlspecialchars($event['event_name']) ?></h4>
    <p><?= htmlspecialchars($event['event_descp']) ?></p>
    <p><b>Venue:</b> <?= htmlspecialchars($event['venue']) ?></p>
    <p><b>Registered:</b> <?= $registeredCount ?> / <?= $event['capacity'] ?></p>
</div>
<?php endif; ?>

<div class="card p-4 shadow">
<form action="forms/registerSave.php" method="post">

<div class="row">
<div class="col-md-6 mb-3">
<label>First Name *</label>
<input type="text" name="first_name" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Last Name *</label>
<input type="text" name="last_name" class="form-control" required>
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Email *</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control">
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Branch *</label>

<!-- ✅ FIXED name="branch" -->
<select name="branch" class="form-control" required>
<option value="">-- Select Branch --</option>
<?php foreach ($branches as $b): ?>
<option value="<?= htmlspecialchars($b['branch_name']) ?>">
    <?= htmlspecialchars($b['branch_name']) ?>
</option>
<?php endforeach; ?>
</select>

</div>

<div class="col-md-6 mb-3">
<label>Roll No</label>
<input type="text" name="rollno" class="form-control">
</div>
</div>

<div class="mb-3">
<label>Event</label>

<?php if ($event): ?>
<input type="text" class="form-control" 
       value="<?= htmlspecialchars($event['event_name']) ?>" disabled>

<input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">

<?php else: ?>

<select name="event_id" class="form-control" required>
<option value="">-- Select Event --</option>

<?php
$stmt2 = $conn->query("SELECT event_id, event_name FROM events ORDER BY event_date ASC");
while ($row = $stmt2->fetch(PDO::FETCH_ASSOC)) {
    echo "<option value='{$row['event_id']}'>" . htmlspecialchars($row['event_name']) . "</option>";
}
?>

</select>

<?php endif; ?>
</div>

<?php if ($isFull): ?>
<button type="button" class="btn btn-danger w-100" disabled>
Event Full
</button>
<?php else: ?>
<button type="submit" class="btn btn-primary w-100">
Register Now
</button>
<?php endif; ?>

</form>
</div>

</main>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>