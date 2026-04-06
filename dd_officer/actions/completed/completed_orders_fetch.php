<?php
include '../../../config/database.php';

function formatDateRangeNew($delivery_date) {
    $dateRange = explode(' - ', $delivery_date);
    $formattedRange = array_map(function ($date) {
        if (DateTime::createFromFormat('Y-m-d', $date)) {
            $dateObj = DateTime::createFromFormat('Y-m-d', $date);
        } elseif (DateTime::createFromFormat('d-M-Y', $date)) {
            $dateObj = DateTime::createFromFormat('d-M-Y', $date);
        } elseif (DateTime::createFromFormat('d-m-Y', $date)) {
            $dateObj = DateTime::createFromFormat('d-m-Y', $date);
        } else {
            return $date;
        }
        return $dateObj->format('d-M-Y');
    }, $dateRange);

    return implode(' - ', $formattedRange);
}

$draw   = $_POST['draw'];
$start  = $_POST['start'];
$length = $_POST['length'];
$searchValue = $_POST['search']['value'];

$searchQuery = "";

if ($searchValue != '') {
    $searchValue = $conn->real_escape_string($searchValue);
    $searchQuery = " AND (o.order_id LIKE '%".$searchValue."%' 
                       OR o.customer_name LIKE '%".$searchValue."%' 
                       OR im.item_name LIKE '%".$searchValue."%' 
                       OR o.customer_mobile LIKE '%".$searchValue."%' ) ";
}

## Total records
$totalQuery = "SELECT COUNT(*) AS total FROM orders WHERE order_status='Delivered'";
$totalResult = $conn->query($totalQuery);
$totalRecords = $totalResult->fetch_assoc()['total'];

## Filtered records
$filteredQuery = "SELECT COUNT(*) AS total FROM orders o 
                  INNER JOIN order_items oi ON o.order_id = oi.order_id
                  INNER JOIN items_master im ON oi.item_id = im.item_id
                  WHERE o.order_status='Delivered' $searchQuery";

$filteredResult = $conn->query($filteredQuery);
$totalFiltered = $filteredResult->fetch_assoc()['total'];

$sql = "SELECT DISTINCT 
            o.order_id, o.created_date, o.customer_name, o.customer_mobile,
            o.delivery_mode, o.order_date, o.delivery_date,
            oi.quantity, im.item_name,
            o.order_status,
            (CASE WHEN t.order_id IS NOT NULL THEN TRUE ELSE FALSE END) AS has_transport,
            (CASE WHEN d.order_id IS NOT NULL THEN TRUE ELSE FALSE END) AS has_delivery
        FROM orders o
        INNER JOIN order_items oi ON o.order_id = oi.order_id
        INNER JOIN items_master im ON oi.item_id = im.item_id
        LEFT JOIN transports t ON o.order_id = t.order_id
        LEFT JOIN delivery d ON o.order_id = d.order_id
        WHERE o.order_status='Delivered' $searchQuery
        ORDER BY o.created_date DESC
        LIMIT $start, $length";

$result = $conn->query($sql);

$data = [];
$sr = $start + 1;

while ($row = $result->fetch_assoc()) {

    $order_date = formatDateRangeNew($row['order_date']);
    $delivery_date = formatDateRangeNew($row['delivery_date']);
    $order_id_show = "ARV" . $row['order_id'];

    ## Delivery Mode Marathi Translation
    if ($row['delivery_mode'] == "With Delivery") $dmode = "जागेवर";
    elseif ($row['delivery_mode'] == "Without Delivery") $dmode = "पोहोच";
    else $dmode = $row['delivery_mode'];

    ## Order Status Dropdown
    $statusHTML = '
    <select class="form-control ankur_order_status" name="order_status" data-order-id="'.$row['order_id'].'">
        <option disabled selected>Select</option>
        <option value="Processing-G&C" '.($row['order_status']=="Processing-G&C"?'selected':'').' disabled>Processing-G&C</option>
        <option value="Processing-S&G" '.($row['order_status']=="Processing-S&G"?'selected':'').' disabled>Processing-S&G</option>
        <option value="Dispatched" '.($row['order_status']=="Dispatched"?'selected':'').'>Dispatched</option>
        <option value="Delivered" '.($row['order_status']=="Delivered"?'selected':'').'>Delivered</option>
        <option value="Completed" '.($row['order_status']=="Completed"?'selected':'').'>Completed</option>
    </select>';

    ## Action Buttons
    $action = '
    <button class="order_details btn btn-sm btn-primary rounded-pill" 
            data-toggle="modal" data-target="#orderModal" 
            data-orderid="'.$row['order_id'].'">
            <i class="fa fa-eye fs-18"></i>
    </button>';

    if ($row['has_delivery'] == 0) {
        $action .= '<a class="btn btn-sm btn-demand rounded-pill" 
                        href="edit_order.php?id='.$row['order_id'].'" title="Edit">
                        <i class="fa-solid fa-arrow-right fs-18"></i>
                    </a>';
    }

    if (($row["has_transport"] == 0) && ($row["has_delivery"] == 1) &&
        ($row["order_status"] == "Dispatched") && ($row['delivery_mode'] == 'With Delivery')) {
        $action .= '<a class="btn btn-secondary btn-sm rounded-pill" 
                        href="transport.php?id='.$row['order_id'].'" 
                        title="Add Transport">
                        <i class="fa-solid fa-truck-arrow-right"></i>
                    </a>';
    }

    $data[] = [
        "row_number" => $sr++,
        "order_id" => $order_id_show,
        "delivery_date" => $delivery_date,
        "customer_name" => $row['customer_name'],
        "customer_mobile" => $row['customer_mobile'],
        "item_name" => "<b>".$row['item_name']."</b>",
        "quantity" => "<b>".$row['quantity']."</b>",
        "delivery_mode" => "<b>".$dmode."</b>",
        "order_status" => $row['order_status'],
        "order_status_dropdown" => $statusHTML,
        "order_date" => $order_date,
        "created_date" => $row['created_date'],
        "action" => $action
    ];
}

$response = [
    "draw" => intval($draw),
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
];

echo json_encode($response);
?>
