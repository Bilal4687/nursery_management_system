<?php
// Include your database connection file here
include '../../config/database.php';

// Check if request_id is set in the GET request
if (isset($_GET['request_id'])) {
    // Sanitize the input to prevent SQL injection
    $request_id = mysqli_real_escape_string($conn, $_GET['request_id']);


    // Output the Request details
?>
    <div class="row">
        <div class="col-md-12">
            <div class="">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-9">
                                <h4 class=""><span><i class="fas fa-shopping-cart m-1"></i></span>Request Details</h4>
                            </div>
                            <div class="col-md-3 text-right">
                                <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="50" height="50" class="mr-2">
                                <!-- <span class="text-muted">icon.jpg</span> -->
                            </div>
                        </div>
                    </div>

                    <?php

                    // Query to fetch Request and Request item details from the database
                    $query = "SELECT r.request_id, r.request_for, r.lot_sg_id, r.lot_gcs_id, r.lot_no, r.shed, r.item_id, r.quantity_requested, r.item_used, r.item_returned, r.tray_item_id, r.tray_quantity_requested, r.tray_returned , r.coco_item_id, r.coco_quantity_requested, r.coco_returned, r.request_status,r.return_status, r.created_at, im.item_name, im2.item_name as tray_name, im3.item_name as coco_name, ic.category_name, iv.variation_value, iv.variation_type 
                                            FROM request r 
                                            JOIN items_master im ON r.item_id = im.item_id 
                                            JOIN items_master im2 ON r.tray_item_id = im2.item_id 
                                            JOIN items_master im3 ON r.coco_item_id = im3.item_id 
                                            JOIN items_categories ic ON im.category_id = ic.category_id 
                                            JOIN items_variations iv ON im.variation_id = iv.variation_id 
                                            WHERE r.request_id = $request_id";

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
                        <!-- <div class="row">
                                                <div class="col-md-6">
                                                    <strong>Request Date & Time:</strong>
                                                    <p class="text-muted"><b><?php echo $request_data['created_at']; ?></b></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Request ID and Lot no:</strong>
                                                    <p class="text-muted"><b><?php echo $request_data['request_id']; ?></b> <span class="badge badge-warning"><?php echo $request_data['lot_no']; ?></span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Crop Details:</strong>
                                                    <p class="text-muted"><b><?php echo $request_data['category_name'] . ' ' . $request_data['item_name']; ?></b></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Request for:</strong>
                                                    <p class="text-muted"><b><?php echo $request_data['request_for']; ?></b></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Request Status:</strong>
                                                    <p class="text-muted"><span class="badge badge-warning"><?php echo $request_data['request_status']; ?></span></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Ready to Sowing:</strong>
                                                    <p class="text-muted"><b><?php echo $request_data['return_status']; ?></b></p>
                                                </div>
                                            </div> -->
                        <div class="row">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Request Date & Time:</th>
                                    <td><?php echo $request_data['created_at']; ?></td>
                                </tr>
                                <tr>
                                    <th>Request ID</th>
                                    <td><?php echo $request_data['request_id']; ?></td>
                                </tr>
                                <!-- <tr>
                                    <th>Lot no:</th>
                                    <td><span class="badge badge-warning"><?php echo $request_data['lot_no']; ?></td>
                                </tr> -->
                                <tr>
                                    <th>Crop Details:</th>
                                    <td><?php echo $request_data['category_name'] . ' ' . $request_data['item_name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Request for:</th>
                                    <td><?php echo $request_data['request_for']; ?></td>
                                </tr>
                                <tr>
                                    <th>Request Status:</th>
                                    <td>
                                        <b class="<?php echo $request_data['request_status'] === 'Rejected' ? 'text-danger' : 'text-dark'; ?>">
                                            <?php echo $request_data['request_status']; ?>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Ready to Sowing:</th>
                                    <td><?php
                                        if ($request_data['lot_sg_id'] !== NULL) {
                                            echo "<span class='text-success'>Sowed</span>";
                                        } else {
                                            echo "<span class='text-danger'>Unavailable</span>";
                                        }
                                        ?></td>
                                </tr>
                            </table>
                        </div>
                        <hr>
                        <?php

// Query to fetch Request and Request item details from the database
$request__lot_packet_history = "SELECT * FROM `request__lot_packet_history`
         WHERE request_id = $request_id";

$result_request__lot_packet_history = mysqli_query($conn, $request__lot_packet_history);

if ($result_request__lot_packet_history && mysqli_num_rows($result_request__lot_packet_history) > 0) {
    // We now use a while loop to fetch all records
?>

        <div class="row">
            <table class="table table-bordered">
                <thead>
                    <tr class="bg-light text-center">
                        <th colspan="5">Lot Detail</th>
                    </tr>
                    <tr>
                        <th>Lot no</th>
                        <th>Packet Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch and display each record
                    while ($row = mysqli_fetch_assoc($result_request__lot_packet_history)) {
                    ?>
                        <tr>
                            <td><b><span class="badge badge-warning"><?php echo $row['lot_no']; ?></span></b></td>
                            <td><b><?php echo $row['packets_given']; ?></b></td>
                            <!-- <td><b><?php echo $row['from_carat']; ?></b></td>
                            <td><b><?php echo $row['to_carat']; ?></b></td>
                            <td><b><?php echo $row['carat_used']; ?></b></td> -->
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
<?php
} else {
    // Handle no data found
    echo "";
}
?>
                        <?php if ($request_data['request_status'] !== "Demand Pending") { ?>
                            <div class="row">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="bg-light text-center">
                                            <th colspan="3"><?php echo $request_data['category_name'] . ' ' . $request_data['item_name']; ?></th>
                                        </tr>
                                        <tr>
                                            <th>Requested Qty</th>
                                            <th>Used Qty</th>
                                            <th>Return Qty</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><b><?php echo $request_data['quantity_requested']; ?></b></td>
                                            <td><b><?php echo $request_data['item_used']; ?></b></td>
                                            <td>
                                                <b class="<?php echo $request_data['request_status'] === 'Rejected' ? 'text-danger' : 'text-dark'; ?>">
                                                    <?php echo $request_data['item_returned']; ?>
                                                </b>
                                            </td>
                                        </tr>

                                    </tbody>
                                    <thead>
                                        <tr class="bg-light text-center">
                                            <th colspan="3">Tray - <?php echo $request_data['tray_name']; ?></th>
                                        </tr>
                                        <tr>
                                            <th>Requested Qty</th>
                                            <th>Used Qty</th>
                                            <th>Return Qty</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><b><?php echo $request_data['tray_quantity_requested']; ?></b></td>
                                            <td><b><?php echo $request_data['tray_quantity_requested'] - $request_data['tray_returned']; ?></b></td>
                                            <td>
                                                <b class="<?php echo $request_data['request_status'] === 'Rejected' ? 'text-danger' : 'text-dark'; ?>">
                                                    <?php echo $request_data['tray_returned']; ?>
                                                </b>
                                            </td>
                                        </tr>

                                    </tbody>
                                    <thead>
                                        <tr class="bg-light text-center">
                                            <th colspan="3">Cocopeat - <?php echo $request_data['coco_name']; ?></th>
                                        </tr>
                                        <tr>
                                            <th>Requested Qty</th>
                                            <th>Used Qty</th>
                                            <th>Return Qty</th>
                                        </tr>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><b><?php echo $request_data['coco_quantity_requested']; ?></b></td>
                                            <td><b><?php echo $request_data['coco_quantity_requested'] - $request_data['coco_returned']; ?></b></td>
                                            <td>
                                                <b class="<?php echo $request_data['request_status'] === 'Rejected' ? 'text-danger' : 'text-dark'; ?>">
                                                    <?php echo $request_data['coco_returned']; ?>
                                                </b>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        <?php } ?>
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