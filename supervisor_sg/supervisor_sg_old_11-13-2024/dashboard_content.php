<style>
    .dashboard-card-table th,
    .dashboard-card-table td {
        border: none;
        padding: 0 !important;
        /* You can adjust the border properties as needed */
    }
</style>

<?php require('../config/function.php');

// Initialize an empty array to store results
$results = [];
$unit = $_SESSION['unit'];

// Query to retrieve data from your database
$sql = "SELECT * FROM lot_sg WHERE `lot_status` IN ('Sowing') AND `unit` = '$unit' ORDER BY `lot_sg_id` DESC;";

// Execute the query
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if ($result) {
    // Fetch associative array of each row and add it to the $results array
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row; 
    }
} else {
    // If the query failed, handle the error (e.g., display an error message)
    echo "Error: " . mysqli_error($conn);
}


function timeElapsedmid($sowingDate) {
    $now = time();
    $sowingTimestamp = strtotime($sowingDate);
    $diff = $now - $sowingTimestamp;
    $days = floor($diff / (60 * 60 * 24)); // Convert seconds to days

    return $days;
}

?>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">

            <div class="col-lg-12 col-6">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b style="color: #3a3f44;">Production </b>
                        </h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">Sowing <i class="ml-3 ml-3 fa-solid fa-arrow-right"></i></td>
                                    <td class=""> Germinating <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                    <td class=""> Growing <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                    <td class=""> Caring <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                    <td class=""> Sorting <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                    <td class=""> Stocking </td>
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>





                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="icon">
                        <i class="fa-solid fa-industry"></i>

                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>


            <!-- <div class="col-md-8 offset-md-2 mt-3">
                <form action="simple-results.html">
                    <h2 class="text-center">Check Status</h2>
                    <div class="input-group">
                        <input type="text" class="form-control form-control-lg" id="globalSearch" placeholder="Type Batch No/Lot No, Seed Name Etc">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-lg btn-default">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div> -->
            <div class="col-md-12">
                <div class="card">
                <?php 
                    // SQL query to retrieve item names and their total quantities for orders with 'New Order' status
$itemsql = "SELECT
im.item_name,
SUM(oi.quantity) AS total_quantity
FROM
orders o
INNER JOIN order_items oi ON o.order_id = oi.order_id
JOIN items_master im ON oi.item_id = im.item_id
WHERE
o.order_status = 'New Order'
GROUP BY
im.item_name";

$itemsresult = $conn->query($itemsql);

// Check if there are rows returned from the query
if ($itemsresult->num_rows > 0) {
// Output table structure
echo "<table class='table table-bordered table-hover'>";
echo "<tr><th>Item Name</th><th>Total Order Qty</th></tr>";

// Output data rows
while ($itemsrow = $itemsresult->fetch_assoc()) {
echo "<tr>";
echo "<td>" . $itemsrow['item_name'] . "</td>";
echo "<td>" . $itemsrow['total_quantity'] . "</td>";
echo "</tr>";
}

echo "</table>";
} else {
echo "No results found.";
}
                     ?>
                </div>
            </div>
            <div class="col-md-12">
                    <div class="card">
                        <!-- <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">

                                </div>
                                <div class="col-md-1">
                                    <button type="button" data-toggle="tooltip" data-placement="top" title="Add New Order" class="btn btn-md add-button  add-project-btn curve-card"><i class="fa fa-plus" aria-hidden="true"></i>
                                        Add New</button>
                                </div>
                            </div>
                        </div> -->
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th># </th>
                                        <th>Crop Details</th>
                                        <th>Production Qty</th>
                                        <th>Tray Qty</th>
                                        <th>Sowing Date</th>
                                        <!-- <th>Delivery</th> -->
                                        <th>Lot No</th>
                                        
                                        <!-- <th>Packets Qty</th>
                                        <th>Tray Size</th> -->
                                        <th>Lot Status</th>

                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr_no = 1;
                                    // Assuming you have fetched data from the database and stored it in $results array
                                    foreach ($results as $row) {
                                    ?>
                                        <tr>
                                            <td><?php echo $sr_no; ?></td>

                                                <td><strong>
                                                    <?php
                                                    // Assuming $editrow['item_id'] holds the value of item_id
                                                    $item_id = $row['item_id'];

                                                    // Query to fetch data from the database
                                                    $cropquery = "SELECT im.item_name, ic.category_name, iv.variation_id, iv.variation_value, iv. variation_type
                                                                FROM items_master im
                                                                JOIN items_categories ic ON im.category_id = ic.category_id
                                                                JOIN items_variations iv ON im.variation_id = iv.variation_id
                                                                WHERE im.item_id = $item_id";

                                                    $cropresult = mysqli_query($conn, $cropquery);
                                                    $croprow = mysqli_fetch_assoc($cropresult);
                                                    echo $croprow['category_name'].' '.$croprow['item_name'];


                                                    ?>
                                                </strong></td>
                                            
                                            
                                            
                                            
                                            <!-- <td><?php echo $row["packets_qty"]; ?></td> -->
                                            
                                            <!-- <td><?php echo $row["tray_item_id"]; ?></td> -->
                                            <td><strong><?php echo $row["total_production"]; ?></strong></td>
                                            <td><?php echo $row["tray_quantity_requested"]; ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($row["sowing_date"])); ?></td>
                                            <!-- <td> -->
                                                <?php 
                                                $delivery_date = formatDateRange($row["delivery_date"]);
                                                //  echo $delivery_date;
                                            // Function to calculate time elapsed



                                                    // Get time elapsed
                                            $timeElapsedname = timeElapsedmid($row['sowing_date']);

                                            // Determine badge color based on time elapsed
                                            if ($timeElapsedname >= 5 && $timeElapsedname <= 7) {
                                                $badgeColor = 'badge-warning'; // Yellow
                                                $timecolor = "orange";
                                            } elseif ($timeElapsedname >= 8) {
                                                $badgeColor = 'badge-danger'; // Red
                                                $timecolor = "crimson";
                                            } else {
                                                $badgeColor = 'badge-success-custom'; // Green (default)
                                                $timecolor = "#a8cf45";
                                            }

                                             ?>
                                             <!-- </td> -->
                                            <td><span class="badge badge-dark"><strong><?php echo $row["lot_no"]; ?> </strong></span> <span class="badge <?php echo $badgeColor;?>"><strong><?php echo $row["lot_status"]; ?></strong></span>( <b class="" style='color :<?php echo $timecolor; ?>;'><?php
                                                $timeElapsed = timeElapsed($row['sowing_date']);
                                                echo $timeElapsed; ?></b> )</td>

                                            <td data-lot-sg-id="<?php echo $row['lot_sg_id']; ?>">
                                                <select class="form-control sowing_lot_status" name="lot_status" id="sowing_lot_status">
                                                    <option value="" selected disabled> Select</option>
                                                    <option value="Sowing" <?php echo ($row['lot_status'] == 'Sowing') ? 'selected' : ''; ?>>Sowing</option>
                                                    <option value="Germinated" <?php echo ($row['lot_status'] == 'Germinated') ? 'selected' : ''; ?>> Germinated</option>
                                                    <option value="Done" <?php echo ($row['lot_status'] == 'Done') ? 'selected' : ''; ?>> Done</option>
                                                </select>
                                            </td>
                                            
                                            <td>
                                                <a class="btn btn-primary btn-sm rounded-pill batch_details" href="#" data-toggle="modal" data-target="#sowingModal" data-sowingid="<?= $row['lot_sg_id'] ?>" data-toggle="tooltip" data-placement="top" title="Show">
                                                    <i class="fa fa-eye fs-18"></i>
                                                </a>
                                                <?php if ($row["lot_status"] === "Sowing") : ?>
                                                <a class="btn btn-secondary btn-sm rounded-pill" href="edit_sowing.php?id=<?php echo $row['lot_sg_id']; ?>" data-toggle="tooltip" data-placement="top" title="Add Workers">
                                                    <i class="fa fa-user-group fs-18"></i>
                                                </a>
                                                <?php endif; ?>
                                                <!-- <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#" data-id="<?php echo $row['lot_sg_id']; ?>" data-toggle="tooltip" data-placement="top" title="Delete">
                                                    <i class="fa fa-trash fs-18"></i>
                                                </a> -->
                                            </td>
                                        </tr>
                                    <?php $sr_no++;
                                    } ?>


                                </tbody>

                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>

        </div>
        <!-- /.row -->





    </div>
    <!--/. container-fluid -->
</section>
<!-- /.content -->