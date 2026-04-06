<?php
// Include your database connection file here
include '../../../../config/database.php';


// Check if lot_gcs_id is set in the GET request
if (isset($_GET['sorting_id'])) {
    // Sanitize the input to prevent SQL injection
    $sorting_id = mysqli_real_escape_string($conn, $_GET['sorting_id']);


    // Output the order details
?>
    <div class="row">
        <div class="col-md-12">
            <div class="row justify-content-center">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-9">
                                <h2 class=""><span><i class="fa-solid fa-leaf m-1"></i></span>Variety Details</h2>
                            </div>
                            <div class="col-md-3 text-right">
                                <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="50" height="50" class="mr-2">
                                <!-- <span class="text-muted">icon.jpg</span> -->
                            </div>
                        </div>
                    </div>

                    <?php

                    // Query to fetch order and order item details from the database
                  $query = "SELECT el.status, el.sorting_id, el.expired_qty, el.expired_date, ls.sorting_id, ls.lot_gcs_id, ls.date_sorted AS `Ready_To_Dispatched_Date`, im2.item_name AS `Variety_Name`, 
		ls.lot_status AS `Lot_Status`, ls.tray_size, lsg.tray_item_id, 
        im.variation_id, iv.variation_value as variation_value , lg.lot_stored_in_shed , im.category_id, 
        ic.category_name as Category_Name, ls.updated_at, el.disposal_note, ls.disposal_status, lsg.sowing_date
FROM `expired_lots` el 
LEFT JOIN lot_sorting ls ON el.sorting_id = ls.sorting_id
        JOIN lot_gcs lg ON ls.lot_gcs_id = lg.lot_gcs_id
        JOIN lot_sg lsg ON lg.lot_sg_id = lsg.lot_sg_id
        JOIN items_master im ON lsg.tray_item_id = im.item_id 
        JOIN items_variations iv ON im.variation_id = iv.variation_id
        JOIN items_master im2 ON lg.item_id = im2.item_id 
        JOIN items_categories ic ON im2.category_id = ic.category_id
        WHERE el.id = '$sorting_id'";

                    $result = mysqli_query($conn, $query);

                    if ($result && mysqli_num_rows($result) > 0) {
                        $stock_data = mysqli_fetch_assoc($result);
                        // $item_data = mysqli_fetch_assoc($result);
                    } else {
                        // Handle no data found
                        exit("No data found");
                    }
                    ?>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Sowing Date:</strong>
                                <p class="text-muted">
                                    <b>
                                        <?php 
                                            // Convert the sowing_date to a DateTime object
                                            $sowingDate = new DateTime($stock_data['sowing_date']);
                                            echo $sowingDate->format('M-d-Y'); 
                                        ?>
                                    </b>
                                </p>
                            </div>
                            <div class="col-md-4">
                                <strong>Ready To Dispatch Date:</strong>
                                <p class="text-muted">
                                    <b>
                                        <?php 
                                            // Convert the sowing_date to a DateTime object
                                            $sowingDate = new DateTime($stock_data['Ready_To_Dispatched_Date']);
                                            echo $sowingDate->format('M-d-Y'); 
                                        ?>
                                    </b>
                                </p>
                            </div>
                            <div class="col-md-4">
                                <strong>Expired Date:</strong>
                                <p class="text-muted">
                                    <b>
                                        <?php 
                                            // Convert the sowing_date to a DateTime object
                                            $sowingDate = new DateTime($stock_data['expired_date']);
                                            echo $sowingDate->format('M-d-Y'); 
                                        ?>
                                    </b>
                                </p>
                            </div>
                            <div class="col-md-4">
                                <strong>Lot Status:</strong>
                                <p class="text-muted"><span class="badge badge-danger"><?php echo $stock_data['status']; ?></span></p>
                            </div>
                            <!-- <div class="col-md-4">
                                <strong>Disposal Status:</strong>
                                <p class="text-muted"><span class="badge badge-warning"><?php echo $stock_data['disposal_status']; ?></span></p>
                            </div> -->
                            <!-- <div class="col-md-4">
                                <strong>Disposal Note:</strong>
                                <p class="text-muted"><span class=""><?php echo $stock_data['disposal_note']; ?></span></p>
                            </div> -->

                        </div>
                        <hr>
                        <div class="row">
                            <table class="table table-bordered">
                                <thead>

                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Plant Family :</td>
                                        <td><b><?php echo $stock_data['Category_Name']; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Variety Name :</td>
                                        <td><b><?php echo $stock_data['Variety_Name']; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Tray Size :</td>
                                        <td><b><?php echo $stock_data['tray_size']; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Total Expired trays :</td>
                                        <td><b><?php echo $stock_data['expired_qty'] . "- Trays"; ?></b></td>
                                    </tr>
                                    <!-- <tr>
                                        <td>Total Plants :</td>
                                        <td><b><?php echo $stock_data["Total_Quality_A_trays"] * $stock_data['variation_value'] . " Plants approx."; ?></b></td>
                                    </tr> -->
                                    <tr>
                                        <td>Location</td>
                                        <td><b><?php echo $stock_data["lot_stored_in_shed"]; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Expiry Note</td>
                                        <td><b><?php echo $stock_data["disposal_note"]; ?></b></td>
                                    </tr>
                                    <tr>
                                </tbody>
                            </table>



                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
<?php

} else {
    // Handle if lot_gcs_id is not set
    echo "Error: sorting_id is not set";
}

// Close the database connection if needed
mysqli_close($conn);
?>