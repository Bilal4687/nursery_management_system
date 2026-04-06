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



            <div class="col-lg-12 col-12">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b>Orders</b></h4>
                        <?php
                        // Execute the SQL query to get counts for each status
                        $query = "SELECT order_status, COUNT(*) AS status_count FROM orders GROUP BY order_status";
                        $result = mysqli_query($conn, $query);

                        // Initialize an associative array to store counts for each status
                        $statusCounts = array();

                        // Check if query executed successfully
                        if ($result) {
                            // Fetch rows and store counts in the associative array
                            while ($row = mysqli_fetch_assoc($result)) {
                                $statusCounts[$row['order_status']] = $row['status_count'];
                            }
                        } else {
                            // Handle error if query failed
                            echo "Error: " . mysqli_error($conn);
                        }

                        // Free result set
                        mysqli_free_result($result);

                        // Close connection
                        mysqli_close($conn);
                        
                        // After 14 / 11 Changes

                        // Calculate the Inprogress status 
                        // $processingSG = isset($statusCounts['Processing-S&G']) ? $statusCounts['Processing-S&G'] : 0;
                        // $processingGC = isset($statusCounts['Processing-G&C']) ? $statusCounts['Processing-G&C'] : 0;
                        // $inprogress = $processingSG + $processingGC;


                        ?>

                        <!-- Populate the table with the obtained counts -->
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">New Order</td>
                                    <!-- <td class="">Inprogress</td> Change the header to Inprogress -->
                                    <td class="">Processing-S&G</td>
                                    <td class="">Processing-G&C</td>
                                    <td class="">Dispatched</td>
                                    <td class="">Delivered</td>
                                    <td class="">Cancelled</td>
                                    <td class="">Completed</td>
                                    <!-- <td class="">Closed Orders</td> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- Output counts for each status -->
                                    <td><?php echo isset($statusCounts['New Order']) ? $statusCounts['New Order'] : 0; ?></td>
                                    <!--<td><?php echo $inprogress; ?></td>  Output the Inprogress count -->
                                    <td><?php echo isset($statusCounts['Processing-S&G']) ? $statusCounts['Processing-S&G'] : 0; ?></td>
                                    <td><?php echo isset($statusCounts['Processing-G&C']) ? $statusCounts['Processing-G&C'] : 0; ?></td>
                                    <td><?php echo isset($statusCounts['Dispatched']) ? $statusCounts['Dispatched'] : 0; ?></td>
                                    <td><?php echo isset($statusCounts['Delivered']) ? $statusCounts['Delivered'] : 0; ?></td>
                                    <td><?php echo isset($statusCounts['Cancelled']) ? $statusCounts['Cancelled'] : 0; ?></td>
                                    <td><?php echo isset($statusCounts['Completed']) ? $statusCounts['Completed'] : 0; ?></td>
                                    <!-- <td><?php echo isset($statusCounts['Order Closed']) ? $statusCounts['Order Closed'] : 0; ?></td> -->
                                </tr>
                            </tbody>
                        </table>


                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart"></i>

                    </div>
                    <a href="orders.php" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>



        </div>
        <!-- /.row -->





    </div>
    <!--/. container-fluid -->
</section>
<!-- /.content -->