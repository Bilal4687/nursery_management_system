<?php
require '../../../config/database.php'; // Include your database connection here

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $attendance_id = intval($_POST['id']);
    $delete_sql = "DELETE FROM worker_attendance WHERE id = $attendance_id";

    if ($conn->query($delete_sql)) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false]);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false]);
}
?>
