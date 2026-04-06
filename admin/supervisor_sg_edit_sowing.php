<?php
$current_page = "Supervisor SG Sowing & Germinating";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');

// Retrieve the lot_sg_id ID from the AJAX request
$lot_sg_id = $_GET['id'];

// Initialize an empty array to store results
$results = [];

// Query to retrieve data from your database
$sql = "SELECT
lot_sg.*,
im.item_name AS tray_name,
ic.category_name,
iv.variation_id,
iv.variation_value,
iv.variation_type
FROM
lot_sg
JOIN
items_master im ON lot_sg.tray_item_id = im.item_id
JOIN
items_categories ic ON im.category_id = ic.category_id
JOIN
items_variations iv ON im.variation_id = iv.variation_id
WHERE
lot_sg.lot_sg_id = $lot_sg_id";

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
                    <h1 class="m-0">Edit Sowing & Germinating</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Edit Sowing & Germinating</li>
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
                                <li class="nav-item"><a class="nav-link" href="sowing_germinating.php">Sowing & Germinating List</a>
                                </li>

                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <?php

                                $lot_no = null;
                                $lot_status = null;
                                // Assuming you have fetched data from the database and stored it in $results array
                                foreach ($results as $editrow) {
                                ?>

                                    <form action="actions/supervisor_sg/update_sowings.php" method="post" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <div class="card-header curve-card">
                                                <h3 class="card-title"><img src="../assets/uploads/icons/Sowing.png" alt="Icon" width="50" height="50" class="mr-2"> Production Details</h3>

                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="">Lot No</label>
                                                        <input type="hidden" class="form-control" name="lot_sg_id" id="lot_sg_id" value="<?php echo $lot_sg_id; ?>" required>
                                                        <input type="hidden" class="form-control" name="lot_no" id="lot_no" value="<?php echo $editrow['lot_no']; ?>" required>
                                                        <h3><b><?php echo $editrow['lot_no']; ?></b> <span class="badge badge-secondary"><?php echo $editrow['lot_status']; ?></span>
                                                            <span class="badge badge-warning"><?php $timeElapsed = timeElapsed($editrow['sowing_date']);
                                                                                                echo $timeElapsed; ?></span>
                                                        </h3>


                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-5">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Variety Name</label>
                                                        <?php
                                                        // Assuming $editrow['item_id'] holds the value of item_id
                                                        $item_id = $editrow['item_id'];

                                                        // Query to fetch data from the database
                                                        $cropquery = "SELECT im.item_name, ic.category_name, iv.variation_value,iv.variation_type
                                                                        FROM items_master im
                                                                        JOIN items_categories ic ON im.category_id = ic.category_id
                                                                        JOIN items_variations iv ON im.variation_id = iv.variation_id
                                                                        WHERE im.item_id = $item_id";

                                                        $cropresult = mysqli_query($conn, $cropquery);
                                                        $croprow = mysqli_fetch_assoc($cropresult);

                                                        // Output the fetched data within the input field
                                                        echo '<input type="text" class="form-control" name="item_id" id="item_id" value="' . $item_id . '" hidden required>';
                                                        echo '<input type="text" class="form-control" name="category_name" id="category_name" value="' . $croprow['category_name'] . '" hidden required>';
                                                        echo '<input type="text" class="form-control" name="item_name" id="item_name" value="' . $croprow['item_name'] . '" hidden required>';
                                                        echo '<input type="text" class="form-control" name="variation_value" id="variation_value" value="' . $croprow['variation_value'] . '" hidden required>';
                                                        echo '<h4> <b>' . $croprow['category_name'] . ' - ' . $croprow['item_name'] . '</b></h4>';
                                                        ?>
                                                    </div>
                                                </div>




                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Packets Qty</label>
                                                        <input type="number" class="form-control" name="packets_qty" id="packets_qty" value="<?php echo $editrow['packets_qty']; ?>" hidden required>
                                                        <h4><?php echo $editrow['packets_qty']; ?></h4>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <label for="">Trey Cup Size</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" name="tray_item_id" id="tray_item_id" value="<?php echo $editrow['tray_item_id']; ?>" hidden required>
                                                        <h4><?php echo $editrow['tray_name']; ?></h4>

                                                    </div>
                                                </div>


                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Trey Qty</label>
                                                        <input type="number" class="form-control" name="tray_quantity_requested" id="TreyQty" value="<?php echo $editrow['tray_quantity_requested']; ?>" hidden required>
                                                        <h4><?php echo $editrow['tray_quantity_requested']; ?></h4>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Production Qty</label>
                                                        <input type="number" class="form-control" name="total_production" id="ProducationQty" value="<?php echo $editrow['total_production']; ?>" hidden required>
                                                        <h4><strong><?php echo $editrow['total_production']; ?></strong></h4>
                                                    </div>
                                                </div>


                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Sowing Date</label>
                                                        <input type="date" class="form-control" name="sowing_date" value="<?php echo $editrow['sowing_date']; ?>" hidden required>
                                                        <h4><?php echo $editrow['sowing_date']; ?></h4>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="lot_status">Lot Status</label>
                                                        <input type="text" class="form-control" name="lot_status" id="lot_status" value="<?php echo $editrow['lot_status']; ?>" hidden required>
                                                        <h4><b><?php echo $editrow['lot_status']; ?></b></h4>
                                                        <!-- <select name="lot_status" id="lot_status" class="custom-select" readonly>
                                                            <option value="" disabled>Select Lot Status</option>
                                                            <option value="Sowing" <?php if ($editrow['lot_status'] == "Sowing") echo "selected"; ?>>Sowing</option>
                                                            <option value="Germinating" <?php if ($editrow['lot_status'] == "Germinating") echo "selected"; ?>>Germinating</option>
                                                            <option value="Germinated" <?php if ($editrow['lot_status'] == "Germinated") echo "selected"; ?>>Germinated</option>
                                                            <option value="Done" <?php if ($editrow['lot_status'] == "Done") echo "selected"; ?>>Done</option>

                                                        </select> -->
                                                    </div>

                                                </div>

                                                <!-- <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Delivery Date:</label> -->


                                                <!-- <h4><b> -->
                                                <?php
                                                // $delivery_date = formatDateRange($editrow['delivery_date']);
                                                //  echo $delivery_date; 
                                                ?>
                                                <!-- </b></h4> -->
                                                <!-- <input type="text" class="form-control float-right" name="delivery_date" id="reservation" value="<?php echo $editrow['delivery_date']; ?>" readonly> -->

                                                <!-- </div>

                                                </div> -->

                                                <!-- <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="returns_seed_packets_qty">Returns Seed Packets Qty</label>
                                                       <input type="number" class="form-control" name="returns_seed_packets_qty" id="returns_seed_packets_qty">
                                                    </div>

                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="returns_trey_qty">Returns Trey Qty</label>
                                                       <input type="number" class="form-control" name="returns_trey_qty" id="returns_trey_qty">
                                                    </div>

                                                </div> -->
                                                <div class="col-md-8">
                                                    <?php
                                                    if ($editrow['lot_status'] != 'Germinated' && $editrow['lot_status'] != 'Done') {
                                                        // echo '<button type="button" data-toggle="tooltip" data-placement="top" title="Add New Order" class="btn btn-md add-button add-project-btn curve-card"><i class="fa fa-plus" aria-hidden="true"></i> Add Worker</button>';
                                                    ?>
                                                        <!-- <form action="actions/save_worker.php" method="post" enctype="multipart/form-data" > -->

                                                        <label for="worker_name">Worker's Name</label>
                                                        <div class="d-flex align-items-center">
                                                            <input type="text" class="form-control" name="lot_no" id="lot_no" value="<?php echo $editrow['lot_no']; ?>" hidden required>
                                                            <input type="text" class="form-control" name="lot_sg_id" id="lot_sg_id" value="<?php echo $lot_sg_id; ?>" hidden required>
                                                            <input type="text" class="form-control" name="lot_status" id="lot_status" value="<?php echo $editrow['lot_status']; ?>" hidden required>
                                                            <input type="text" class="form-control" name="working_date" id="working_date" value="<?php echo date('d-M-Y'); ?>" hidden required>
                                                            <?php

                                                            // Query to fetch worker names from workers table
                                                            $fetch_worker = "SELECT id, name FROM workers";
                                                            $result = $conn->query($fetch_worker);

                                                            // Close connection
                                                            $conn->close();

                                                            ?>
                                                            <!-- Worker Name Dropdown -->
                                                            <select name="worker_name" id="worker_name" class="form-control select2 mr-2" required>
                                                                <option value="">Select Worker</option>
                                                                <?php
                                                                // Check if the query fetched any data
                                                                if ($result->num_rows > 0) {
                                                                    // Output each worker as an option in the dropdown
                                                                    while ($row = $result->fetch_assoc()) {
                                                                        echo "<option value='" . $row['name'] . "'>" . htmlspecialchars($row['name']) . "</option>";
                                                                    }
                                                                } else {
                                                                    echo "<option value=''>No workers available</option>";
                                                                }
                                                                ?>
                                                            </select>

                                                            <!-- Working Hour Dropdown -->
                                                            <select name="working_hr" id="working_hr" class="form-control select2 mr-2">
                                                                <option value="Full Day">Full Day</option>
                                                                <option value="Half Day">Half Day</option>
                                                            </select>

                                                            <div class="w-100">
                                                                <button type="button" id="addworker" class="btn btn-primary btn-sm ml-2">Add Worker</button>
                                                                <button
                                                                    type="button"
                                                                    id="workerManagement"
                                                                    class="btn btn-primary btn-sm ml-2"
                                                                    onclick="window.location.href='./worker_management.php'">
                                                                    Worker Management
                                                                </button>
                                                                <!-- <a href="./worker_management.php"></a> -->
                                                            </div>
                                                        </div>
                                                        <!-- 
                                                        </form> -->
                                                    <?php
                                                    }
                                                    ?>


                                                </div>
                                                <div class="col-sm-12">
                                                    <hr>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table class="table" id="test_table">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Name</th>
                                                                    <th>Purpose</th>
                                                                    <th>Working Date</th>
                                                                    <th>Working Hour</th>
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="workerTableBody">
                                                                <!-- Worker rows will be dynamically added here -->
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                </div>

                                            </div>






                                        </div>
                                        <div class="card-footer text-center">
                                            <button onclick="history.back()" type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                                            <button type="submit" class="btn my-btn-primary-color curve-card" id="editMemberBtn">
                                                <span id="">Save Changes</span>

                                            </button>
                                        </div>

                                    </form>

                                    <!-- <div class="card-header curve-card mb-2">
                                        <div class="row justify-content-start">
                                            <div class="col-md-3">
                                                <h3 class="card-title"><img src="../assets/uploads/icons/labour.png" alt="Icon" width="50" height="50" class="mr-2"> Labour Details</h3>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="table-responsive">
                                            <table class="table" id="example1">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Name</th>
                                                        <th>Purpose</th>
                                                        <th>Working Date</th>
                                                        <th>Working Hour</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody> -->
                                    <?php
                                    // $w_no = 1;
                                    // // Query to fetch worker data
                                    // $workerquery = "SELECT * FROM lot_sg__worker WHERE lot_sg_id =$lot_sg_id";
                                    // $workerresult = mysqli_query($conn, $workerquery);

                                    // // Check if there are any workers
                                    // if (mysqli_num_rows($workerresult) > 0) {
                                    //     // Output data of each row
                                    //     while ($workerrow = mysqli_fetch_assoc($workerresult)) {
                                    ?>
                                    <!-- <tr>
                                                                <td><?php echo $w_no; ?></td>
                                                                <td><b><?php echo $workerrow['worker_name']; ?></b></td>
                                                                <td><b> <span class="badge badge-secondary"><?php echo "for " . $workerrow['lot_status']; ?></span></b></td>
                                                                <td><?php echo $workerrow['working_date']; ?></td>
                                                                <td><?php echo $workerrow['working_hr']; ?></td>
                                                                <td> -->
                                    <!-- Edit button -->
                                    <!-- <a href="edit_worker.php?id=<?php echo $workerrow['worker_id']; ?>" class="btn btn-primary">Edit</a> -->
                                    <!-- Delete button -->
                                    <!-- <a href="delete_worker.php?id=<?php echo $workerrow['worker_id']; ?>" class="btn btn-danger">Delete</a> -->
                                    <!-- </td>
                                                            </tr> -->
                                    <?php
                                    // $w_no++;
                                    //     }
                                    // } else {
                                    ?>
                                    <!-- <tr>
                                                            <td colspan="5">No workers found</td>
                                                        </tr> -->
                                    <?php
                                    // }

                                    // // Close the database connection
                                    // mysqli_close($conn);
                                    ?>
                                    <!-- </tbody>
                                            </table>
                                        </div>
                                    </div> -->

                                <?php
                                    $lot_no = $editrow['lot_no'];
                                    $lot_status = $editrow['lot_status'];
                                } ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>
<script src="ajax/supervisor_sg/update_status.js"></script>
<?php require('supervisor_sg_add_worker_modal.php');  ?>
<script src="ajax/supervisor_sg/manage_job.js"></script>
<script src="ajax/supervisor_sg/fetch_seed_items.js"></script>
<script src="ajax/supervisor_sg/fetch_seed_packet_sizes.js"></script>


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
    // Function to calculate Total Amount and Balance
    function calculateAmounts() {
        var plantsQty = parseFloat(document.getElementById('PlantsQty').value) || 0;
        var price = parseFloat(document.getElementById('Price').value) || 0;
        var advancePayment = parseFloat(document.getElementById('AdvancePayment').value) || 0;

        var totalAmount = plantsQty * price;
        var balance = totalAmount - advancePayment;

        // Display the calculated values
        document.getElementById('TotalAmount').value = totalAmount.toFixed(2);
        document.getElementById('Balance').value = balance.toFixed(2);
    }

    // Attach the function to input change events
    document.getElementById('PlantsQty').addEventListener('input', calculateAmounts);
    document.getElementById('Price').addEventListener('input', calculateAmounts);
    document.getElementById('AdvancePayment').addEventListener('input', calculateAmounts);
    // document.getElementById("workerManagement").onclick = function() {
    //     window.location.href = "workers.php";
    // };

    // Initial calculation when the page loads
    calculateAmounts();
</script>
<script>
    $(document).ready(function() {

        var lotSgId = $('#lot_sg_id').val();

        function fetchWorkers(lotSgId) {
            $.ajax({
                url: 'actions/supervisor_sg/fetch_workers.php?id=' + lotSgId, // URL to fetch worker records
                method: 'GET',
                success: function(response) {
                    $('#workerTableBody').html(response); // Update worker table with fetched records
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching worker records:', error);
                }
            });
        }

        // Call fetchWorkers initially to load worker records when the page loads
        fetchWorkers(lotSgId);

        $('#addworker').on('click', function() {
            var workerName = $('#worker_name').val().trim(); // Trim whitespace
            var workingHr = $('#working_hr').val();
            var lotNo = $('#lot_no').val();
            var lotSgId = $('#lot_sg_id').val();
            var lotStatus = $('#lot_status').val();
            var workingDate = $('#working_date').val();

            // Validate input fields
            if (workerName === '') {
                alert('Please enter worker name.');
                return; // Exit the function if validation fails
            }

            $.ajax({
                url: 'actions/supervisor_sg/save_worker.php',
                method: 'POST',
                data: {
                    worker_name: workerName,
                    working_hr: workingHr,
                    lot_no: lotNo,
                    lot_sg_id: lotSgId,
                    lot_status: lotStatus,
                    working_date: workingDate
                },
                success: function(response) {
                    console.log('Success response:', response);
                    try {
                        var responseData = JSON.parse(response); // Parse the response to JSON
                        if (responseData.status === 'success') {
                            // Clear worker input fields after successful addition
                            $('#worker_name').val('');
                            $('#working_hr').val('Full Day'); // Reset working hours to default if needed

                            // Append new worker row to the table
                            // var newRow = '<tr>' +
                            //     '<td>#</td>' +
                            //     '<td><b>' + workerName + '</b></td>' +
                            //     '<td><b> <span class="badge badge-secondary">' + lotStatus + '</span></b></td>' +
                            //     '<td>' + workingDate + '</td>' +
                            //     '<td>' + workingHr + '</td>' +
                            //     '<td>' +
                            //     '<a href="edit_worker.php?id='+ responseData.inserted_id +'" class="btn btn-primary">Edit</a>' +
                            //     '<a href="delete_worker.php?id='+ responseData.inserted_id +'" class="btn btn-danger">Delete</a>' +
                            //     '</td>' +
                            //     '</tr>';
                            // $('#workerTableBody').append(newRow);
                            fetchWorkers(lotSgId); // Refresh worker records after addition
                        } else {
                            console.error('Error adding worker:', responseData.message);
                            alert('Error adding worker: ' + responseData.message); // Display specific error message
                        }
                    } catch (error) {
                        console.error('Error parsing response:', error);
                        alert('Error adding worker. Please try again later.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Ajax error:', error);
                    alert('Error adding worker. Please try again later.');
                }
            });
        });
    });
</script>