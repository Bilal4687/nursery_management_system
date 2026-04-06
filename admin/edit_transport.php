<?php
$current_page = "Transportation";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Retrieve the lot_sg_id ID from the AJAX request
$transport_id = $_GET['id'];

// Initialize an empty array to store results
$results = [];

// Query to retrieve data from your database
$sql = "SELECT t.transport_id, t.driver_name, t.vehicle_no, t.entry_reading, t.exit_reading, t.platform_no, t.delivery_charges, t.out_date,
o.order_id, o.customer_name, o.customer_address, o.customer_mobile, o.order_date, oi.item_id, im.item_name, ic.category_name, d.total_alloted_trays
FROM orders o
JOIN order_items oi ON o.order_id = oi.order_id
JOIN items_master im ON oi.item_id = im.item_id
JOIN items_categories ic ON im.category_id = ic.category_id
JOIN delivery d ON o.order_id = d.order_id
JOIN transports t ON o.order_id = t.order_id WHERE t.transport_id = $transport_id";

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


?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Transport</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Edit Transport</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- curve-card -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card curve-card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#tableList" data-toggle="tab"><i class="fa-solid fa-seedling"></i>
                                    </a></li>
                                <li class="nav-item"><a class="nav-link" href="transport_list.php">Transport List</a>
                                </li>

                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <?php
                                // Assuming you have fetched data from the database and stored it in $results array
                                foreach ($results as $editrow) {
                                ?>

                                    <form action="actions/dd_officer/update_transport.php" method="post" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <!-- <div class="card-header curve-card">
                                                <h3 class="card-title"><img src="../assets/uploads/icons/Sowing.png" alt="Icon" width="50" height="50" class="mr-2"> Return form</h3>

                                            </div> -->
                                            <div class="row mt-2">




                                                <input type="hidden" class="form-control" name="transport_id" id="transport_id" value="<?php echo $transport_id; ?>" required>
                                                <input type="datetime" class="form-control" name="out_date" value="<?php echo $editrow['out_date']; ?>" hidden required>
                                                
                                                <div class="col-md-6">
                                                    <label for="">Order Details</label>
                                                    <h4><b><?php echo '('.$editrow['order_id'].') '.$editrow['customer_name']; ?></b></h4>
                                                    <h5><b><?php echo $editrow['customer_address']; ?></b></h5>
                                                    <h4><b><?php echo 'Mob no : '.$editrow['customer_mobile']; ?></b></h4>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Driver name</label>
                                                        <input type="text" class="form-control" name="driver_name" id="driver_name" value="<?php echo $editrow['driver_name']; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Vehicle no</label>
                                                        <input type="text" class="form-control" name="vehicle_no" id="vehicle_no" value="<?php echo $editrow['vehicle_no']; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Crop Details</label>
                                                        <?php
                                                    
                                                        echo '<h4> <b>' . $editrow['category_name'] . '-' . $editrow['item_name'].'</b></h4>';
                                                        ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Total Alloted Trays</label>

                                                        <input type="text" class="form-control" name="total_alloted_trays" id="total_alloted_trays" value="<?php echo $editrow['total_alloted_trays']; ?>" hidden required>
                                                        <h4><b><?php echo $editrow['total_alloted_trays']; ?> - Trays</b></h4>
                                                        
                                                    </div>
                                                </div>
                                                


                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Entry Reading</label>
                                                        <input type="number" class="form-control" name="entry_reading" id="entry_reading" value="<?php echo $editrow['entry_reading']; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Exit Reading</label>
                                                        <input type="number" class="form-control" name="exit_reading" id="exit_reading" value="<?php echo $editrow['exit_reading']; ?>" min="<?php echo $editrow['exit_reading']; ?>" required>
                                                    </div>
                                                </div>
                                                

                                                <div class="col-md-6"></div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Platform no</label>
                                                        <select class="form-control" name="platform_no" id="platform_no">
                                                            <option value="" selected disabled> Select</option>
                                                            <option value="Platform No 1" <?php echo ($editrow['platform_no'] == 'Platform No 1') ? 'selected' : ''; ?>> Platform No 1</option>
                                                            <option value="Platform No 2" <?php echo ($editrow['platform_no'] == 'Platform No 2') ? 'selected' : ''; ?>> Platform No 2</option>
                                                            <option value="Platform No 3" <?php echo ($editrow['platform_no'] == 'Platform No 3') ? 'selected' : ''; ?>> Platform No 3</option>
                                                            <option value="Platform No 4" <?php echo ($editrow['platform_no'] == 'Platform No 4') ? 'selected' : ''; ?>> Platform No 4</option>
                                                            <option value="Platform No 5" <?php echo ($editrow['platform_no'] == 'Platform No 5') ? 'selected' : ''; ?>> Platform No 5</option>
                                                            <option value="Platform No 6" <?php echo ($editrow['platform_no'] == 'Platform No 6') ? 'selected' : ''; ?>> Platform No 6</option>
                                                        </select>
                                                    </div>
                                                </div>

                                            
                                                



                                            </div>



                                        </div>
                                        <div class="card-footer text-center">
                                            <button onclick="history.back()" type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                                            <button type="submit" class="btn my-btn-primary-color curve-card" id="edittransportBtn">
                                                <span id="">Save Changes</span>

                                            </button>
                                        </div>

                                    </form>

                                <?php } ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>

<!-- <script src="ajax/fetch_category.js"></script>
<script src="ajax/fetch_seed_items.js"></script>
<script src="ajax/fetch_seed_packet_sizes.js"></script> -->


<script>
    //Date range picker
    $('#reservation').daterangepicker()
    // Get references to the order date and delivery date input fields
    var orderDateInput = document.querySelector('input[name="OrderDate"]');
    var deliveryDateInput = document.querySelector('input[name="DeliveryDate"]');
    var endDateError = document.getElementById('endDateError');

    // Add an event listener to the delivery date input field
    deliveryDateInput.addEventListener('change', function() {
        // Get the selected order date and delivery date
        var orderDate = new Date(orderDateInput.value);
        var deliveryDate = new Date(deliveryDateInput.value);

        // Check if the delivery date is greater than the order date
        if (deliveryDate < orderDate) {
            // Display an error message
            endDateError.textContent = "Delivery date cannot be earlier than the order date!";
            deliveryDateInput.value = ""; // Clear the delivery date input field
        } else {
            // Clear the error message
            endDateError.textContent = "";
        }
    });
</script>



<script>
    // JavaScript code to handle change event of the return_status dropdown
    document.getElementById('return_status').addEventListener('change', function() {
        var returnStatus = this.value;
        if (returnStatus === '1') { // If "Yes All Used" is selected
            // Set tray_returned and item_returned to 0
            document.getElementById('tray_returned').value = '0';
            document.getElementById('item_returned').value = '0';
            // Set return_status to 1
            document.getElementById('return_status').value = '1';
            // Disable input fields
            document.getElementById('tray_returned').setAttribute('readonly', true);
            document.getElementById('item_returned').setAttribute('readonly', true);
        } else if (returnStatus === '0') { // If "No All Used" is selected
            // Enable input fields
            document.getElementById('tray_returned').removeAttribute('readonly');
            document.getElementById('item_returned').removeAttribute('readonly');
        }
    });
</script>