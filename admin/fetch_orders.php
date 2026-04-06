<?php

include "../config/database.php"; // adjust path

## Read values from DataTables request
$draw = $_POST['draw'];
$row = $_POST['start'];
$rowperpage = $_POST['length']; // rows per page
$columnIndex = $_POST['order'][0]['column']; // column index
$columnName = $_POST['columns'][$columnIndex]['data']; // column name
$columnSortOrder = $_POST['order'][0]['dir']; // asc or desc
$searchValue = $_POST['search']['value']; // search value
$filterStatus = $_POST['filterStatus'] ?? "";

## Column mapping (must match table headers in orders.php)
$columns = ["o.created_date","o.order_id","o.order_date","im.item_name","oi.quantity","o.customer_name","o.customer_address","o.sowing_date","o.order_status","o.delivery_date"];

## Base query
$sql = " FROM orders o
    INNER JOIN order_items oi ON o.order_id = oi.order_id
    INNER JOIN items_master im ON oi.item_id = im.item_id
    WHERE o.order_status != 'Completed'";

## Apply filter (status buttons)
if($filterStatus != ""){
    if($filterStatus == "Buffer Order"){
        $sql .= " AND o.customer_name = 'Buffer Order'";
    } else {
        $sql .= " AND o.order_status = '".$conn->real_escape_string($filterStatus)."'";
    }
}

## Search
if($searchValue != ''){
    $sql .= " AND (
        o.order_id LIKE '%".$conn->real_escape_string($searchValue)."%' OR
        o.customer_name LIKE '%".$conn->real_escape_string($searchValue)."%' OR
        im.item_name LIKE '%".$conn->real_escape_string($searchValue)."%' OR
        o.customer_address LIKE '%".$conn->real_escape_string($searchValue)."%'
    )";
}

## Total records
$totalRecordsQuery = $conn->query("SELECT COUNT(*) as allcount ".$sql);
$totalRecords = $totalRecordsQuery->fetch_assoc()['allcount'];

## Fetch records with limit
$orderBy = $columns[$columnIndex]." ".$columnSortOrder;
$query = "SELECT o.created_date,o.order_id,o.order_date,im.item_name,oi.quantity,o.customer_name,o.customer_address,o.sowing_date,o.order_status,o.delivery_date ".$sql." ORDER BY $orderBy LIMIT ".$row.",".$rowperpage;
$empRecords = $conn->query($query);

$data = [];
while($row = $empRecords->fetch_assoc()){
    $data[] = [
        "o.created_date" => $row['created_date'],
        "o.order_id" => "ARV".$row['order_id'],
        "o.order_date" => date('d-M-Y', strtotime($row['order_date'])),
        "im.item_name" => $row['item_name'],
        "oi.quantity" => $row['quantity'],
        "o.customer_name" => $row['customer_name'],
        "o.customer_address" => $row['customer_address'],
        "o.sowing_date" => date('d-M-Y', strtotime($row['sowing_date'])),
        "o.order_status" => $row['order_status'],
        "o.delivery_date" => $row['delivery_date'],
        "Action" => '<a href="edit_order.php?id='.$row['order_id'].'" class="btn btn-info btn-sm">Edit</a>'
    ];
}

## Response
$response = [
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecords,
    "aaData" => $data
];

echo json_encode($response);
