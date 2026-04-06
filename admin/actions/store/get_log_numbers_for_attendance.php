<?php
require_once('../../../config/database.php');
if (isset($_GET['status'])) {
    $status = $_GET['status'];

    if ($status == 'Sowing') {
        $query = "SELECT lot_sg_id, lot_no, sowing_date, item_name FROM lot_sg WHERE lot_status = 'Sowing'";
    } elseif ($status == 'Germinated') {

        $query = "SELECT gcs.*, im.item_name FROM `lot_gcs` gcs 
                    LEFT JOIN items_master im on gcs.item_id = im.item_id
                    WHERE gcs.lot_status = 'Growing In Progress'";
    } elseif ($status == 'Growing Done') {
        $query = "SELECT 
                    gcsm.id, gcsm.unit, gcsm.qty, gcsm.temp_qty, gcsm.lot_gcs_mapping_status, gcsm.is_sorting,
                    gcs.lot_gcs_id, gcs.lot_no, gcs.item_id, gcs.sowing_date, gcs.tray_size, gcs.qty_moved_on_bed, gcs.date_of_movement_crop, gcs.lot_stored_in_shed,
                    im.item_name, im.category_id, ic.category_name
                FROM 
                    lot_gcs__mapping gcsm 
                LEFT JOIN 
                    lot_gcs gcs ON gcsm.lot_gcs_id = gcs.lot_gcs_id
                LEFT JOIN 
                    items_master im ON gcs.item_id = im.item_id
                LEFT JOIN 
                    items_categories ic ON im.category_id = ic.category_id
                WHERE 
                    gcsm.lot_gcs_mapping_status = 'Growing Done' 
                AND gcsm.temp_qty != 0";
    }

    // Assuming a connection to the database is already established
    $result = mysqli_query($conn, $query);
    $lots = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $lots[] = $row;
    }

    echo json_encode($lots);
}
