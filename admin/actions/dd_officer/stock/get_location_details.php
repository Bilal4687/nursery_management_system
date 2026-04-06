<?php
// Include your database connection file here
include '../../../../config/database.php';


// Check if lot_gcs_id is set in the GET request
if (isset($_GET['gcs_id'])) {
    // Sanitize the input to prevent SQL injection
    $gcs_id = mysqli_real_escape_string($conn, $_GET['gcs_id']);


    // Output the order details
?>
    <div class="row">
        <div class="col-md-12">
              <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class=""><span><i class="fa-solid fa-map-pin m-1"></i></span>Location Details</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="50" height="50" class="mr-2">
                                <!-- <span class="text-muted">icon.jpg</span> -->
                            </div>
                        </div>
                    </div>

                    <?php

                    // Query to fetch order and order item details from the database
                    $query = "SELECT gcsb.bed_no, gcs.lot_no 
FROM lot_gcs__beds gcsb 
left JOIN lot_gcs gcs ON gcsb.lot_gcs_id = gcs.lot_gcs_id
WHERE gcsb.lot_gcs_id = $gcs_id";

                    $result = mysqli_query($conn, $query);


                    if ($result && mysqli_num_rows($result) > 0) {
                        // Initialize an array to store bed numbers
                        $bed_numbers = [];

                        // Loop through the results and collect bed numbers
                        while ($row = mysqli_fetch_assoc($result)) {
                            $bed_numbers[] = $row['bed_no']; // Store each bed number in the array
                          $lot_no = $row['lot_no'];
                        }

                        // Join bed numbers with ' - ' if more than one
                        $bed_display = implode(' - ', $bed_numbers);
                    } else {
                        // Handle no data found
                        exit("No data found");
                    }

                    ?>

                    <div class="card-body">


                        <hr>
                        <div class="row">
                            <table class="table table-bordered">
                                <thead>

                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Beds :</td>
                                        <td><b><?php echo $bed_display; ?></b></td>
                                    </tr>
                                  <tr>
                                        <td>Lot no :</td>
                                        <td><b><?php echo $lot_no; ?></b></td>
                                    </tr>
                                </tbody>
                            </table>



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