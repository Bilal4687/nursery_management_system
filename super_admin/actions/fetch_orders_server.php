<?php
include '../../config/database.php';

$columns = [
    0 => 'created_date',
    1 => 'order_id',
    2 => 'order_date',
    3 => 'item_name',
    4 => 'quantity',
    5 => 'customer_name',
    6 => 'customer_mobile',
    7 => 'customer_address',
    8 => 'order_status',
    9 => 'lot_numbers',
    10 => 'total_alloted_trays',
    11 => 'unit'
];

$limit = $_POST['length'];
$start = $_POST['start'];
$order_column_index = $_POST['order'][0]['column'];
$order_column = $columns[$order_column_index];
$order_dir = $_POST['order'][0]['dir'];

$search_value     = $_POST['search']['value'];
$customer_name    = $_POST['customer_name'] ?? '';
$customer_mobile  = $_POST['customer_mobile'] ?? '';


// ----------------------------------------------------------
// MAIN FAST QUERY (NO HEAVY JOINS)
// ----------------------------------------------------------
$sql = "SELECT
    o.order_id,
    o.created_date,
    o.customer_name,
    o.customer_mobile,
    o.customer_address,
    o.order_date,
    o.order_status,
    im.item_name AS item_name,
    oi.quantity,
    IFNULL(delivery_info.lot_numbers, '') AS lot_numbers,
    IFNULL(delivery_info.total_alloted_trays, 0) AS total_alloted_trays,
    delivery_info.ready_to_dispatch_date
FROM orders o
INNER JOIN order_items oi ON o.order_id = oi.order_id
INNER JOIN items_master im ON oi.item_id = im.item_id
LEFT JOIN (
    SELECT
        ls.date_sorted as ready_to_dispatch_date,
        d.order_id,
        GROUP_CONCAT(DISTINCT dm.lot_no ORDER BY dm.lot_no SEPARATOR ', ') AS lot_numbers,
        SUM(d.total_alloted_trays) AS total_alloted_trays
    FROM delivery d
    LEFT JOIN delivery__mapping dm ON d.delivery_id = dm.delivery_id
    LEFT JOIN lot_sorting ls ON dm.sorting_id = ls.sorting_id
    GROUP BY d.order_id
) AS delivery_info ON delivery_info.order_id = o.order_id
WHERE o.order_status = 'Delivered'
  AND o.customer_name != 'Buffer Order'
";


// ----------------------------------------------------------
// FILTERS
// ----------------------------------------------------------
if ($customer_name !== '') {
    $sql .= " AND o.customer_name = '". $conn->real_escape_string($customer_name) ."'";
}

if ($customer_mobile !== '') {
    $sql .= " AND o.customer_mobile = '". $conn->real_escape_string($customer_mobile) ."'";
}

if (!empty($search_value)) {
    $v = $conn->real_escape_string($search_value);
    $sql .= " AND (
        o.customer_name LIKE '%$v%' OR
        o.customer_mobile LIKE '%$v%' OR
        o.order_id LIKE '%$v%' OR
        im.item_name LIKE '%$v%'
    )";
}


// ----------------------------------------------------------
// GROUP BY
// ----------------------------------------------------------
$sql .= "
GROUP BY
    o.order_id,
    o.created_date,
    o.customer_name,
    o.customer_mobile,
    o.customer_address,
    o.order_date,
    o.order_status,
    im.item_name,
    oi.quantity,
    delivery_info.lot_numbers,
    delivery_info.total_alloted_trays
";


// ----------------------------------------------------------
// PAGINATION
// ----------------------------------------------------------
  $sql_paginated = $sql . " ORDER BY $order_column $order_dir LIMIT $start, $limit";
$result = $conn->query($sql_paginated);


// ----------------------------------------------------------
// FETCH PRIMARY DATA
// ----------------------------------------------------------
$rows = [];
$orderIds = [];

while ($row = $result->fetch_assoc()) {
    $row['unit'] = ""; // placeholder
    $orderIds[] = $row['order_id'];
    $rows[$row['order_id']] = $row;
}


// ----------------------------------------------------------
// IF NO RECORDS → RETURN EMPTY
// ----------------------------------------------------------
if (empty($orderIds)) {
    echo json_encode([
        "draw" => intval($_POST['draw']),
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ]);
    exit;
}


// ----------------------------------------------------------
// FETCH UNIT FROM lot_gcs__beds USING CHAIN:
// order_stock_mapping → lot_gcs  lot_sorting → lot_gcs__beds
// ----------------------------------------------------------
$idList = implode(",", $orderIds);

$unitQuery = "SELECT
    osm.order_id,
    GROUP_CONCAT(DISTINCT beds.unit ORDER BY beds.unit SEPARATOR ', ') AS unit
FROM order_stock_mapping osm
LEFT JOIN lot_gcs gcs ON osm.lot_sg_id = gcs.lot_sg_id
LEFT JOIN lot_sorting ls ON gcs.lot_gcs_id = ls.lot_gcs_id
LEFT JOIN lot_gcs__beds beds ON gcs.lot_gcs_id = beds.lot_gcs_id
WHERE osm.order_id IN ($idList)
GROUP BY osm.order_id
";

$resUnit = $conn->query( $unitQuery);
while ($u = $resUnit->fetch_assoc()) {
    $oid = $u['order_id'];
    $rows[$oid]['unit'] = $u['unit'] ?? "";
}


// ----------------------------------------------------------
// FORMAT FINAL DATA
// ----------------------------------------------------------
$data = [];

foreach ($rows as $row) {
    $row['order_date'] = date('d-M-Y', strtotime($row['order_date']));
    $row['ready_to_dispatch_date'] = isset($row['ready_to_dispatch_date']) && $row['ready_to_dispatch_date'] !='' ? date('d-M-Y', strtotime($row['ready_to_dispatch_date'])) : $row['ready_to_dispatch_date'];
    $data[] = $row;
}


// ----------------------------------------------------------
// COUNTS
// ----------------------------------------------------------
$totalRecordsQuery = "
    SELECT COUNT(*) AS total
    FROM orders
    WHERE order_status = 'Delivered'
      AND customer_name != 'Buffer Order'
";
$totalRecords = $conn->query($totalRecordsQuery)->fetch_assoc()['total'];

$totalFiltered = $totalRecords;


// ----------------------------------------------------------
// RESPONSE
// ----------------------------------------------------------
$response = [
    "draw" => intval($_POST['draw']),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
];

echo json_encode($response);
?>
