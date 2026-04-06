<?php
require '../../config/database.php'; // DB connection
echo 'reaached';

return false;
// Read DataTables default variables
$draw = $_POST['draw'];
$start = $_POST['start'];
$length = $_POST['length'];

// Custom filters
$from_date = $_POST['from_date'] ?? '';
$to_date = $_POST['to_date'] ?? '';
$variety_id = $_POST['variety_id'] ?? '';
$order_status = $_POST['order_status'] ?? 'All';
$report_type = $_POST['report_type'] ?? '';

// Build WHERE conditions
$where = " WHERE 1 ";

if ($from_date != '') {
    $where .= " AND o.updated_at >= '$from_date 00:00:00' ";
}

if ($to_date != '') {
    $where .= " AND o.updated_at <= '$to_date 23:59:59' ";
}

if ($variety_id != '') {
    $where .= " AND im.item_name = '$variety_id' ";
}

if ($order_status != 'All') {
    $where .= " AND o.order_status = '$order_status' ";
}

if ($report_type == 'Buffer Order') {
    $where .= " AND o.customer_name = 'Buffer Order' ";
}

// Count total records
$totalQuery = $conn->query("SELECT COUNT(*) AS total FROM orders o");
$totalRecords = $totalQuery->fetch_assoc()['total'];

// Count filtered records
$filterQuery = $conn->query("SELECT COUNT(*) AS total FROM orders o
    INNER JOIN order_items oi ON o.order_id=oi.order_id
    INNER JOIN items_master im ON oi.item_id=im.item_id
    $where");
$totalFiltered = $filterQuery->fetch_assoc()['total'];

// Fetch actual records
$dataQuery = $conn->query("SELECT
        o.order_id, o.order_date, o.updated_at, o.customer_name,
        o.sowing_date, o.delivery_date, o.order_status,
        oi.quantity, im.item_name, o.buffer_order_id
    FROM orders o
    INNER JOIN order_items oi ON o.order_id=oi.order_id
    INNER JOIN items_master im ON oi.item_id=im.item_id
    $where
    ORDER BY o.order_id DESC
    LIMIT $start, $length");

$data = [];

$sr = $start + 1;

while ($row = $dataQuery->fetch_assoc()) {

    $status = $row['order_status'];
    $style = "background:#007bff;color:white;";

    $badge = "<span class='badge' style='$style'>$status</span>";

    $actionBtn = "<a class='btn btn-primary btn-sm order_details'
                    data-toggle='modal'
                    data-target='#order_details_modal'
                    data-orderid='{$row['order_id']}'>
                    <i class='fa fa-eye'></i>
                  </a>";

    $data[] = [
        $sr++,
        "ARV" . $row['order_id'],
        date('d-M-Y', strtotime($row['order_date'])),
        ($row['buffer_order_id'] == 0 ? "Regular Order" : "Instant Order"),
        $row['customer_name'],
        $row['item_name'],
        $row['quantity'],
        $badge,
        date('d-M-Y', strtotime($row['sowing_date'])),
        date('d-M-Y', strtotime($row['delivery_date'])),
        $actionBtn
    ];
}

// Final JSON Output
echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
]);

?>
