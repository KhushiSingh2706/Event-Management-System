<?php
session_start();
include("../includes/db.php");
header('Content-Type: application/json');

if (!isset($_SESSION['admin'])) {
    echo json_encode([]);
    exit;
}

// Registrations per Event
$events = [];
$event_counts = [];

$sql = "SELECT event_name, COUNT(*) AS total 
        FROM event_registration 
        GROUP BY event_name 
        ORDER BY total DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $events[] = $row['event_name'];
    $event_counts[] = (int)$row['total'];
}

// Registrations over last 7 days
$dates = [];
$reg_counts = [];

$sql2 = "SELECT TO_CHAR(reg_date, 'YYYY-MM-DD') AS regday, COUNT(*) AS total
         FROM event_registration
         WHERE reg_date >= CURRENT_DATE - INTERVAL '7 days'
         GROUP BY regday
         ORDER BY regday";
$stmt2 = $conn->prepare($sql2);
$stmt2->execute();

while ($row = $stmt2->fetch(PDO::FETCH_ASSOC)) {
    $dates[] = $row['regday'];
    $reg_counts[] = (int)$row['total'];
}

echo json_encode([
    'events' => $events,
    'event_counts' => $event_counts,
    'dates' => $dates,
    'reg_counts' => $reg_counts
]);
