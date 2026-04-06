<?php
require '../../config/database.php';

// DataTables variables
$draw = $_POST['draw'];
$start = $_POST['start'];
$length = $_POST['length'];
$searchValue = $_POST['search']['value'];

$columns = [
    0 => "o.created_date",
    1 => "o.order_id",
    2 => "o.order_date",
    3 => "im.item_name",
    4 => "oi.quantity",
    5 => "o.customer_name",
    6 => "o.customer_address",
    7 => "o.sowing_date",
    8 => "o.order_status",
    9 => "o.delivery_date",
    10 => "o.order_status"
];

// Determine column and sort order if set
$columnIndex = isset($_POST['order'][0]['column']) ? $_POST['order'][0]['column'] : 0;
$columnSortOrder = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'DESC';
$columnName = $columns[$columnIndex];

// ---------------------
// Filter from request hit
// ---------------------
$statusFilter = isset($_POST['statusFilter']) ? $_POST['statusFilter'] : '';

// Base WHERE clause
$where = "WHERE o.order_status != 'Completed'";

// Apply search value
// Apply search value (global search across all relevant columns)
if (!empty($searchValue)) {
    $searchValue = $conn->real_escape_string($searchValue);
    $where .= " AND (
        o.order_id LIKE '%$searchValue%' OR
        o.order_date LIKE '%$searchValue%' OR
        o.delivery_date LIKE '%$searchValue%' OR
        o.sowing_date LIKE '%$searchValue%' OR
        o.customer_name LIKE '%$searchValue%' OR
        o.customer_mobile LIKE '%$searchValue%' OR
        o.customer_address LIKE '%$searchValue%' OR
        o.order_status LIKE '%$searchValue%' OR
        oi.quantity LIKE '%$searchValue%' OR
        im.item_name LIKE '%$searchValue%'
    )";
}


// Apply filter button value
if (!empty($statusFilter)) {
    if ($statusFilter === 'Buffer Order') {
        $where .= " AND o.customer_name = 'Buffer Order'";
    } else {
        $where .= " AND (
            o.order_status = '$statusFilter' OR
            (o.order_status='New Order' AND o.is_today_delivered=1 AND '$statusFilter'='Processing-S&G')
        )";
    }
}

// Total records without filtering
$totalRecords = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];

// Total records with filter/search
$totalFiltered = $conn->query("
    SELECT COUNT(*)
    FROM orders o
    INNER JOIN order_items oi ON o.order_id = oi.order_id
    INNER JOIN items_master im ON oi.item_id = im.item_id
    $where
")->fetch_row()[0];

// -------------------------
// Determine ORDER BY
// -------------------------
$orderClause = "$columnName $columnSortOrder";
// Default initial order: latest created orders first
if (!isset($_POST['order'])) {
    $orderClause = "o.created_date DESC";
}

// Fetch paginated data
$sql = "
    SELECT o.is_today_delivered,o.order_id,o.created_date,
           o.customer_name,o.customer_mobile,o.customer_address,
           o.order_date,o.delivery_date,o.sowing_date,o.order_status,
           oi.item_id,oi.quantity,im.item_name
    FROM orders o
    INNER JOIN order_items oi ON o.order_id = oi.order_id
    INNER JOIN items_master im ON oi.item_id = im.item_id
    $where
    ORDER BY $orderClause
    LIMIT $start,$length
";

$result = $conn->query($sql);
$data = [];

while ($row = $result->fetch_assoc()) {

    // Format dates
    $row['order_date'] = date('d-M-Y', strtotime($row['order_date']));
    $row['sowing_date'] = date('d-M-Y', strtotime($row['sowing_date']));
    if (strpos($row['delivery_date'], " - ") !== false) {
        $d = explode(" - ", $row['delivery_date']);
        if (count($d)==2) {
            $row['delivery_date'] = date("d-M-Y", strtotime($d[0])) . " - " . date("d-M-Y", strtotime($d[1]));
        }
    }

    // -------------------------
    // CUSTOMER NAME HTML + badge
    // -------------------------
    $customerNameHtml = ($row['customer_name'] == "Buffer Order")
        ? '<span class="badge badge-primary mr-1">Buffer Order</span>'
        : '<span class="mr-1">'. $row['customer_name'] .'</span>';

    // -------------------------
    // STATUS DROPDOWN HTML
    // -------------------------
    ob_start();
    ?>
    <select class="form-control form-control-sm order-status-select"
            data-orderid="<?= $row['order_id'] ?>"
            onchange="confirmStatusChange(this)"
            <?= ($row['order_status'] === 'Cancelled') ? 'disabled' : '' ?>>
        <?php if ($_SESSION['unit'] === 'AdminSaleOfficer'): ?>
            <option value="New Order" style="background-color: #007bff; color: white;"
                <?= ($row['order_status'] === 'New Order' && $row['is_today_delivered'] != 1) ? 'selected' : '' ?>>New Order</option>
            <option value="Processing-S&G" style="background-color: #f6de4b; color: black;"
                <?= ($row['order_status'] === 'Processing-S&G' || ($row['order_status'] === 'New Order' && $row['is_today_delivered'] == 1)) ? 'selected' : '' ?>>Processing-S&G</option>
            <option value="Processing-G&C" style="background-color: #ffa213; color: black;"
                <?= ($row['order_status'] === 'Processing-G&C') ? 'selected' : '' ?>>Processing-G&C</option>
            <option value="Dispatched" style="background-color: #97E7E5; color: black;"
                <?= ($row['order_status'] === 'Dispatched') ? 'selected' : '' ?>>Dispatched</option>
            <option value="Delivered" style="background-color: #009DD1; color: white;"
                <?= ($row['order_status'] === 'Delivered') ? 'selected' : '' ?>>Delivered</option>
            <option value="Completed" style="background-color: #7ED348; color: white;"
                <?= ($row['order_status'] === 'Completed') ? 'selected' : '' ?>>Completed</option>
        <?php else: ?>
            <option value="New Order" style="background-color: #007bff; color: white;"
                <?= ($row['order_status'] === 'New Order' && $row['is_today_delivered'] != 1) ? 'selected' : '' ?> disabled>New Order</option>
            <option value="Processing-S&G" style="background-color: #f6de4b; color: black;"
                <?= ($row['order_status'] === 'Processing-S&G' || ($row['order_status'] === 'New Order' && $row['is_today_delivered'] == 1)) ? 'selected' : '' ?> disabled>Processing-S&G</option>
            <option value="Processing-G&C" style="background-color: #ffa213; color: black;"
                <?= ($row['order_status'] === 'Processing-G&C') ? 'selected' : '' ?>>Processing-G&C</option>
            <option value="Dispatched" style="background-color: #97E7E5; color: black;"
                <?= ($row['order_status'] === 'Dispatched') ? 'selected' : '' ?> disabled>Dispatched</option>
            <option value="Delivered" style="background-color: #009DD1; color: white;"
                <?= ($row['order_status'] === 'Delivered') ? 'selected' : '' ?> disabled>Delivered</option>
            <option value="Completed" style="background-color: #7ED348; color: white;"
                <?= ($row['order_status'] === 'Completed') ? 'selected' : '' ?>>Completed</option>
        <?php endif; ?>
        <option value="Cancelled" style="background-color: #dc3545; color: white;"
            <?= ($row['order_status'] === 'Cancelled') ? 'selected' : '' ?>
            <?= ($_SESSION['unit'] !== 'AdminSaleOfficer') ? 'disabled' : '' ?>>Cancelled</option>
    </select>
    <?php
    $statusDropdownHtml = ob_get_clean();

    // -------------------------
    // ACTION BUTTONS
    // -------------------------
    ob_start();
    ?>
    <a class="btn btn-primary btn-sm rounded-pill order_details"
       data-toggle="modal"
       data-target="#order_details_modal"
       data-orderid="<?= $row['order_id'] ?>">
       <i class="fa fa-eye"></i>
    </a>

    <?php if ($row['customer_name']=="Buffer Order" && $_SESSION['unit']=="AdminSaleOfficer"): ?>
        <a class="btn btn-info btn-sm rounded-pill" href="edit_order.php?id=<?= $row['order_id'] ?>">
            <i class="fa fa-pencil"></i>
        </a>
    <?php elseif ($row['customer_name']=="Buffer Order" && $row['order_status']!="New Order"): ?>
        <button class="btn btn-info btn-sm rounded-pill" disabled><i class="fa fa-pencil"></i></button>
    <?php elseif ($row['order_status']=="Cancelled"): ?>
        <button class="btn btn-secondary btn-sm rounded-pill" disabled><i class="fa fa-pencil"></i></button>
    <?php else: ?>
        <a class="btn btn-info btn-sm rounded-pill" href="edit_order.php?id=<?= $row['order_id'] ?>"><i class="fa fa-pencil"></i></a>
    <?php endif; ?>

    <?php if ($row['order_status']=="Delivered"): ?>
        <button class="btn btn-danger btn-sm rounded-pill" data-orderid="<?= $row['order_id'] ?>" id="returnButton">
            Return <i class="fa fa-arrow-right"></i>
        </button>
    <?php endif; ?>
    <?php
    $actionButtonsHtml = ob_get_clean();

    // -------------------------
    // Hidden filter logic
    // -------------------------
    $filterStatus = ($row['is_today_delivered']=='1' && $row['order_status']=='New Order') ? 'Processing-S&G' : $row['order_status'];

    // -------------------------
    // FINAL DATA ROW
    // -------------------------
    $data[] = [
        "created_date" => $row['created_date'],
        "order_id_html" => "ARV" . $row['order_id'],
        "order_date" => $row['order_date'],
        "item_name" => $row['item_name'],
        "quantity" => $row['quantity'],
        "customer_name_html" => $customerNameHtml,
        "customer_address" => $row['customer_address'],
        "sowing_date" => $row['sowing_date'],
        "order_status_dropdown_html" => $statusDropdownHtml,
        "delivery_date" => $row['delivery_date'],
        "filter_status" => $filterStatus,
        "action_buttons_html" => $actionButtonsHtml
    ];
}

echo json_encode([
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
]);
?>
