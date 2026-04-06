<?php
require_once '../../../../config/database.php';

if (isset($_POST['id']) && !empty($_POST['id'])) {

    $lot_gcs_id = $_POST['id'];
    $user_unit = $_SESSION['unit']; // Assuming you have the unit stored in the session

    // Fetch data from the database based on lot_gcs_id
    $query = "SELECT 
        ic.category_id, 
        ic.category_name, 
        im.item_name, 
        im.category_id, 
        im.variation_id, 
        gcs.lot_sg_id, 
        gcs.bed_no, 
        gcs.lot_gcs_id, 
        gcs.item_id, 
        gcs.lot_no, 
        gcs.tray_size, 
        gcs.sowing_date, 
        gcs.date_of_movement_crop, 
        gcs.qty_moved_on_bed, 
        gcs.lot_status,
        lgcm.temp_qty,
        lgcm.qty,
        lgcm.unit
    FROM 
        lot_gcs gcs 
    LEFT JOIN 
        items_master im ON gcs.item_id = im.item_id
    LEFT JOIN 
        items_categories ic ON im.category_id = ic.category_id
    LEFT JOIN 
        lot_gcs__mapping lgcm ON gcs.lot_gcs_id = lgcm.lot_gcs_id 
        -- AND lgcm.unit = ?
    WHERE 
        gcs.lot_gcs_id = ? AND lgcm.lot_gcs_mapping_status = 'Growing Done'";

    $stmt = $conn->prepare($query);
   // $stmt->bind_param("si", $user_unit, $lot_gcs_id);
    $stmt->bind_param("i",$lot_gcs_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are any rows fetched
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Fetch bed details
        $bed_query = "SELECT * FROM lot_gcs__beds WHERE lot_gcs_id = ? 
        -- AND unit = ?
        ";
        $stmt_bed = $conn->prepare($bed_query);
        // $stmt_bed->bind_param("is", $lot_gcs_id, $user_unit);
        $stmt_bed->bind_param("i", $lot_gcs_id);
        $stmt_bed->execute();
        $result_bed = $stmt_bed->get_result();

        // Store bed details in an array
        $beds = array();
        while ($bed_row = $result_bed->fetch_assoc()) {
            $beds[] = array(
                'bed_no' => $bed_row['bed_no'],
                'bed_id' => $bed_row['bed_id'],
                'qty' => $bed_row['qty'],
                'status' => $bed_row['status']
            );
        }

        // Close the bed statement
        $stmt_bed->close();

        // Add bed details to the result row
        $row['beds'] = $beds;

        // Return the fetched data as JSON
        header('Content-Type: application/json');
        echo json_encode($row);
        exit;
    } else {
        echo "No data found for ID: $lot_gcs_id";
    }
} else {
    echo 'No ID provided';
}
?>
