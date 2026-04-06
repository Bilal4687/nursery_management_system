<style>
    .dashboard-card-table th,
    .dashboard-card-table td {
        border: none;
        padding: 0 !important;
        /* You can adjust the border properties as needed */
    }
</style>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-md-6">
                        <div class="curve-card small-box base-bg-color">
                            <div class="inner">
                                <h4 class=""><b style="color: #3a3f44;">Production </b> </h4>

                                <?php
                                // Check if the user_id is set in the session
                                if (isset($_SESSION['user_id'])) {
                                    $user_id = $_SESSION['user_id'];

                                    // SQL query to get counts for each status with supervisor_gcs_id filter
                                    $sql = "SELECT 
                                            SUM(CASE WHEN lg.lot_status = 'Growing In Progress' THEN 1 ELSE 0 END) AS growing_in_progress_count,
                                            SUM(CASE WHEN lg.lot_status = 'Growing Done' AND lg.tray_qty_temp != 0 THEN 1 ELSE 0 END) AS growing_done_count
                                        FROM lot_gcs lg
                                        WHERE lg.supervisor_gcs_id = '$user_id'";  // Filtering based on supervisor_gcs_id

                                    // Execute the query
                                    $result = $conn->query($sql);

                                    // Check if the query was successful
                                    if ($result) {
                                        // Fetch the counts
                                        $row = $result->fetch_assoc();
                                        $growing_in_progress_count = $row['growing_in_progress_count'];
                                        $growing_done_count = $row['growing_done_count'];

                                        // Second query for sorting_in_progress_count with supervisor_gcs_id filter
                                        $sql2 = "SELECT 
                                            SUM(CASE WHEN lot_status = 'Sorting In Progress' THEN 1 ELSE 0 END) AS sorting_in_progress_count
                                        FROM lot_sorting
                                        WHERE supervisor_gcs_id = '$user_id'";  // Filtering based on supervisor_gcs_id

                                        $result2 = $conn->query($sql2);

                                        if ($result2) {
                                            $row2 = $result2->fetch_assoc();
                                            $sorting_in_progress_count = $row2['sorting_in_progress_count'];
                                        } else {
                                            $sorting_in_progress_count = 0;
                                        }
                                    } else {
                                        // Handle the case where the query failed
                                        $growing_in_progress_count = 0;
                                        $growing_done_count = 0;
                                    }
                                } else {
                                    // Handle the case where user_id is not set in session (e.g., user not logged in)
                                    echo "User is not logged in.";
                                    exit;
                                }
                                ?>

                                <table class="table dashboard-card-table table-sm table text-center">
                                    <thead>
                                        <tr>
                                            <td class=""><a href="growing_caring.php" style="color: black">Growing In Progress</a> <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                            <td class=""><a href="growing_caring.php" style="color: black">Growing Done</a> <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                            <td class=""><a href="sorting.php" style="color: black">Sorting In Progress</a><i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?php echo $growing_in_progress_count; ?></td>
                                            <td><?php echo $growing_done_count ?></td>
                                            <td><?php echo $sorting_in_progress_count; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="icon">
                                <i class="fa-solid fa-industry"></i>

                            </div>
                            <a href="growing_caring.php" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="curve-card small-box base-bg-color">
                            <div class="inner">
                                <h4 class=""><b style="color: #3a3f44;">Orders </b>
                                </h4>
                                <?php
                                // Include your database configuration file
                                // require_once '../../../';

                                // Query to get counts for each status
                                $sql = "SELECT 
                                            SUM(CASE WHEN order_status = 'New Order' THEN 1 ELSE 0 END) AS new_order_count,
                                            SUM(CASE WHEN order_status = 'Processing-G&C' THEN 1 ELSE 0 END) AS processing_gc_count,
                                            SUM(CASE WHEN order_status = 'Dispatched' THEN 1 ELSE 0 END) AS dispatched_count,
                                            SUM(CASE WHEN order_status = 'Delivered' THEN 1 ELSE 0 END) AS delivered_count
                                        FROM orders;";

                                // Execute the query
                                $result = $conn->query($sql);

                                // Check if the query was successful
                                if ($result) {
                                    // Fetch the counts
                                    $row = $result->fetch_assoc();
                                    $new_order_count = $row['new_order_count'];
                                    $processing_gc_count = $row['processing_gc_count'];
                                    $dispatched_count = $row['dispatched_count'];
                                    $delivered_count = $row['delivered_count'];

                                    // $sorting_in_progress_count = $row['sorting_in_progress_count'];
                                } else {
                                    // Handle the case where the query failed
                                    $new_order_count = 0;
                                    $processing_gc_count = 0;
                                    $dispatched_count = 0;
                                    $delivered_count = 0;
                                }
                                ?>

                                <table class="table dashboard-card-table table-sm table text-center">
                                    <thead>
                                        <tr>
                                            <td class="">New Orders <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                            <td class="">Processing-G&C <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                            <td class="">Dispatched <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                            <td class="">Delivered</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><?php echo $new_order_count; ?></td>
                                            <td><?php echo $processing_gc_count; ?></td>
                                            <td><?php echo $dispatched_count; ?></td>
                                            <td><?php echo $delivered_count; ?></td>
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
                </div>
            </div>
        </div>
        <div class="row">

            <div class="col-lg-12 col-6">

                <div class="container-fluid">
                    <div class="row">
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
                                <div class="card-body table-responsive">
                                    <table class="table table-hover nowrap" id="example1">
                                        <thead>
                                            <tr>
                                                <th>sr no</th>
                                                <th>Sowing Date</th>
                                                <th>Lot No</th>
                                                <th>Category</th>
                                                <th>Variety Name</th>
                                                <th>Unit</th>
                                                <th>Tray Size</th>
                                                <th>Tray Qty</th>
                                                <th>Total Production </th>
                                                <th>Lot Status</th>
                                                <!-- <th>Action</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Fetch data from the lot_sg table
                                            $query = "SELECT sg.lot_sg_id, sg.sowing_date, sg.lot_no, sg.tray_item_id, sg.tray_quantity_requested, sg.lot_status, sg.total_production,
                                            im.item_name, im.category_id, im.variation_id, 
                                            ic.category_name,
                                            im2.item_name as tray_name,
                                            iv.variation_type, iv.variation_value
                                    FROM lot_sg sg
                                    JOIN items_master im ON sg.item_id = im.item_id
                                    JOIN items_categories ic ON im.category_id = ic.category_id
                                    JOIN items_variations iv ON im.variation_id = iv.variation_id
                                    JOIN items_master im2 ON sg.tray_item_id = im2.item_id 
                                    LEFT JOIN lot_gcs lg ON sg.lot_sg_id = lg.lot_sg_id
                                    WHERE sg.lot_status = 'Germinated' AND lg.lot_sg_id IS NULL ORDER BY sg.lot_sg_id DESC";
                                            $result = mysqli_query($conn, $query);

                                            if (mysqli_num_rows($result) > 0) {
                                                $count = 1; // Counter for row numbers







                                                // Output data of each row
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $formatted_sowing_date = date('d-M-Y', strtotime($row['sowing_date']));
                                                    $row['sowing_date'] = $formatted_sowing_date;
                                                    echo "<tr>";
                                                    echo "<td>" . $row["lot_sg_id"] . "</td>";
                                                    echo "<td>" . $row["sowing_date"] . "</td>";
                                                    echo "<td><span class='badge badge-secondary'>" . $row["lot_no"] . "</span></td>";
                                                     echo "<td>" . $row["category_name"] . "</td>";
                                                    echo "<td>" . $row["item_name"] . "</td>";
                                                    echo "<td>" . $row["variation_value"] . ' ' . $row["variation_type"] . "</td>";
                                                    echo "<td>" . $row["tray_name"] . "</td>";
                                                    echo "<td><strong>" . $row["tray_quantity_requested"] . "</strong></td>";
                                                    echo "<td><strong>" . $row["total_production"] . "</strong></td>";
                                                    echo "<td><span class='badge' style='background-color : #a8cf45; color : #fff'>" . $row["lot_status"] . "</strong></span></td>";

                                                    echo "<td>";
                                                    // Check if lot_sg_id exists in lot_gcs table
                                                    $lot_sg_id = $row["lot_sg_id"];

                                                    $check_query = "SELECT * FROM lot_gcs WHERE lot_sg_id = $lot_sg_id";
                                                    $check_result = mysqli_query($conn, $check_query);
                                                    // if (mysqli_num_rows($check_result) > 0) {
                                                    //     // If lot_sg_id exists in lot_gcs table, disable pencil icon
                                                    //     echo "<a class='btn btn-info btn-sm rounded-pill move-for-growing' 
                                                    //             data-toggle='modal' 
                                                    //             data-target='#infoModal' 
                                                    //             title='This lot is already moved for growing and caring'>
                                                    //                 <i class='fa fa-pencil fs-18'></i>
                                                    //         </a>";
                                                    // } else {
                                                    //     // If lot_sg_id doesn't exist in lot_gcs table, enable pencil icon
                                                    //     echo "<a class='btn btn-info btn-sm rounded-pill move-for-growing' data-toggle='modal' data-target='#move_for_growing' data-id-for-moving='" . $row['lot_sg_id'] . "' data-toggle='tooltip' data-placement='top' title='Edit'>
                                                    //     <i class='fa fa-pencil fs-18'></i>
                                                    // </a>";
                                                    // }
                                                    echo "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td class='text-center' colspan='10'>No Record found</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <hr>
                                    <p class="text-center mb-0">
                                        <a href="germinated.php" class="text-dark"><strong>View All</strong></a>
                                    </p>

                                </div>
                                <!-- /.card-body -->
                            </div>
                        </div>
                    </div>
                </div>

            </div>


            <!-- <div class="col-lg-4 col-6">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b>Orders</b></h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">New Order</td>
                                    <td class="">In-Progress</td>
                                    <td class="">Completed</td>

                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>




                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart"></i>

                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div> -->

            <!-- <div class="col-lg-4 col-6">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b style="color: #3a3f44;">Dispatch </b>
                        </h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">Pending</td>
                                    <td class="">Dispatched</td>


                                    </td>


                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>0</td>
                                    <td>0</td>




                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="icon">
                        <i class="fa-solid fa-box-open"></i>

                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div> -->
            <!-- <div class="col-lg-4 col-6">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b style="color: #3a3f44;">Deliver </b>
                        </h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">Pending</td>
                                    <td class="">Delivered</td>


                                    </td>


                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>0</td>
                                    <td>0</td>




                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="icon">
                        <i class="fas fa-shipping-fast"></i>

                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-6">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b style="color: #3a3f44;">Billing</b>
                        </h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">Total</td>
                                    <td class="">UnBilled</td>
                                    <td class="">Billed
                                    </td>


                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>222</td>
                                    <td>219</td>
                                    <td>3</td>



                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="icon">
                        <i class=" fas fa-file-invoice"></i>

                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>



            <div class="col-lg-4 col-6">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b style="color: #3a3f44;">Collection </b>
                        </h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">Pending</td>
                                    <td class="">Received</td>
                                    <td class="">ByBank
                                    <td class="">ByCash
                                    </td>


                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>



                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="icon">
                        <i class="fa-solid fa-indian-rupee-sign"></i>

                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>




            <div class="col-lg-4 col-6">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b style="color: #3a3f44;">Store </b>
                        </h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class=""><br> </td>
                                    <td class=""> </td>


                                    </td>


                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><br></td>
                                    <td></td>




                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="icon">
                        <i class="fa-solid fa-cubes"></i>

                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div> -->





            <!-- 
            <div class="col-lg-3 col-6">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h3>50</h3>
                        <p>Dispatch & Deliver Orders
                        </p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div> -->

            <!-- <div class="col-md-8 offset-md-2 mt-3">
                <form action="simple-results.html">
                    <h2 class="text-center">Check Status</h2>
                    <div class="input-group">
                        <input type="search" class="form-control form-control-lg" placeholder="Type Batch No/Lot No , Order No ,Customer Name">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-lg btn-default">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div> -->

        </div>
        <!-- /.row -->





    </div>
    <!--/. container-fluid -->
</section>
<!-- /.content -->