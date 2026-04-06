<?php
require_once '../../../../config/database.php';

if (isset($_POST['id']) && !empty($_POST['id'])) {
    $lot_gcs_id = $_POST['id'];

    // Fetch data from the database based on lot_gcs_id and lot_status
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
        gcs.tray_qty, 
        gcs.sowing_date, 
        sg.delivery_date, 
        gcs.date_of_movement_crop, 
        gcs.transfered_to_shed, 
        gcs.qty_moved_on_bed,
        gcs.lot_status
    FROM 
        lot_gcs gcs 
    LEFT JOIN 
        items_master im ON gcs.item_id = im.item_id
    LEFT JOIN 
        items_categories ic ON im.category_id = ic.category_id
    LEFT JOIN 
        lot_sg sg ON gcs.lot_sg_id = sg.lot_sg_id
    WHERE 
        gcs.lot_gcs_id = ?
        AND (gcs.lot_status = 'Growing In Progress' OR gcs.lot_status = 'Growing Done');";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $lot_gcs_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are any rows fetched
    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        $formatted_sowing_date = date('d-M-Y', strtotime($row['sowing_date']));
        $row['sowing_date'] = $formatted_sowing_date;
        $row['date_of_movement_crop'] =  MyDateFormat($row['date_of_movement_crop']) ;

        // Convert delivery_date format
        $delivery_date_range = $row['delivery_date'];
        $delivery_dates = explode(" - ", $delivery_date_range);
        $formatted_delivery_dates = [];
        foreach ($delivery_dates as $date) {
            $formatted_delivery_dates[] = date('d-M-Y', strtotime($date));
        }
        $formatted_delivery_date_range = implode(" - ", $formatted_delivery_dates);

        $row['delivery_date'] = $formatted_delivery_date_range;     

        // Fetch worker names
        $worker_query = "SELECT * FROM lot_gcs__worker WHERE lot_gcs_id = ? AND sorting_id IS NULL";
        $stmt_worker = $conn->prepare($worker_query);
        $stmt_worker->bind_param("i", $lot_gcs_id);
        $stmt_worker->execute();
        $result_worker = $stmt_worker->get_result();

        // Store worker names in an array
        $workers = array();
        while ($worker_row = $result_worker->fetch_assoc()) {

            $workers[] = array(
                'worker_name' => $worker_row['worker_name'],
                'worker_id' => $worker_row['worker_id'],
                'working_hours' => $worker_row['working_hours'],
                'phase' => $worker_row['phase']
            );
        }

        // Close the worker statement
        $stmt_worker->close();

        // Fetch bed details
        $bed_query = "SELECT bed_no, qty, unit FROM lot_gcs__beds WHERE lot_gcs_id = ?";
        $stmt_bed = $conn->prepare($bed_query);
        $stmt_bed->bind_param("i", $lot_gcs_id);
        $stmt_bed->execute();
        $result_bed = $stmt_bed->get_result();

        // Store bed details in an array
        $beds = array();
        while ($bed_row = $result_bed->fetch_assoc()) {
            $beds[] = array(
                'bed_no' => $bed_row['bed_no'],
                'qty' => $bed_row['qty'],
                'unit' => strtolower($bed_row['unit']) // Convert to lowercase
            );
        }

        // Close the bed statement
        $stmt_bed->close();

        // Combine fetched data with worker and bed information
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
