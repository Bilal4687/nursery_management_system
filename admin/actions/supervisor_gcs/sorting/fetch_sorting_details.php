<?php
require_once '../../../../config/database.php';

if (isset($_POST['lot_sorting_id']) && !empty($_POST['lot_sorting_id'])) {
    $lot_sorting_id = $_POST['lot_sorting_id'];

    // Fetch data from the database based on lot_gcs_id and lot_status

    $query = "SELECT 
    ic.category_id, 
    ic.category_name, 
    im.item_name, 
    im.category_id, 
    im.variation_id, 
    gcs.lot_gcs_id,
    gcs.lot_no,
    gcs.item_id,
    gcs.qty_moved_on_bed,
    gcs.tray_qty,
    gcs.transfered_to_shed,
    sr.sorting_id,
    sr.lot_gcs_id,
    sr.bed_no,
    sr.tray_size,
    sr.date_sorted,
    sr.quality_a,
    sr.quality_b,
    sr.wastage,
    sr.tray_taken,
    sr.lot_status
    FROM 
    	lot_sorting sr
    LEFT JOIN 
    	lot_gcs gcs ON sr.lot_gcs_id = gcs.lot_gcs_id
    LEFT JOIN 
        items_master im ON gcs.item_id = im.item_id
    LEFT JOIN 
        items_categories ic ON im.category_id = ic.category_id
    LEFT JOIN 
        lot_sg sg ON gcs.lot_sg_id = sg.lot_sg_id
    WHERE 
    sr.sorting_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $lot_sorting_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are any rows fetched
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $lot_gcs_id = $row['lot_gcs_id'];
        $sorting_id = $row['sorting_id'];
        // Fetch worker names
        $worker_query = "SELECT * FROM lot_gcs__worker WHERE lot_gcs_id = ? AND phase = 'Sorting' AND sorting_id = ?";
        $stmt_worker = $conn->prepare($worker_query);
        $stmt_worker->bind_param("ii", $lot_gcs_id, $sorting_id);
        $stmt_worker->execute();
        $result_worker = $stmt_worker->get_result();
        
        // Store worker names in an array
        
        $workers = array();
        
        while ($worker_row = $result_worker->fetch_assoc()) {
            $workers[] = array(
                'worker_name' => $worker_row['worker_name'],
                'worker_id' => $worker_row['worker_id'],
                'phase' => $worker_row['phase'],
                'working_hours' => $worker_row['working_hours']
            );
        }

        // Close the statements
        
        $stmt_worker->close();
        // Fetch bed details
        $bed_query = "SELECT bed_no, qty FROM lot_gcs__beds WHERE lot_gcs_id = ?";
        $stmt_bed = $conn->prepare($bed_query);
        $stmt_bed->bind_param("i", $lot_gcs_id);
        $stmt_bed->execute();
        $result_bed = $stmt_bed->get_result();

        // Store bed details in an array
        $beds = array();
        while ($bed_row = $result_bed->fetch_assoc()) {
            $beds[] = array(
                'bed_no' => $bed_row['bed_no'],
                'qty' => $bed_row['qty']
            );
        }
        // Combine fetched data with worker information
        $row['workers'] = $workers;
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
