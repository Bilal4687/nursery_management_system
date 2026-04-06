
<?php
require '../../config/database.php'; 

$response = [];

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id   = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$user_type = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : '';

// ---------------- Store Officer: Material Request count ----------------
$sql_store = "SELECT COUNT(*) AS request_count 
              FROM request 
              WHERE request_status = 'Demand Pending' OR request_status = 'Return Pending'";
$result_store = $conn->query($sql_store);
if ($result_store) {
    $row_store = $result_store->fetch_assoc();
    $response['material_request_count'] = $row_store['request_count'];
} else {
    $response['material_request_count'] = 0;
    $response['errors'][] = 'Failed to fetch material request count: ' . $conn->error;
}

// ---------------- Supervisor SG: Request count ----------------
if ($user_type === 'Supervisor') {
    // Only this supervisor’s requests
    $sql_sg = "SELECT COUNT(*) AS supervisor_sg_request_count 
               FROM request 
               WHERE (request_status = 'Demand Approved' OR request_status = 'Return Approved') 
                 AND lot_sg_id IS NULL 
                 AND supervisor_user_id = ?";
    $stmt_sg = $conn->prepare($sql_sg);
    $stmt_sg->bind_param("i", $user_id);

} else {
    // Admin or other roles → all supervisors
    $sql_sg = "SELECT COUNT(*) AS supervisor_sg_request_count 
               FROM request 
               WHERE (request_status = 'Demand Approved' OR request_status = 'Return Approved') 
                 AND lot_sg_id IS NULL";
    $stmt_sg = $conn->prepare($sql_sg);
}

if ($stmt_sg) {
    $stmt_sg->execute();
    $result_sg = $stmt_sg->get_result();
    $row_sg = $result_sg->fetch_assoc();
    $response['supervisor_sg_request_count'] = $row_sg['supervisor_sg_request_count'];
    $stmt_sg->close();
} else {
    $response['supervisor_sg_request_count'] = 0;
    $response['errors'][] = 'Failed to prepare Supervisor SG request count query: ' . $conn->error;
}

// ---------------- Supervisor GCS: Request count ----------------
if ($user_type === 'Supervisor') {
    // Only this supervisor’s pending requests
    $sql_gcs = "SELECT COUNT(*) AS supervisor_gcs_request_count 
                FROM request 
                WHERE (request_status = 'Demand Pending' OR request_status = 'Return Pending') 
                  AND supervisor_user_id = ?";
    $stmt_gcs = $conn->prepare($sql_gcs);
    $stmt_gcs->bind_param("i", $user_id);
} else {
    // Admin or other roles → all supervisors
    $sql_gcs = "SELECT COUNT(*) AS supervisor_gcs_request_count 
                FROM request 
                WHERE (request_status = 'Demand Pending' OR request_status = 'Return Pending')";
    $stmt_gcs = $conn->prepare($sql_gcs);
}

if ($stmt_gcs) {
    $stmt_gcs->execute();
    $result_gcs = $stmt_gcs->get_result();
    $row_gcs = $result_gcs->fetch_assoc();
    $response['supervisor_gcs_request_count'] = $row_gcs['supervisor_gcs_request_count'];
    $stmt_gcs->close();
} else {
    $response['supervisor_gcs_request_count'] = 0;
    $response['errors'][] = 'Failed to prepare Supervisor GCS request count query: ' . $conn->error;
}

// ---------------- Default error handling ----------------
if (!isset($response['errors'])) {
    $response['errors'] = [];
}

// Output JSON
header('Content-Type: application/json');
echo json_encode($response);

$conn->close();
?>
