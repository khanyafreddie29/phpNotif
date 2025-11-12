<?php
// In your API file: public/api/index.php/notifications/getNotifications
require_once __DIR__ . '/../../app/includes/db.php';

header('Content-Type: application/json');

$employee_id = $_GET['employee_id'] ?? null;

if (!$employee_id) {
    echo json_encode(['error' => 'Employee ID required']);
    exit;
}

$conn = db();

// Fetch notifications for this specific employee OR broadcast notifications
$query = "SELECT * FROM notification_records 
          WHERE (employee_id = ? OR is_broadcast = 1)
          ORDER BY date_created DESC 
          LIMIT 10";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = [
        'notification_id' => $row['notification_id'],
        'title' => $row['title'],
        'message' => $row['message'],
        'date_created' => $row['date_created'],
        'is_broadcast' => $row['is_broadcast'],
        'employee_id' => $row['employee_id'],
        'read' => false
    ];
}

echo json_encode(['notifications' => $notifications]);
$stmt->close();
?>