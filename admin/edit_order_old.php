<?php
$current_page = "Orders";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');


// Retrieve the order_id ID from the AJAX request
$order_id = $_GET['id'];

// Initialize an empty array to store results
$results = [];

// Query to retrieve data from your database
$sql = "SELECT * FROM orders WHERE order_id = $order_id";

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
                    <h1 class="m-0">Orders</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Orders</li>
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
                                <li class="nav-item"><a class="nav-link active" href="#tableList" data-toggle="tab"><i class="fas fa-shopping-cart"></i>
                                    </a></li>
                                <li class="nav-item"><a class="nav-link" href="orders.php">Orders List</a>
                                </li>

                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">

                                <form action="actions/dd_officer/update_orders.php" method="post" enctype="multipart/form-data">

                                    <!-- <div class="card-header ">
                                        <h3 class="card-title text-center">

                                            <strong> Edit Orders:</strong>
                                        </h3>
                                    </div> -->
                                    <div class="card-body">

                                        <div class="modal-body">
                                            <?php

                                            $lot_no = null;
                                            $lot_status = null;
                                            // Assuming you have fetched data from the database and stored it in $results array
                                            foreach ($results as $editrow) {
                                            ?>
                                                <div class="row">


                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="">Customer Name</label>
                                                            <input type="text" class="form-control" name="name" id="name" value="<?php echo $editrow['customer_name']; ?>" hidden required>
                                                            <h4><strong><?php echo $editrow['customer_name']; ?></strong></h4>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label class="">Customer Mobile</label>
                                                            <input type="Mobile" class="form-control" name="mobile" value="<?php echo $editrow['customer_mobile']; ?>" hidden required>
                                                            <h4><strong><?php echo $editrow['customer_mobile']; ?></strong></h4>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                    <div class="form-group">
                                                            <label>Order Date (ऑर्डर दिनांक) :</label>
                                                            <textarea class="form-control" name="address" rows="2" placeholder="Enter ..." hidden><?php echo $editrow['order_date']; ?></textarea>
                                                            <h4><strong><?php echo $editrow['order_date']; ?></strong></h4>
                                                        </div>
                                                        <!-- <div class="form-group">
                                                            <label for="OrderStatus">Order Status</label>

                                                            <select name="OrderStatus" id="OrderStatus" class="custom-select">
                                                                <option value="" selected disabled>select the status</option>
                                                                <option value="Dispatched"> Dispatched</option>
                                                    <option value="Delivered"> Delivered</option>
                                                            </select>
                                                        </div> -->
                                                    </div>




                                                    <div class="col-sm-6">

                                                        <div class="form-group">
                                                            <label>Customer Address</label>
                                                            <textarea class="form-control" name="address" rows="2" placeholder="Enter ..." hidden><?php echo $editrow['customer_address']; ?></textarea>
                                                            <h4><strong><?php echo $editrow['customer_address']; ?></strong></h4>
                                                        </div>

                                                    </div>
                                                    <div class="col-sm-3">
                                                        <?php

                                                        // Assuming $editrow['item_id'] holds the value of item_id
                                                        // $item_id = $editrow['item_id'];

                                                        // Query to fetch data from the database
                                                        $cropquery = "SELECT oi.order_id, oi.item_id, oi.quantity, oi.Price, im.item_name, ic.category_name, iv.variation_id, iv.variation_value, iv.variation_type
                                                        FROM items_master im
                                                        JOIN order_items oi ON im.item_id = oi.item_id
                                                        JOIN items_categories ic ON im.category_id = ic.category_id
                                                        JOIN items_variations iv ON im.variation_id = iv.variation_id
                                                        WHERE oi.order_id = $order_id";

                                                        $cropresult = mysqli_query($conn, $cropquery);
                                                        $croprow = mysqli_fetch_assoc($cropresult);

                                                        echo '<input type="text" class="form-control" name="variation_value" id="variation_value" value="' . $croprow['variation_value'] . '" hidden required>';


                                                        ?>
                                                        <div class="form-group">
                                                            <label>Types of plants (रोपांचे प्रकार) :</label>
                                                            <textarea class="form-control" name="address" rows="2" placeholder="Enter ..." hidden><?php echo $croprow['category_name']; ?></textarea>
                                                            <h4><strong><?php echo $croprow['category_name']; ?></strong></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label>Plant Family (रोपांची जात) : </label>
                                                            <textarea class="form-control" name="address" rows="2" placeholder="Enter ..." hidden><?php echo $croprow['item_name']; ?></textarea>
                                                            <h4><strong><?php echo $croprow['item_name']; ?></strong></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                    <div class="form-group">
                                                            <label>Delivery Date (डिलिव्हरी दिनांक) :</label>
                                                            <textarea class="form-control" name="address" rows="2" placeholder="Enter ..." hidden><?php echo $editrow['order_date']; ?></textarea>
                                                            <h4><strong><?php echo $editrow['order_date']; ?></strong></h4>
                                                        </div>
                                                    
                                                    </div>
                                                    <div class="col-sm-3">
                                                    <div class="form-group">
                                                            <label>Price (मूल्य) :</label>
                                                            <input type="number" class="form-control" name="Price" value="<?php echo $croprow['Price']; ?>" hidden required>
                                                            <h4><strong><?php echo $croprow['Price']; ?></strong></h4>
                                                        </div>
                                                        
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label>Plants Quantity (रोपांची संख्या) :</label>
                                                            <textarea class="form-control" name="address" rows="2" placeholder="Enter ..." hidden><?php echo $croprow['quantity']; ?></textarea>
                                                            <h4><strong><?php echo $croprow['quantity']; ?></strong></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12"><hr></div>
                                                    
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label>Total Amount (एकूण रक्कम) :</label>
                                                            <input type="number" class="form-control" name="total_amount" value="<?php echo $editrow['total_amount']; ?>" hidden required>
                                                            <h4><strong><?php echo $editrow['total_amount']; ?></strong></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label>Advance Payment (ऍडव्हान्स) :</label>
                                                            <input type="number" class="form-control" value="<?php echo $editrow['advance_payment']; ?>" hidden required>
                                                            <h4><strong><?php echo $editrow['advance_payment']; ?></strong></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label>Balance (शिल्लक) :</label>
                                                            <input type="number" class="form-control" name="balance" value="<?php echo $editrow['balance']; ?>" hidden required>
                                                            <h4><strong><?php echo $editrow['balance']; ?></strong></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                    <div class="form-group">
                                                            <label>Total Alloted Tray (एकूण रोपांचे ट्रे) :</label>
                                                            <input type="number" class="form-control" id="total_alloted_trays" name="total_alloted_trays" value="" hidden>
                                                            <input type="number" class="form-control" id="order_id" name="order_id" value="<?php echo $order_id; ?>" hidden required>
                                                            
                                                            <h4><strong id="total_alloted_trays_h" class="text-primary">-</strong></h4>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-sm-12">

                                                        

                                                        <?php
                                                        $sid = $croprow['item_id'];
                                                        // Initialize an empty array to store results
                                                        $sortresults = [];

                                                        // Query to retrieve data from your database
                                                        $sortsql = "SELECT 
                                                        lg.item_id,
                                                        lsg.lot_no,
                                                        lsg.total_production,
                                                        ls.quality_a AS sum_quality_a,
                                                           ls.quality_b AS sum_quality_b,
                                                        ls.wastage AS total_wastage,
                                                        ic.category_name,
                                                        im.item_name,
                                                        im2.item_name AS tray_name,
                                                        ls.lot_status,
                                                        ls.sorting_id
                                                        FROM lot_sorting ls
                                                        JOIN lot_gcs lg ON ls.lot_gcs_id = lg.lot_gcs_id
                                                        JOIN lot_sg lsg ON lg.lot_no = lsg.lot_no
                                                        JOIN items_master im ON lsg.item_id = im.item_id
                                                        JOIN items_master im2 ON lsg.tray_item_id = im2.item_id
                                                        JOIN items_categories ic ON im.category_id = ic.category_id
                                                        WHERE ls.lot_status = 'Ready to Dispatch' AND lg.item_id = $sid;";

                                                        // Execute the query
                                                        $sortsqlresult = mysqli_query($conn, $sortsql);

                                                        // Check if the query was successful
                                                        if ($sortsqlresult) {
                                                            // Fetch associative array of each row and add it to the $sortresults array
                                                            while ($sortrow = mysqli_fetch_assoc($sortsqlresult)) {
                                                                $sortresults[] = $sortrow;
                                                            }
                                                        } else {
                                                            // If the query failed, handle the error (e.g., display an error message)
                                                            echo "Error: " . mysqli_error($conn);
                                                        }

                                                        ?>
                                                        <div class="table-responsive ">
                                                            <table class="table nowrap" id="example1">
                                                                <thead>
                                                                    <tr>
                                                                        <th>#</th>
                                                                        <th>Crop Details</th>

                                                                        <th>Lot No</th>
                                                                        <!-- <th>TR Prodution</th> -->
                                                                        <th>Production A</th>
                                                                        <th>A Qty</th>
                                                                        <th>Production B</th>
                                                                        <th>B Qty</th>
                                                                        <!-- <th>Total Wastage</th> -->

                                                                        <!-- <th>Sowing Date</th> -->
                                                                        <th>Lot Status</th>

                                                                        <!-- <th>Action</th> -->
                                                                    </tr>
                                                                </thead>
                                                                <tbody>

                                                                    <?php
                                                                    $sr_no = 1;

                                                                    // Assuming you have fetched data from the database and stored it in $results array
                                                                    foreach ($sortresults as $sortrow) {
                                                                    ?>
                                                                            
                                                                        <tr data-row-id="<?php echo $sortrow["sorting_id"]; ?>">
                                                                            <td><?php echo $sr_no; ?></td>
                                                                            <td><?php echo $sortrow["category_name"] . ' ' . $sortrow["item_name"].'('.$sortrow["tray_name"].')'; ?></td>

                                                                            <td>
                                                                                <strong class="font-weight-dark bg-success"><?php echo $sortrow["lot_no"]; ?></strong>
                                                                                <input type="text" class="form-control" name="lot_no[]" value="<?php echo $sortrow["lot_no"]; ?>" hidden required>
                                                                                <input type="text" class="form-control" name="sorting_ids[]" value="<?php echo $sortrow["sorting_id"];?>" hidden required>
                                                                        </td>
                                                                            <!-- <td><strong class="font-weight-dark bg-success"><?php echo $sortrow["total_production"]; ?> - Plants</strong></td> -->
                                                                            <td>
                                                                            <input type="number" class="form-control" name="sum_quality_a[]" value="<?php echo $sortrow["sum_quality_a"]; ?>" min="0" readonly>
                                                                            </td>
                                                                            <td>
                                                                            <input type="number" class="form-control" name="lot_sale_a[]" value="" min="0" max="<?php echo $sortrow["sum_quality_a"]; ?>">
                                                                            </td>
                                                                            <td>
                                                                            <input type="number" class="form-control" name="sum_quality_b[]" value="<?php echo $sortrow["sum_quality_b"]; ?>" min="0" readonly>
                                                                            </td>
                                                                            <td>
                                                                            <input type="number" class="form-control" name="lot_sale_b[]" value="" min="0" max="<?php echo $sortrow["sum_quality_b"]; ?>">
                                                                            </td>
                                                                            <!-- <td><?php echo $sortrow["total_wastage"]; ?> - Tray</td> -->
                                                                            <!-- <td><?php echo $sortrow["sowing_date"]; ?></td> -->
                                                                            <!-- <td><?php echo $sortrow["total_production"]; ?></td> -->

                                                                            <td><strong><span class="badge"><?php echo $sortrow["lot_status"]; ?></span></strong></td>
                                                                            <!-- <td>
                                                                                
                                                                                <button class="btn btn-secondary addtod" id="addtod">Add</button>
                                                                                


                                                                            </td> -->
                                                                        </tr>

                                                                    <?php $sr_no++;
                                                                    }
                                                                    ?>

                                                                </tbody>

                                                            </table>
                                                        </div>

                                                    </div>



                                                </div>

                                            <?php
                                                // $lot_no = $editrow['lot_no'];
                                                // $lot_status = $editrow['lot_status'];
                                            } ?>

                                        </div>

                                    </div>
                                    <!-- /.card-body -->
                                    <div class="card-footer text-center">
                                        <button onclick="history.back()" type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                                        <button type="submit" class="btn my-btn-primary-color curve-card" id="editMemberBtn">
                                            <span id="">Save Changes</span>

                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>


<script>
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

<script>
    $(document).ready(function() {
        // Function to calculate and update total quantity
        function updateTotalQuantity() {
            var total_a = 0;
            var total_b = 0;

            // Loop through each row in the table
            $('tr').each(function() {
                var sale_a_input = $(this).find('input[name^="lot_sale_a"]');
                var sale_b_input = $(this).find('input[name^="lot_sale_b"]');

                var sale_a = parseFloat(sale_a_input.val()) || 0;
                var sale_b = parseFloat(sale_b_input.val()) || 0;
                var max_a = parseFloat(sale_a_input.attr('max'));
                var max_b = parseFloat(sale_b_input.attr('max'));

                // Check if entered quantity exceeds the maximum
                if (sale_a > max_a) {
                    alert('Quantity for Lot Sale A exceeds maximum allowed!');
                    sale_a_input.val(''); // Clear the input
                    sale_a = 0; // Reset to 0
                }

                if (sale_b > max_b) {
                    alert('Quantity for Lot Sale B exceeds maximum allowed!');
                    sale_b_input.val(''); // Clear the input
                    sale_b = 0; // Reset to 0
                }

                total_a += sale_a;
                total_b += sale_b;
            });

            // Update total quantity inputs and display
            $('#total_alloted_trays').val(total_a + total_b);
            $('#total_alloted_trays_h').html(total_a + total_b);
        }

        // Call the function initially
        updateTotalQuantity();

        // Listen for changes in inputs that start with "lot_sale_a" or "lot_sale_b"
        $(document).on('change', 'input[name^="lot_sale_a"], input[name^="lot_sale_b"]', function() {
            updateTotalQuantity();
        });
    });
</script>
