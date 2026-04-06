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

                                <form action="actions/update_orders.php" method="post" enctype="multipart/form-data">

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
                                                            <label>Order Date (ऑर्डर दि) :</label>
                                                            <textarea class="form-control" name="address" rows="2" placeholder="Enter ..." hidden><?php echo $editrow['order_date']; ?></textarea>
                                                            <h4><strong><?php echo $editrow['order_date']; ?></strong></h4>
                                                        </div>
                                                        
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
                                                            <label>Types of plants (रोपांे ्कर) :</label>
                                                            <textarea class="form-control" name="address" rows="2" placeholder="Enter ..." hidden><?php echo $croprow['category_name']; ?></textarea>
                                                            <h4><strong><?php echo $croprow['category_name']; ?></strong></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                    <div class="form-group">
                                                            <label>Total Alloted Tray (कूण ोपंच ट्े) :</label>
                                                            <input type="number" class="form-control" id="total_alloted_trays" name="total_alloted_trays" value="" hidden>
                                                            <input type="number" class="form-control" id="order_id" name="order_id" value="<?php echo $order_id; ?>" hidden required>
                                                            
                                                            <h4><strong id="total_alloted_trays_h" style="color:#a8cf45;">-</strong></h4>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label>Delivery Date (िलि्हरी दनांक) :</label>
                                                            <textarea class="form-control" name="address" rows="2" placeholder="Enter ..." hidden><?php echo $editrow['order_date']; ?></textarea>
                                                            <h4><strong><?php echo $editrow['order_date']; ?></strong></h4>
                                                        </div>
                                                        
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label>Plant Family (रोांची जत) : </label>
                                                            <textarea class="form-control" name="address" rows="2" placeholder="Enter ..." hidden><?php echo $croprow['item_name']; ?></textarea>
                                                            <h4><strong><?php echo $croprow['item_name']; ?></strong></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label>Plants Quantity (रोांची संख्ा) :</label>
                                                            <input class="form-control" name="plants_quantity" id="plants_quantity" value="<?php echo $croprow['quantity']; ?>" hidden>
                                                            <h4><strong><?php echo $croprow['quantity']; ?></strong></h4>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="col-sm-12"><hr></div>
                                                    <div class="col-sm-3">
                                                   
                                                    <div class="form-group">
                                                            <label>Rate X Qty (र X रोपाी सं्या) :</label>
                                                            <input type="number" class="form-control" name="Price" value="<?php echo $croprow['Price']; ?>" hidden required>
                                                            <h4><strong><?php echo $croprow['Price'].' X '.$croprow['quantity']; ?></strong></h4>
                                                        </div>
                                                        
                                                    </div>
                                                    
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label>Total Amount (एकू ककम) :</label>
                                                            <input type="number" class="form-control" name="total_amount" value="<?php echo $editrow['total_amount']; ?>" hidden required>
                                                            <h4><strong><?php echo $editrow['total_amount']; ?></strong></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label>Advance Payment (ऍडहान्स) :</label>
                                                            <input type="number" class="form-control" value="<?php echo $editrow['advance_payment']; ?>" hidden required>
                                                            <h4><strong><?php echo $editrow['advance_payment']; ?></strong></h4>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <div class="form-group">
                                                            <label>Balance (िल्लक) :</label>
                                                            <input type="number" class="form-control" name="balance" value="<?php echo $editrow['balance']; ?>" hidden required>
                                                            <h4><strong><?php echo $editrow['balance']; ?></strong></h4>
                                                        </div>
                                                    </div> -->
                                                    
                                                    
                                                    
                                                    <div class="col-sm-12">

                                                        

                                                        <?php
                                                        $sid = $croprow['item_id'];
                                                        $sname = $croprow['item_name'];
                                                        // Initialize an empty array to store results
                                                        $sortresults = [];

                                                        // Query to retrieve data from your database

                                                //This following query is search by item_id 

//                                                           $sortsql = "WITH aggregated_data AS (
//     SELECT 
//         ls.sorting_id,
//         lg.item_id,
//         lg.transfered_to_shed,
//         lsg.lot_no,
//         lsg.total_production,
//         ls.quality_a,
//         ls.quality_b,
//         ls.wastage,
//         ic.category_name,
//         im.item_name,
//         im2.item_name AS tray_name,
//         iv2.variation_value AS tray_capacity,
//         ls.lot_status,
//         ROW_NUMBER() OVER (PARTITION BY ls.sorting_id ORDER BY ls.sorting_id) as row_num
//     FROM lot_sorting ls
//     JOIN lot_gcs lg ON ls.lot_gcs_id = lg.lot_gcs_id
//     JOIN lot_sg lsg ON lg.lot_no = lsg.lot_no
//     JOIN items_master im ON lsg.item_id = im.item_id
//     JOIN items_master im2 ON lsg.tray_item_id = im2.item_id
//     JOIN items_categories ic ON im.category_id = ic.category_id
//     JOIN items_variations iv2 ON im2.variation_id = iv2.variation_id
//     WHERE ls.lot_status = 'Ready to Dispatch'
//       AND lg.item_id = $sid
//       AND ls.quality_a > 0
// )
// SELECT 
//     sorting_id,
//     item_id,
//     transfered_to_shed,
//     lot_no,
//     SUM(total_production) AS total_production,
//     SUM(quality_a) AS sum_quality_a,
//     SUM(quality_b) AS sum_quality_b,
//     SUM(wastage) AS total_wastage,
//     category_name,
//     item_name,
//     tray_name,
//     tray_capacity,
//     lot_status
// FROM aggregated_data
// WHERE row_num = 1
// GROUP BY 
//     sorting_id,
//     item_id,
//     transfered_to_shed,
//     lot_no,
//     category_name,
//     item_name,
//     tray_name,
//     tray_capacity,
//     lot_status;";


$sortsql = "WITH aggregated_data AS (
         SELECT 
             ls.sorting_id,
             lg.item_id,
             lg.transfered_to_shed,
             lsg.lot_no,
             lsg.total_production,
             lsg2.sowing_date as sowing_date,
             ls.quality_a,
             ls.quality_b,
             ls.wastage,
             ic.category_name,
             im.item_name,
             im3.item_name AS tray_name,
    		r.tray_item_id,
            im3.variation_id as tray_variation_id,
            iv3.variation_value AS tray_capacity,
            ls.lot_status,
    		gcsm.qty as sowed_tray,
    		ls.date_sorted AS Ready_To_Dispatched_Date,
             u.unit,
             ROW_NUMBER() OVER (PARTITION BY ls.sorting_id ORDER BY ls.sorting_id) as row_num
         FROM lot_sorting ls
         JOIN lot_gcs lg ON ls.lot_gcs_id = lg.lot_gcs_id
         JOIN lot_sg lsg ON lg.lot_no = lsg.lot_no
         JOIN items_master im ON lsg.item_id = im.item_id
         JOIN items_master im2 ON lsg.tray_item_id = im2.item_id
         JOIN items_categories ic ON im.category_id = ic.category_id
         JOIN request r ON lg.lot_sg_id = r.lot_sg_id
    	 JOIN items_master im3 ON r.tray_item_id = im3.item_id
		 JOIN items_variations iv3 ON im3.variation_id = iv3.variation_id
         JOIN users u ON ls.supervisor_gcs_id = u.user_id
    	JOIN lot_sg lsg2 ON lg.lot_sg_id = lsg2.lot_sg_id
    	JOIN lot_gcs__mapping gcsm ON lg.lot_gcs_id = gcsm.lot_gcs_id
         WHERE ls.lot_status = 'Ready to Dispatch'
           AND im.item_name = '$sname'
           AND ls.quality_a > 0
     )
     SELECT 
         sorting_id,
         item_id,
         transfered_to_shed,
         unit,
         lot_no,
         SUM(total_production) AS total_production,
         SUM(quality_a) AS sum_quality_a,
         SUM(quality_b) AS sum_quality_b,
         SUM(wastage) AS total_wastage,
         category_name,
         item_name,
         tray_name,
         tray_capacity,
         lot_status,
         tray_item_id,
         tray_variation_id,
         sowing_date,
         sowed_tray,
         Ready_To_Dispatched_Date
     FROM aggregated_data
     WHERE row_num = 1
     GROUP BY 
         sorting_id,
         item_id,
         transfered_to_shed,
         unit,
         lot_no,
         category_name,
         item_name,
         tray_name,
         tray_capacity,
         lot_status;";
    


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

                                                                        <th>Location</th>
                                                                        <th>Lot No</th>
                                                                      <th>Sowing Date</th>
                                                                      <th>Ready To Dispatch Date</th>
                                                                      <th>Total Tray</th>
                                                                        <th>Production </th>
                                                                        <th> Qty</th>
                                                                        <!-- <th>Production B</th>
                                                                        <th>B Qty</th> -->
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
                                                                            $ready_to_sorting_date = date('d-M-Y', strtotime($sortrow['Ready_To_Dispatched_Date']));
                                            								$sowing_date = date('d-M-Y', strtotime($sortrow['sowing_date']));
                                                                    ?>
                                                                            
                                                                        <tr data-row-id="<?php echo $sortrow["sorting_id"]; ?>">
                                                                            <td><?php echo $sr_no; ?></td>
                                                                            <td><?php echo $sortrow["category_name"] . ' ' . $sortrow["item_name"].'('.$sortrow["tray_name"].')'; ?></td>
                                                                            <td><?php echo $sortrow["unit"]; ?></td>
                                                                            <td>
                                                                                <strong class="font-weight-dark bg-success"><?php echo $sortrow["lot_no"]; ?></strong>
                                                                                <input type="text" class="form-control" name="lot_no[]" value="<?php echo $sortrow["lot_no"]; ?>" hidden required>
                                                                                <input type="text" class="form-control" name="tray_capacity[]" value="<?php echo $sortrow["tray_capacity"]; ?>" hidden required>
                                                                                <input type="text" class="form-control" name="sorting_ids[]" value="<?php echo $sortrow["sorting_id"];?>" hidden required>
                                                                                <input type="text" class="form-control" name="sum_quality_a[]" value="<?php echo $sortrow["sum_quality_a"];?>" hidden required>
                                                                                <input type="text" class="form-control" name="sum_quality_b[]" value="<?php echo $sortrow["sum_quality_b"];?>" hidden required>
                                                                            </td>
                                                                            <td><?php echo $sowing_date; ?></td>
                                                                            <td><?php echo $ready_to_sorting_date; ?></td>
                                                                          <td><?php echo $sortrow["sowed_tray"]; ?></td>
                                                                            <td>
                                                                            <input type="number" class="form-control" name="totalsum[]" value="<?php echo $sortrow["sum_quality_a"]; ?>" min="0" readonly>
                                                                            </td>

                                                                            <td>
                                                                            <input type="number" class="form-control" name="lot_sale[]" value="" min="0" max="<?php echo $sortrow["sum_quality_a"]; ?>">
                                                                            </td>
                                                                            
                                                                            

                                                                            <td><strong><span class="badge"><?php echo $sortrow["lot_status"]; ?></span></strong></td>
                                                                            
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
        var total_lot_sale = 0;
        var total_tray_capacity = 0;
        var plants_quantity = parseFloat($('#plants_quantity').val()) || 0;
        var valid = true;

        // Loop through each row in the table
        $('tr').each(function() {
            var sale_input = $(this).find('input[name^="lot_sale"]');
            var tray_capacity_input = $(this).find('input[name^="tray_capacity"]');
            
            var sale_total = parseFloat(sale_input.val()) || 0;
            var tray_capacity_total = parseFloat(tray_capacity_input.val()) || 0;
            var max_sale_total = parseFloat(sale_input.attr('max'));

            // Check if entered quantity exceeds the maximum
            if (sale_total > max_sale_total) {
                alert('Quantity for Lot Sale exceeds maximum allowed!');
                sale_input.val(''); // Clear the input
                sale_total = 0; // Reset to 0
            }

            total_lot_sale += sale_total;
            total_tray_capacity += tray_capacity_total * sale_total; // Update total tray capacity

            // Check if total tray capacity exceeds the allowed plants quantity
            if (total_tray_capacity > plants_quantity + tray_capacity_total) {
                alert('Tray Quantity Exceeded Against Plants Order!');
                sale_input.val(''); // Clear the input
                total_tray_capacity -= tray_capacity_total * sale_total; // Reset the total tray capacity to previous state
                total_lot_sale -= sale_total; // Reset the total lot sale to previous state
                valid = false; // Set valid to false
                return false; // Exit the loop
            }

            // Update the display for this row only
            var display = total_tray_capacity + " Plants";
            $(this).find('.total_tray_capacity').html(display);
        });

        if (valid) {
            // Update total quantity inputs and display if valid
            $('#total_alloted_trays').val(total_lot_sale);
            $('#total_alloted_trays_h').html(total_lot_sale + " (" + total_tray_capacity + " Plants)");
        }
    }

    // Call the function initially
    updateTotalQuantity();

    // Listen for changes in inputs that start with "lot_sale"
    $(document).on('change', 'input[name^="lot_sale"]', function() {
        updateTotalQuantity();
    });
});
    

</script>
