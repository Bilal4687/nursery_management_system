<?php
$current_page = "Request";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Retrieve the lot_sg_id ID from the AJAX request
$lot_sg_id = $_GET['id'];

// Initialize an empty array to store results
$results = [];

// Query to retrieve data from your database
$sql = "SELECT * FROM request WHERE request_id = $request_id";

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
                    <h1 class="m-0">Request</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Request</li>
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
                                <li class="nav-item"><a class="nav-link" href="incart.php">Preparations List</a>
                                </li>

                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <?php
                                // Assuming you have fetched data from the database and stored it in $results array
                                foreach ($results as $editrow) {
                                ?>

                                    <form action="actions/update_incart.php" method="post" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <div class="card-header curve-card">
                                                <h3 class="card-title"><img src="../assets/uploads/icons/Sowing.png" alt="Icon" width="50" height="50" class="mr-2"> Stock officer approval form</h3>

                                            </div>
                                            <div class="row mt-2">

                                            <div class="col-md-6 ">
                                <div class="form-group">
                                    <label for="">Order Id</label>
                                    <input type="text" class="form-control" name="customer_order_id" id="customer_order_id" >
                                </div>
                            </div>
                            <div class="col-md-6 ">
                                <div class="form-group">
                                    <label for="">Target Production Qty</label>
                                    <input type="text" class="form-control" name="target_production" id="target_production">
                                </div>
                            </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="">Lot No</label>
                                                        <input type="hidden" class="form-control" name="lot_sg_id" id="lot_sg_id" value="<?php echo $lot_sg_id; ?>" required>
                                                        <input type="text" class="form-control" name="lot_no" id="lot_no" value="<?php echo $editrow['lot_no']; ?>" required>

                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <label> Seed</label>
                                                    <div class="input-group ">
                                                        <select id="seed_category" name="seed_id" class="select2 form-control" required>
                                                            <?php
                                                            // Your PHP code to fetch seed categories from the database
                                                            // SQL query to fetch seed categories
                                                            $seedsql = "SELECT category_id, category_name FROM items_categories WHERE parent_category_id = 1"; // Assuming the top-level category for seeds is 1

                                                            $seedresult = mysqli_query($conn, $seedsql);

                                                            // Check if any rows were returned
                                                            if (mysqli_num_rows($seedresult) > 0) {
                                                                // Loop through categories to generate options
                                                                while ($seedrow = mysqli_fetch_assoc($seedresult)) {
                                                                    $selected = ($editrow['seed_id'] == $seedrow['category_id']) ? 'selected' : '';
                                                                    echo "<option value=\"{$seedrow['category_id']}\" $selected>{$seedrow['category_name']}</option>";
                                                                }
                                                            } else {
                                                                echo "<option disabled>No seed categories found</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <label> Seed Variety</label>
                                                    <div class="input-group">
                                                        <select id="seed_item" name="seed_variety_id" class="select2 form-control" required>
                                                            <?php
                                                            // Your PHP code to fetch seed categories from the database
                                                            // SQL query to fetch seed categories
                                                            $itemsql = "SELECT item_id , item_name FROM items_master WHERE category_id = {$editrow['seed_id']}"; // Assuming the top-level category for seeds is 1

                                                            $itemresult = mysqli_query($conn, $itemsql);

                                                            // Check if any rows were returned
                                                            if (mysqli_num_rows($itemresult) > 0) {
                                                                // Loop through categories to generate options
                                                                while ($itemrow = mysqli_fetch_assoc($itemresult)) {
                                                                    $selected = ($editrow['seed_variety_id'] == $itemrow['item_id']) ? 'selected' : '';
                                                                    echo "<option value=\"{$itemrow['item_id']}\" $selected>{$itemrow['item_name']}</option>";
                                                                }
                                                            } else {
                                                                echo "<option disabled>No seed categories found</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <label> Seed Packets Size</label>
                                                    <div class="input-group">
                                                        <select id="seed_variation" name="packets_size" class="select2 form-control" required>
                                                            <!-- <option disabled selected>Select Seed Variety</option> -->
                                                            <?php
                                                            // Your PHP code to fetch seed categories from the database
                                                            // SQL query to fetch seed categories
                                                            $itemsql = "SELECT variation_id, variation_value FROM items_variations WHERE variation_id = {$editrow['packets_size']}"; // Assuming the top-level category for seeds is 1

                                                            $itemresult = mysqli_query($conn, $itemsql);

                                                            // Check if any rows were returned
                                                            if (mysqli_num_rows($itemresult) > 0) {
                                                                // Loop through categories to generate options
                                                                while ($itemrow = mysqli_fetch_assoc($itemresult)) {
                                                                    $selected = ($editrow['packets_size'] == $itemrow['item_id']) ? 'selected' : '';
                                                                    echo "<option value=\"{$itemrow['variation_id']}\" $selected>{$itemrow['variation_value']}</option>";
                                                                }
                                                            } else {
                                                                echo "<option disabled>No seed categories found</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>




                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Seed Packets Qty</label>
                                                        <input type="number" class="form-control" name="packets_qty" id="packets_qty" value="<?php echo $editrow['packets_qty']; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <label for="">Trey Cup Size</label>
                                                    <div class="input-group">
                                                        <select id="TreySize" name="tray_size" class="select2 form-control" required>
                                                            <option disabled>Select Size</option>
                                                            <option value="126 Big" <?php if ($editrow['tray_size'] == "126 Big") echo "selected"; ?>>126 Big</option>
                                                            <option value="126 Small" <?php if ($editrow['tray_size'] == "126 Small") echo "selected"; ?>>126 Small</option>
                                                            <option value="70 Cup" <?php if ($editrow['tray_size'] == "70 Cup") echo "selected"; ?>>70 Cup</option>
                                                            <option value="60 Cup" <?php if ($editrow['tray_size'] == "60 Cup") echo "selected"; ?>>60 Cup</option>
                                                            <option value="40 Cup" <?php if ($editrow['tray_size'] == "40 Cup") echo "selected"; ?>>40 Cup</option>
                                                            <option value="104 Cup" <?php if ($editrow['tray_size'] == "104 Cup") echo "selected"; ?>>104 Cup</option>
                                                            <option value="102 Cup" <?php if ($editrow['tray_size'] == "102 Cup") echo "selected"; ?>>102 Cup</option>
                                                            <option value="150 Cup" <?php if ($editrow['tray_size'] == "150 Cup") echo "selected"; ?>>150 Cup</option>
                                                            <option value="10 Cup" <?php if ($editrow['tray_size'] == "10 Cup") echo "selected"; ?>>10 Cup</option>
                                                        </select>
                                                    </div>
                                                </div>


                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Trey Qty</label>
                                                        <input type="number" class="form-control" name="tray_qty" id="TreyQty" value="<?php echo $editrow['tray_qty']; ?>" required>
                                                    </div>
                                                </div>



                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Sowing Date</label>
                                                        <input type="date" class="form-control" name="sowing_date" value="<?php echo $editrow['sowing_date']; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Production Qty</label>
                                                        <input type="number" class="form-control" name="total_production" id="ProducationQty" value="<?php echo $editrow['total_production']; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Delivery Date:</label>

                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">
                                                                    <i class="far fa-calendar-alt"></i>
                                                                </span>
                                                            </div>
                                                            <input type="text" class="form-control float-right" name="delivery_date" id="reservation" value="<?php echo $editrow['delivery_date']; ?>">
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="lot_status">Lot Status</label>
                                                        <select name="lot_status" id="lot_status" class="custom-select" readonly>
                                                            <option value="" disabled>Select Lot Status</option>
                                                            <option value="Sowing" <?php if ($editrow['lot_status'] == "Sowing") echo "selected"; ?>>Sowing</option>
                                                            <option value="Germinating" <?php if ($editrow['lot_status'] == "Germinating") echo "selected"; ?>>Germinating</option>
                                                            <option value="Done" <?php if ($editrow['lot_status'] == "Done") echo "selected"; ?>>Done</option>
                                                        </select>
                                                    </div>

                                                </div> -->

                                            </div>



                                        </div>
                                        <div class="card-footer text-center">
                                            <button onclick="history.back()" type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                                            <button type="submit" class="btn my-btn-primary-color curve-card" id="editMemberBtn">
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

<script src="ajax/fetch_seed_items.js"></script>
<script src="ajax/fetch_seed_packet_sizes.js"></script>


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

    // Initial calculation when the page loads
    calculateAmounts();
</script>