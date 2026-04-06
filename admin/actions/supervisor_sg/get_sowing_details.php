<?php
// Include your database connection file here
include '../../../config/database.php';
include '../../../config/function.php';

// Check if lot_sg_id is set in the GET request
if (isset($_GET['lot_sg_id'])) {
    // Sanitize the input to prevent SQL injection
    $lot_sg_id = mysqli_real_escape_string($conn, $_GET['lot_sg_id']);


    // Output the Request details
?>
    <div class="row">
        <div class="col-md-12">
            <div class="row justify-content-center">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-9">
                                <h6 class=""><span><i class="fas fa-shopping-cart m-1"></i></span>Sowing & Germinating Details</h6>
                            </div>
                            <div class="col-md-3 text-right">
                                <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="50" height="50" class="mr-2">
                                <!-- <span class="text-muted">icon.jpg</span> -->
                            </div>
                        </div>
                    </div>

                    <?php

                    // Query to fetch Request and Request item details from the database
                    $query = "SELECT lsg.tray_quantity_requested, lsg.lot_sg_id, lsg.item_id, lsg.lot_no, lsg.sowing_date, lsg.delivery_date, lsg.total_production, lsg.lot_status, lsg.created_at, im.item_name, ic.category_name, iv.variation_value, iv.variation_type 
                                            FROM lot_sg lsg 
                                            JOIN items_master im ON lsg.item_id = im.item_id 
                                            JOIN items_categories ic ON im.category_id = ic.category_id 
                                            JOIN items_variations iv ON im.variation_id = iv.variation_id 
                                            WHERE lsg.lot_sg_id = $lot_sg_id";

                    $result = mysqli_query($conn, $query);

                    if ($result && mysqli_num_rows($result) > 0) {
                        $request_data = mysqli_fetch_assoc($result);
                        // $item_data = mysqli_fetch_assoc($result);
                    } else {
                        // Handle no data found
                        exit("No data found");
                    }
                    ?>

                    <div class="card-body">

                        <div class="row">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Request Date:</th>
                                    <td><?php echo MyDateFormat(date('Y-m-d', strtotime($request_data['created_at']))); ?></td>
                                </tr>
                                <tr>
                                    <th>Variety Name :</th>
                                    <td><?php echo $request_data['category_name'] . ' ' . $request_data['item_name']; ?></td>
                                </tr>
                                <!-- <tr>
                                    <th>Lot no:</th>
                                    <td><span class="badge badge-warning"><?php echo $request_data['lot_no']; ?></td>
                                </tr> -->
                                <tr>
                                    <th>Lot Status:</th>
                                    <td><?php echo $request_data['lot_status']; ?></td>
                                </tr>
                                <tr>
                                    <th>Lot SG ID</th>
                                    <td><?php echo $request_data['lot_sg_id']; ?></td>
                                </tr>
                                <!-- <tr>
                                    <th>Delivery Date:</th>
                                    <td><?php echo formatDateRange($request_data['delivery_date']); ?></td>
                                </tr> -->
                                <tr>
                                    <th>Sowing Date:</th>
                                    
                                    <td><?php echo MyDateFormat(date('Y-m-d', strtotime($request_data['sowing_date']))); ?></td>
                             
                                </tr>
                                <tr>
                                    <th>Total Trays:</th>
                                    <td><?php echo $request_data['tray_quantity_requested']; ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="row">
                            <table class="table table-sm table-bordered">
                                <tr>
                                    <th colspan="6" class="text-center bg-light"> Location Details</th>
                                </tr>
                                <tr>
                                    <th>#</th>
                                    <th>Lot Number</th>
                                    <th>Carat Qty</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <!-- <th>Tray Qty</th> -->
                                </tr>
                                <?php
                                $ll_no = 1;
                                // Assuming $lot_sg_id holds the necessary value
                                $locationquery = "SELECT tcm.*, ls.tray_quantity_requested FROM tray_carat_mapping tcm 
                                                    LEFT JOIN lot_sg ls ON tcm.lot_sg_id = ls.lot_sg_id
                                                    WHERE tcm.lot_sg_id = $lot_sg_id";

                                $locationresult = mysqli_query($conn, $locationquery);

                                // Check if there are any records returned
                                if (mysqli_num_rows($locationresult) > 0) {
                                    while ($locationRow = mysqli_fetch_assoc($locationresult)) {
                                ?>
                                        <tr>
                                            <th><?php echo $ll_no; ?></th>
                                            <td><span class=""><?php echo $locationRow['lot_no']; ?></td>
                                            <td><?php echo $locationRow['carat_used']; ?></td>
                                            <td><?php echo $locationRow['from_carat']; ?></td>
                                            <td><?php echo $locationRow['to_carat']; ?></td>
                                            <!-- <td><?php echo $locationRow['tray_quantity_requested']; ?></td> -->
                                        </tr>
                                    <?php
                                        $ll_no++;
                                    }
                                } else {
                                    // If no records found, display a message
                                    ?>
                                    <tr>
                                        <td colspan="5">No records found.</td>
                                    </tr>
                                <?php
                                }
                                ?>



                            </table>
                        </div>
                        <div class="row">
                            <table class="table table-sm table-bordered">
                                <tr>
                                    <th colspan="5" class="text-center bg-light"> Workers Details</th>
                                </tr>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Purpose</th>
                                    <th>Working Date</th>
                                    <th>Working Hr</th>
                                </tr>
                                <?php
                                $wsr_no = 1;
                                // Assuming $lot_sg_id holds the necessary value
                                $workingquery = "SELECT * FROM lot_sg__worker WHERE lot_sg_id = $lot_sg_id";

                                $workingresult = mysqli_query($conn, $workingquery);

                                // Check if there are any records returned
                                if (mysqli_num_rows($workingresult) > 0) {
                                    while ($workerRow = mysqli_fetch_assoc($workingresult)) {
                                ?>
                                        <tr>
                                            <td><?php echo $wsr_no; ?></td>
                                            <td><?php echo $workerRow['worker_name']; ?></td>
                                            <td><?php echo 'for ' . $workerRow['lot_status']; ?></td>
                                            <td><?php echo MyDateFormat($workerRow['working_date']); ?></td>
                                            <td><?php echo $workerRow['working_hr']; ?></td>
                                        </tr>
                                    <?php
                                        $wsr_no++;
                                    }
                                } else {
                                    // If no records found, display a message
                                    ?>
                                    <tr>
                                        <td colspan="5">No records found.</td>
                                    </tr>
                                <?php
                                }
                                ?>



                            </table>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </div>
<?php

} else {
    // Handle if order_id is not set
    echo "Error: order_id is not set";
}

// Close the database connection if needed
mysqli_close($conn);
?>