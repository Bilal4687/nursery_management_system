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
$sql = "SELECT * FROM lot_sg WHERE `lot_status` IN ('Sowing') AND `unit` = '$unit';";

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


function timeElapsedmid($sowingDate)
{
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

            <div class="col-lg-12 col-12">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b style="color: #3a3f44;">Production </b>
                        </h4>


                        <?php

                        // Query to count statuses
                        $DashboardCount = "SELECT  SUM(CASE WHEN lot_status = 'sowing' THEN 1 ELSE 0 END) AS sowing_count,
                                        SUM(CASE WHEN lot_status = 'germinated' THEN 1 ELSE 0 END) AS germinated_count
                                        FROM lot_sg";
                        $result_DashboardCount = $conn->query($DashboardCount);

                        $sowingCount = $germinatedCount = 0;

                        if ($result_DashboardCount->num_rows > 0) {
                            $row = $result_DashboardCount->fetch_assoc();
                            $sowingCount = $row['sowing_count'];
                            $germinatedCount = $row['germinated_count'];
                        }


                        ?>

                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">Sowing <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                    <td class="">Germinated <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo $sowingCount; ?></td>
                                    <td><?php echo $germinatedCount; ?></td>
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
            <div class="col-md-5">
                <!-- <div class="card">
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
                        echo "<tr><th>Variety Name</th><th>Total Order Qty</th></tr>";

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
                </div> -->
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Sowing Activity</h5>
                            </div>
                            <div>
                            <a href="orders.php" class="btn btn-sm btn-primary">View All <span class="fa fa-arrow-right"></span> </a>
                         
                            </div>
                        </div>
                    </div>
                    <?php
                    // SQL query to retrieve item names and their total quantities for orders with 'New Order' status
                    // echo   $itemsql = "SELECT im.item_name, 
                    //                     SUM(oi.quantity) AS total_quantity,
                    //                     SUM(oi.quantity) * 1.15 AS total_quantity_with_15_percent
                    //                     FROM orders o 
                    //                     INNER JOIN order_items oi ON o.order_id = oi.order_id 
                    //                     JOIN items_master im ON oi.item_name = im.item_name 
                    //                     JOIN items_categories ic ON im.category_id = ic.category_id 
                    //                     JOIN items_variations iv ON im.variation_id = iv.variation_id 
                    //                     WHERE o.order_status = 'New Order' 
                    //                     AND CURRENT_DATE() >= STR_TO_DATE(o.sowing_date, '%Y-%m-%d')
                    //                     GROUP BY im.item_name
                    //                     ORDER BY total_quantity DESC;";

                    $itemsql = "SELECT 
    oi.item_name, 
    im.item_code,
    oi.Price, 
    oi.item_id AS item_id, 
    o.order_date, 
    o.delivery_date, 
    o.sowing_date, 
    o.created_date,
    o.customer_name,
    GROUP_CONCAT(DISTINCT oi.order_id ORDER BY oi.order_id) AS order_ids,
    GROUP_CONCAT(DISTINCT CASE 
                                WHEN o.customer_name LIKE '%Buffer Order%' THEN oi.order_id 
                                ELSE NULL 
                            END ORDER BY oi.order_id) AS buffer_order_ids,
    SUM(oi.quantity) AS total_quantity,
    SUM(
        CASE 
            WHEN o.customer_name NOT LIKE '%Buffer Order%' THEN oi.quantity * 1.15
            ELSE oi.quantity
        END
    ) AS total_quantity_with_15_percent
FROM 
    orders o 
INNER JOIN 
    order_items oi ON o.order_id = oi.order_id 
JOIN 
    items_master im ON oi.item_id = im.item_id 
JOIN 
    items_categories ic ON im.category_id = ic.category_id 
JOIN 
    items_variations iv ON im.variation_id = iv.variation_id 
WHERE 
    o.order_status = 'New Order' 
    AND o.flag != 1 
    AND CURRENT_DATE() >= STR_TO_DATE(o.sowing_date, '%Y-%m-%d')
GROUP BY 
    oi.item_name
ORDER BY 
    total_quantity DESC;";

                    // $itemsql = "SELECT im.item_name, oi.Price, oi.item_id AS item_id, o.order_date, o.delivery_date, o.sowing_date, o.created_date,
                    //             GROUP_CONCAT(DISTINCT oi.order_id ORDER BY oi.order_id) AS order_ids,
                    //             GROUP_CONCAT(DISTINCT CASE 
                    //                                         WHEN o.customer_name LIKE '%Buffer Order%' THEN oi.order_id 
                    //                                         ELSE NULL 
                    //                                     END ORDER BY oi.order_id) AS buffer_order_ids,
                    //             SUM(oi.quantity) AS total_quantity,
                    //             SUM(oi.quantity) * 1.15 AS total_quantity_with_15_percent
                    //         FROM orders o 
                    //         INNER JOIN order_items oi ON o.order_id = oi.order_id 
                    //         JOIN items_master im ON oi.item_id = im.item_id 
                    //         JOIN items_categories ic ON im.category_id = ic.category_id 
                    //         JOIN items_variations iv ON im.variation_id = iv.variation_id 
                    //         WHERE o.order_status = 'New Order' AND o.flag != 1 
                    //         AND CURRENT_DATE() >= STR_TO_DATE(o.sowing_date, '%Y-%m-%d')
                    //         GROUP BY im.item_name
                    //         ORDER BY total_quantity DESC;";
                    //    $itemsql = "SELECT im.item_name, 
                    //                     SUM(oi.quantity) AS total_quantity,
                    //                     SUM(oi.quantity) * 1.15 AS total_quantity_with_15_percent
                    //                     FROM orders o 
                    //                     INNER JOIN order_items oi ON o.order_id = oi.order_id 
                    //                     JOIN items_master im ON oi.item_id = im.item_id 
                    //                     JOIN items_categories ic ON im.category_id = ic.category_id 
                    //                     JOIN items_variations iv ON im.variation_id = iv.variation_id 
                    //                     WHERE o.order_status = 'New Order' 
                    //                     AND CURRENT_DATE() >= STR_TO_DATE(o.sowing_date, '%Y-%m-%d')
                    //                     GROUP BY im.item_name
                    //                     ORDER BY total_quantity DESC;";
                    $srto = 1;
                    $totalOrderQty = 0; // Initialize total order quantity
                    $totalSowingQty = 0; // Initialize total sowing quantity
                    $itemsresult = $conn->query($itemsql);

                    // Check if there are rows returned from the query
                    if ($itemsresult->num_rows > 0) {
                        // Output table structure
                        echo "<table class='table table-sm table-bordered'>";
                        // echo "<tr><th class='text-center'>Sr.No</th>
                        //     <th style='text-align:center;'>Item Name <br><span style='font-size: 16px;font-weight:500;'>(ोाच जात)</span></th>
                        //     <th style='text-align:center'>Total Order Qty<br><span style='font-size: 16px;font-weight:500;'>(ऑर्ड रोपांची सं्या)</span></th><th style='text-align:center'>Total Sowing Qty<br><span style='font-size: 16px;font-weight:500;'>(ऑर्डर ी परण संखया)</span></th>
                        //     <th style='text-align:center'>Balance Seed Sowing Qty<br><span style='font-size: 16px;font-weight:500;'>(उरेले बी ेरणी )</span></th>
                        //     <th style='text-align:center'>Total Sowing Quantity<br><span style='font-size: 16px;font-weight:500;'>(ऑ्डर + रलेले ब पेरी )</span></th>
                        //     </tr>
                        //     ";
                        echo "
                            <tr>
                                <th class='text-center'>Sr.No</th>
                                <th style='text-align:center;'>Variety Name <br><span style='font-size: 16px;font-weight:500;'>(रोपांची जात)</span></th>
                                <th style='text-align:center'>Total Order Qty<br><span style='font-size: 16px;font-weight:500;'>(ऑर्डर ची संख्या)</span></th><th style='text-align:center'>Total Sowing Qty<br><span style='font-size: 16px;font-weight:500;'>(ऑर्डर पेरणी संख्या)</span></th>
                            </tr>
                        ";

                        // Output data rows
                        while ($itemsrow = $itemsresult->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td class='text-center'>" . $srto . "</td>";
                            echo "<td class='text-start'>" . $itemsrow['item_name'] . "</td>";
                            echo "<td class='text-center'>" . $itemsrow['total_quantity'] . "</td>";
                            echo "<td class='text-center'>" . round($itemsrow['total_quantity_with_15_percent']) . "</td>";
                            // echo "<td class='text-center'>" .  'p' . "</td>";
                            // echo "<td class='text-center'>" . 'p' . "</td>";
                            // Add button with data attributes for Buffer Order IDs



                            echo "</tr>";
                            // Increment totals
                            $totalOrderQty += $itemsrow['total_quantity'];
                            $totalSowingQty += round($itemsrow['total_quantity_with_15_percent']);


                            $srto++;
                        }
                        // Add the footer for totals
                        echo "<tfoot>
                    <tr>
                        <td colspan='2' class='text-right'><strong>Total:</strong></td>
                        <td class='text-center'><strong>" . $totalOrderQty . "</strong></td>
                        <td class='text-center'><strong>" . $totalSowingQty . "</strong></td> 
                    </tr>
                </tfoot>";
                        echo "</table>";
                    } else {
                        echo "<span class='text-center mb-2'>No results found</span>";
                    }
                    ?>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Germination Activity</h5>
                            </div>
                            <div>
                                <a href="sowing_germinating.php" class="btn btn-sm btn-primary">View All <span class="fa fa-arrow-right"></span> </a>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive ">
                        <table class="table table-sm nowrap" id="example1">
                            <thead>
                                <tr>
                                    <th># </th>
                                    <th>Variety Name</th>
                                    <th>Production Qty</th>
                                    <!-- <th>Tray Qty</th> -->
                                    <th>Sowing Date</th>
                                    <!-- <th>Delivery</th> -->
                                    <th>Lot No</th>

                                    <!-- <th>Packets Qty</th>
                                        <th>Tray Size</th> -->
                                    <!-- <th>Lot Status</th>

                                    <th>Action</th> -->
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
                                                echo $croprow['category_name'] . ' ' . $croprow['item_name'];


                                                ?>
                                            </strong></td>




                                        <!-- <td><?php echo $row["packets_qty"]; ?></td> -->

                                        <!-- <td><?php echo $row["tray_item_id"]; ?></td> -->
                                        <td><strong><?php echo $row["total_production"]; ?></strong></td>
                                        <!-- <td><?php echo $row["tray_quantity_requested"]; ?></td>  -->
                                        <td><?php echo date('d-M-Y', strtotime($row["sowing_date"])); ?></td>
                                        <!-- <td> -->
                                        <?php
                                        $delivery_date = formatDateRange($row["delivery_date"]);



                                        // $timeElapsedname = timeElapsedmid($row['sowing_date']);

                                        // // Determine badge color based on time elapsed
                                        // if ($timeElapsedname >= 5 && $timeElapsedname <= 7) {
                                        //     $badgeColor = 'badge-warning'; // Yellow
                                        //     $timecolor = "orange";
                                        // } elseif ($timeElapsedname >= 8) {
                                        //     $badgeColor = 'badge-danger'; // Red
                                        //     $timecolor = "crimson";
                                        // } else {
                                        //     $badgeColor = 'badge-success-custom'; // Green (default)
                                        //     $timecolor = "#a8cf45";
                                        // }


                                        $timeElapsedname = timeElapsedmid($row['sowing_date']);

                                        // Determine text color based on time elapsed
                                        if ($timeElapsedname >= 5 && $timeElapsedname <= 7) {
                                            $timecolor = "orange";       // Corresponds to yellow badge
                                        } elseif ($timeElapsedname >= 8) {
                                            $timecolor = "crimson";      // Corresponds to red badge
                                        } else {
                                            $timecolor = "#a8cf45";      // Corresponds to green badge
                                        }

                                        ?>
                                        <!-- </td> -->
                                        <td>
                                            <span class="badge badge-dark">
                                                <?php echo $row["lot_no"]; ?>
                                            </span>
                                            (
                                            <span style="color: <?php echo $timecolor; ?>; font-weight: bold;">
                                                <?php $timeElapsed = timeElapsed($row['sowing_date']);
                                                echo $timeElapsed; ?>
                                            </span>
                                            <span style="color: <?php echo $timeElapsedname >= 5 ? ($timeElapsedname >= 8 ? 'crimson' : 'orange') : '#a8cf45'; ?>; font-weight: bold;">
                                                <?php echo $row["lot_status"] === 'Sowing' ? 'Under Germination' : $row["lot_status"]; ?>
                                            </span>
                                            )
                                        </td>

                                        <!-- <td data-lot-sg-id="<?php echo $row['lot_sg_id']; ?>">
                                            <select class="form-control sowing_lot_status" name="lot_status" id="sowing_lot_status">
                                                <option value="" selected disabled> Select</option>
                                                <option value="Sowing" <?php echo ($row['lot_status'] == 'Sowing') ? 'selected' : ''; ?>>Under Germination</option>
                                                <option value="Germinated" <?php echo ($row['lot_status'] == 'Germinated') ? 'selected' : ''; ?>> Germinated</option>
                                                 <option value="Done" <?php echo ($row['lot_status'] == 'Done') ? 'selected' : ''; ?>> Done</option> -->
                                        <!-- </select>
                                        </td>  -->

                                        <!-- <td>
                                            <a class="btn btn-primary btn-sm rounded-pill batch_details" href="#" data-toggle="modal" data-target="#sowingModal" data-sowingid="<?= $row['lot_sg_id'] ?>" data-toggle="tooltip" data-placement="top" title="Show">
                                                <i class="fa fa-eye fs-18"></i>
                                            </a>
                                            <?php if ($row["lot_status"] === "Sowing") : ?>
                                                <a class="btn btn-secondary btn-sm rounded-pill" href="edit_sowing.php?id=<?php echo $row['lot_sg_id']; ?>" data-toggle="tooltip" data-placement="top" title="Add Workers">
                                                    <i class="fa fa-user-group fs-18"></i>
                                                </a>
                                            <?php endif; ?> -->
                                        <!-- <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#" data-id="<?php echo $row['lot_sg_id']; ?>" data-toggle="tooltip" data-placement="top" title="Delete">
                                                    <i class="fa fa-trash fs-18"></i>
                                                </a> -->
                                        <!-- </td> -->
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