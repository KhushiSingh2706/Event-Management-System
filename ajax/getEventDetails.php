<?php
include("../includes/db.php"); // PDO connection in $conn

header('Content-Type: application/json');

if (isset($_GET['event_id'])) {
    $event_id = (int) $_GET['event_id']; // sanitize input

    $sql = "SELECT event_name, event_date, start_time, end_time, venue, capacity, event_descp
            FROM events
            WHERE event_id = :event_id";

    $stmt = $conn->prepare($sql);
    $stmt->execute([':event_id' => $event_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // Format date
        $event_date = date('M d, Y', strtotime($row['event_date']));

        echo json_encode([
            'event_name' => $row['event_name'],
            'event_date' => $event_date,
            'start_time' => $row['start_time'],
            'end_time'   => $row['end_time'],
            'venue'      => htmlspecialchars($row['venue']),
            'capacity'   => htmlspecialchars($row['capacity']),
            'details'    => htmlspecialchars($row['event_descp'])
        ]);
    } else {
        echo json_encode(['error' => 'Event not found']);
    }
}
?>
