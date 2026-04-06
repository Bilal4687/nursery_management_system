<?php
$current_page = "Supervisor SG Request";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Retrieve the request_id ID from the AJAX request
$request_id = $_GET['id'];

// Initialize an empty array to store results
$results = [];

// Query to retrieve data from your database
$sql = "SELECT r.order_ids, r.buffer_order_id, r.request_id, r.request_for, r.lot_sg_id, r.lot_gcs_id, r.lot_no, r.shed, r.item_id, r.quantity_requested, r.item_used, r.item_returned, r.tray_item_id, r.tray_quantity_requested, r.tray_returned, r.request_status, r.return_status, r.created_at, im.item_name, im2.item_name as tray_name, ic.category_name, iv.variation_value, iv.variation_type ,iv2.variation_value AS tray_variations, r.delivery_date
FROM request r 
JOIN items_master im ON r.item_id = im.item_id 
JOIN items_master im2 ON r.tray_item_id = im2.item_id 
JOIN items_categories ic ON im.category_id = ic.category_id 
JOIN items_variations iv ON im.variation_id = iv.variation_id
LEFT JOIN items_variations iv2 ON im2.variation_id = iv2.variation_id 
WHERE r.request_id = $request_id";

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
                    <h1 class="m-0"> Ready to Sowing</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active"> Ready to Sowing</li>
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
                                <li class="nav-item"><a class="nav-link active" href="#tableList" data-toggle="tab"><i class="fa-solid fa-trowel"></i>
                                    </a></li>
                                <li class="nav-item"><a class="nav-link" href="request.php">Request List</a>
                                </li>

                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <?php
                                // Assuming you have fetched data from the database and stored it in $results array
                                foreach ($results as $editrow) {
                                ?>
                                    <form action="actions/supervisor_sg/sowing/save_demand.php" method="post" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <div class="card-header curve-card">
                                                <h3><img src="../assets/uploads/icons/Sowing.png" alt="Icon" width="50" height="50" class="mr-2">Sowing Details</h3>

                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <!-- <label for="">Lot No</label> -->
                                                        <input type="hidden" class="form-control" name="order_ids" id="order_ids" value="<?php echo $editrow['order_ids']; ?>" required>
                                                        <input type="hidden" class="form-control" name="buffer_order_id" id="buffer_order_id" value="<?php echo $editrow['buffer_order_id']; ?>" required>
                                                        <input type="hidden" class="form-control" name="request_id" id="request_id" value="<?php echo $request_id; ?>" required>
                                                        <input type="hidden" class="form-control" name="lot_no" id="lot_no" value="<?php echo $editrow['lot_no']; ?>" required>
                                                        <!-- <h4><b><?php echo $editrow['lot_no']; ?> <span class="badge badge-secondary"><?php echo $editrow['request_status']; ?></span></b></h4> -->
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <?php
                                                    // Fetch records from the request__lot_packet_history table based on the request_id
                                                    $query = "SELECT lot_no, packets_given FROM request__lot_packet_history WHERE request_id = ?";
                                                    $stmt = $conn->prepare($query);
                                                    $stmt->bind_param("i", $request_id);
                                                    $stmt->execute();
                                                    $result = $stmt->get_result();

                                                    // Check if there are any records
                                                    if ($result->num_rows > 0) {
                                                        // Start the HTML output for the form
                                                        echo '<div id="select-container">';

                                                        // Loop through each record and create the select dropdowns
                                                        while ($row = $result->fetch_assoc()) {
                                                            echo '<div class="row mb-3">'; // Add a row for each lot entry
                                                            $lot_no = $row['lot_no']; // Lot number
                                                            $packets_given = $row['packets_given']; // Packet number

                                                            // Create a wrapper for each set

                                                            // Display the Lot number and quantity in a single row


                                                            // Column for Lot Number
                                                            echo '<div class="col-md-2">';
                                                            echo '<label for="lot-no" class="col-form-label"><b>Lot Number:</b></label>';
                                                            echo '<h4><b><span>' . $lot_no . '</span></b></h4>'; // Display Lot Number
                                                            echo '</div>';

                                                            // Column for Quantity
                                                            echo '<div class="col-md-1">';
                                                            echo '<label for="packets-given" class="col-form-label"><b>Quantity:</b></label>';
                                                            echo '<h4><b><span>' . $packets_given . '</span></b></h4>'; // Display Quantity
                                                            echo '</div>';


                                                            // Display the From dropdown (Select2)
                                                            echo '<div class="form-group col-3">';
                                                            echo '<label for="from-select-' . htmlspecialchars($packets_given) . '" class="col-form-label">From:</label>';
                                                            echo '<select class="form-control select2-dynamic" id="from-select-' . htmlspecialchars($packets_given) . '">';
                                                            echo '<option value="">Select Carat</option>';

                                                            for ($i = 1; $i <= 1000; $i++) {
                                                                $bl_value = "BL" . str_pad($i, 2, "0", STR_PAD_LEFT);
                                                                echo '<option value="' . $bl_value . '">' . $bl_value . '</option>';
                                                            }


                                                            for ($i = 1; $i <= 1000; $i++) {
                                                                $gl_value = "GL" . str_pad($i, 2, "0", STR_PAD_LEFT);
                                                                echo '<option value="' . $gl_value . '">' . $gl_value . '</option>';
                                                            }

                                                            echo '</select>';
                                                            echo '</div>';

                                                            // Display the To dropdown (Select2)
                                                            echo '<div class="form-group col-3">';
                                                            echo '<label for="to-select-' . htmlspecialchars($packets_given) . '" class="col-form-label">To:</label>';
                                                            echo '<select class="form-control select2-dynamic" id="to-select-' . htmlspecialchars($packets_given) . '">';
                                                            echo '<option value="">Select Carat</option>';

                                                            for ($i = 1; $i <= 1000; $i++) {
                                                                $bl_value = "BL" . str_pad($i, 2, "0", STR_PAD_LEFT);
                                                                echo '<option value="' . $bl_value . '">' . $bl_value . '</option>';
                                                            }


                                                            for ($i = 1; $i <= 1000; $i++) {
                                                                $gl_value = "GL" . str_pad($i, 2, "0", STR_PAD_LEFT);
                                                                echo '<option value="' . $gl_value . '">' . $gl_value . '</option>';
                                                            }

                                                            echo '</select>';
                                                            echo '</div>';

                                                            // Add the "Plus" button
                                                            echo '<div class="form-group col-2 d-flex align-items-end">';
                                                            echo '<button type="button" class="btn btn-success add-row  py-2" data-lot-no="' . htmlspecialchars($lot_no) . '" data-packets-given="' . htmlspecialchars($packets_given) . '" id="add-btn-' . htmlspecialchars($packets_given) . '"><i class="fa fa-plus"></i></button>'; // Adjust button style as needed
                                                            echo '</div>';

                                                            echo '</div>'; // Close the row
                                                        }

                                                        // End the HTML container

                                                        echo '
<div class="row justify-content-center"> <!-- Center the row content -->
    <div class="col-md-6"> <!-- Adjust the column width as needed -->
        <table id="carat-mapping-table" class="table table-bordered mt-4 d-none text-center"> <!-- Add text-center to align text in the center -->
            <thead>
                <tr>
                    <th>Lot No</th>
                    <th>Packet Qty</th>
                    <th>Carat Use</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <!-- Rows will be added dynamically here -->
            </tbody>
        </table>
    </div>
</div>';

                                                        echo '</div>';
                                                    } else {
                                                        echo "No records found.";
                                                    }
                                                    ?>


                                                </div>





                                            </div>

                                            <div class="row mt-2">

                                                <div class="col-md-3">
                                                    <label> Crop Details</label>
                                                    <div class="input-group ">
                                                        <?php

                                                        // Assuming $editrow['item_id'] holds the value of item_id
                                                        $item_id = $editrow['item_id'];

                                                        // Query to fetch data from the database
                                                        $cropquery = "SELECT im.item_name, ic.category_name, iv.variation_id, iv.variation_value, iv.variation_type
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
                                                        echo '<input type="text" class="form-control" name="packets_size" id="variation_id" value="' . $croprow['variation_id'] . '" hidden required>';
                                                        echo '<input type="text" class="form-control" name="variation_value" id="variation_value" value="' . $croprow['variation_value'] . '" hidden required>';
                                                        echo '<h4> <b>' . $croprow['category_name'] . '-' . $croprow['item_name'] . '-' . $croprow['variation_value'] . ' ' . $croprow['variation_type'] . '</b></h4>';

                                                        ?>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Received Packets Qty</label>
                                                        <input type="number" class="form-control" name="quantity_requested" id="quantity_requested" value="<?php echo $editrow['quantity_requested']; ?>" readonly required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="item_used">Used Packets Qty</label>
                                                        <input type="number" class="form-control" name="item_used" id="item_used" readonly required>
                                                    </div>

                                                </div>

                                                <div class="col-md-3" style="visibility: hidden;">
                                                    <div class="form-group">
                                                        <label for="item_returned">Returns Packets Qty</label>
                                                        <input type="number" class="form-control" name="item_returned" id="item_returned" value="0" min="0" max="<?php echo $editrow['quantity_requested']; ?>" required>
                                                    </div>

                                                </div>

                                                <div class="col-md-3">
                                                    <label for="">Trey Cup Size</label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" name="tray_item_id" id="tray_item_id" value="<?php echo $editrow['tray_item_id']; ?>" hidden required>


                                                        <?php echo '<h4> <b>' . $editrow['tray_name'] . '</b></h4>'; ?>
                                                        <!-- <select id="TreySize" name="tray_size" class="select2 form-control d-none" required>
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
                                                        </select> -->
                                                    </div>
                                                </div>


                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Requested Trey Qty</label>
                                                        <input type="number" class="form-control" name="tray_quantity_requested" id="tray_quantity_requested" value="<?php echo $editrow['tray_quantity_requested']; ?>" readonly required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Used Trey Qty</label>
                                                        <input type="number" class="form-control" name="tray_used_qty" id="tray_used_qty" readonly required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3" style="visibility: hidden;">
                                                    <div class="form-group">
                                                        <label for="tray_returned">Returns Trey Qty</label>
                                                        <input type="number" class="form-control" name="tray_returned" id="tray_returned" value="0" min="0" max="<?php echo $editrow['tray_quantity_requested']; ?>" required>
                                                    </div>

                                                </div>
                                                <div class="col-md-3">
                                                    <label for=""> Lot Status</label>
                                                    <h4><b>Sowing</b></h4>
                                                </div>


                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Sowing Date</label>

                                                        <input type="datetime-local" class="form-control" name="sowing_date" value="" id="sowing_date" readonly required>
                                                    </div>
                                                </div>
                                                <!-- <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Delivery Date:</label>

                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">
                                                                    <i class="far fa-calendar-alt"></i>
                                                                </span>
                                                            </div>
                                                            <input type="text" class="form-control float-right" name="delivery_date" id="reservation" value="">
                                                        </div>
                                                    </div>

                                                </div> -->
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Production Qty</label>
                                                        <input type="number" class="form-control" name="tray_variations" id="tray_variations" value="<?php echo $editrow['tray_variations']; ?>" hidden required>
                                                        <input type="number" class="form-control" name="total_production" id="ProducationQty" readonly required>
                                                        <input type="hidden" id="deliveryDate" name="deliveryDate" value="<?php echo $editrow['delivery_date']; ?>">
                                                    </div>
                                                </div>
                                                <!-- <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="lot_status">Lot Status</label>
                                                        <select name="lot_status" id="lot_status" class="custom-select" required>
                                                            <option value="" selected disabled>Select Carat Status</option>
                                                            <option value="Sowing">Sowing</option>
                                                            <option value="Germinating">Germinating</option>
                                                            <option value="Done">Done</option>

                                                        </select>
                                                    </div>

                                                </div> -->



                                            </div>



                                        </div>
                                        <div class="card-footer text-center">
                                            <button onclick="history.back()" type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                                            <button type="submit"  class="btn my-btn-primary-color curve-card" id="editMemberBtn">Save Changes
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
    document.addEventListener('DOMContentLoaded', function() {
        const packetsQuantityRequestedInput = document.getElementById('quantity_requested');
        const packetsUsedQtyInput = document.getElementById('item_used');
        const packetsReturnedInput = document.getElementById('item_returned');
        const trayQuantityRequestedInput = document.getElementById('tray_quantity_requested');
        const trayUsedQtyInput = document.getElementById('tray_used_qty');
        const trayReturnedInput = document.getElementById('tray_returned');
        const productionQtyInput = document.getElementById('ProducationQty');
        const trayVariationsInput = document.getElementById('tray_variations');

        function updateUsedQty(input, returnedInput, usedQtyInput, quantityRequestedInput) {
            const quantityRequested = parseInt(quantityRequestedInput.value);
            const returned = parseInt(returnedInput.value);
            const usedQty = isNaN(quantityRequested) || isNaN(returned) ? 0 : quantityRequested - returned;
            usedQtyInput.value = usedQty < 0 ? 0 : usedQty; // Ensure usedQty is non-negative
        }

        function updateProductionQty() {
            const trayVariations = parseInt(trayVariationsInput.value);
            const trayUsedQty = parseInt(trayUsedQtyInput.value);
            const productionQty = isNaN(trayVariations) || isNaN(trayUsedQty) ? 0 : trayVariations * trayUsedQty;
            productionQtyInput.value = productionQty;
        }

        // Call updateUsedQty for packets and tray when their respective inputs change
        packetsQuantityRequestedInput.addEventListener('change', () => updateUsedQty(packetsQuantityRequestedInput, packetsReturnedInput, packetsUsedQtyInput, packetsQuantityRequestedInput));
        packetsReturnedInput.addEventListener('change', () => updateUsedQty(packetsQuantityRequestedInput, packetsReturnedInput, packetsUsedQtyInput, packetsQuantityRequestedInput));
        trayQuantityRequestedInput.addEventListener('change', () => updateUsedQty(trayQuantityRequestedInput, trayReturnedInput, trayUsedQtyInput, trayQuantityRequestedInput));
        trayReturnedInput.addEventListener('change', () => {
            updateUsedQty(trayQuantityRequestedInput, trayReturnedInput, trayUsedQtyInput, trayQuantityRequestedInput);
            updateProductionQty(); // Update Production Qty on tray_returned change
        });

        // Initial calculation on page load
        updateUsedQty(packetsQuantityRequestedInput, packetsReturnedInput, packetsUsedQtyInput, packetsQuantityRequestedInput);
        updateUsedQty(trayQuantityRequestedInput, trayReturnedInput, trayUsedQtyInput, trayQuantityRequestedInput);
        updateProductionQty(); // Initial calculation for Production Qty
    });

    window.onload = function() {
        // Get the current date and time
        var now = new Date();

        // Format the date and time to match the required format for datetime-local input
        var year = now.getFullYear();
        var month = (now.getMonth() + 1).toString().padStart(2, '0');
        var day = now.getDate().toString().padStart(2, '0');
        var hours = now.getHours().toString().padStart(2, '0');
        var minutes = now.getMinutes().toString().padStart(2, '0');

        var formattedDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;

        // Set the value of the input field to the current date and time
        document.getElementById('sowing_date').value = formattedDateTime;
    };
</script>
<script> 

    // $(document).ready(function () {
    //     // Initialize Select2 for all existing select elements with the class 'select2-dynamic'
    //     $('.select2-dynamic').select2({
    //         placeholder: "Select Carat",
    //         allowClear: true
    //     });
    // });

    const maxRecords = new Set(); // To track unique lot numbers already added
    const usedCarats = new Set(); // To track used carat ranges

    // Function to disable already used carats in select dropdowns
    function disableUsedCarats() {
        $('.select2-dynamic option').each(function() {
            const caratValue = $(this).val();
            if (usedCarats.has(caratValue)) {
                $(this).prop('disabled', true); // Disable if carat is used
            } else {
                $(this).prop('disabled', false); // Enable if not used
            }
        });
        $('.select2-dynamic').trigger('change'); // Trigger select2 update
    }

    // Add event listener to each dynamically generated "Add" button
    $(document).on('click', '.add-row', function() {
        const $row = $(this).closest('.row'); // Get the current row
        const lotNo = $row.find('.col-md-2 h4 span').text(); // Get lot number
        const packetsGiven = $row.find('.col-md-1 h4 span').text(); // Get packets given

        const fromLot = $row.find('#from-select-' + packetsGiven).val(); // Get the selected "From" value
        const toLot = $row.find('#to-select-' + packetsGiven).val(); // Get the selected "To" value

        // Validate that both 'From' and 'To' have been selected
        if (!fromLot || !toLot) {
            alert('Please select both "From" and "To" carat values.');
            return;
        }

        // Ensure both selections are from the same carat type (BL or GL)
        if ((fromLot.startsWith('BL') && toLot.startsWith('GL')) || 
            (fromLot.startsWith('GL') && toLot.startsWith('BL'))) {
            alert('You cannot select a mix of BL and GL carats. Please select carats from the same category.');
            return;
        }

        // Special validation for selection order
        const fromValue = parseInt(fromLot.replace(/BL|GL/, ''));
        const toValue = parseInt(toLot.replace(/BL|GL/, ''));

        // Check if the From value is greater than the To value
        if (fromValue > toValue) {
            alert('Inappropriate selection: "From" value should be less than "To" value.');
            return;
        }

        // Check if the lotNo has already been added
        if (maxRecords.has(lotNo)) {
            alert('This lot number has already been added.');
            return;
        }

        // Check if the selected range overlaps with already used carats
        for (let i = fromValue; i <= toValue; i++) {
            const currentCarat = `${fromLot.startsWith('BL') ? 'BL' : 'GL'}${i < 10 ? '0' : ''}${i}`;
            if (usedCarats.has(currentCarat)) {
                alert(`The carat range from ${fromLot} to ${toLot} overlaps with already used carats.`);
                return;
            }
        }

        // Mark the selected carats as used
        for (let i = fromValue; i <= toValue; i++) {
            usedCarats.add(`${fromLot.startsWith('BL') ? 'BL' : 'GL'}${i < 10 ? '0' : ''}${i}`);
        }

        // Calculate the number of carats used
        const caratUsed = toValue - fromValue + 1; // +1 to include both ends
        const caratDisplay = `From ${fromLot} to ${toLot} (${caratUsed} trays)`; // Display format

        // Create a new row in the table
        const tableBody = $('#carat-mapping-table tbody');
        const newRow = `
            <tr>
                <td>${lotNo}</td>
                <td>${packetsGiven}</td>
                <td>${caratUsed}</td> <!-- Add the Carat Used Column -->
                <td>${fromLot}</td>
                <td>${toLot}</td>
                <td><button type="button" class="btn btn-danger remove-row"><i class="fa fa-trash"></i></button></td>
                <input type="hidden" name="lot_no[]" value="${lotNo}">
                <input type="hidden" name="packet_qty[]" value="${packetsGiven}">
                <input type="hidden" name="from_lot[]" value="${fromLot}">
                <input type="hidden" name="to_lot[]" value="${toLot}">
                <input type="hidden" name="carat_used[]" value="${caratUsed}"> <!-- Store carat usage -->
            </tr>
        `;

        // Append the new row to the table
        tableBody.append(newRow);
        maxRecords.add(lotNo); // Add lotNo to the set

        // Disable the dropdowns and the add button in the current row
        $row.find('#from-select-' + packetsGiven).prop('disabled', true);
        $row.find('#to-select-' + packetsGiven).prop('disabled', true);
        $row.find('.add-row').prop('disabled', true);

        // Clear the dropdowns after successful addition
        $row.find('#from-select-' + packetsGiven).val('').trigger('change');
        $row.find('#to-select-' + packetsGiven).val('').trigger('change');

        // Remove the d-none class to display the table if it's hidden
        $('#carat-mapping-table').removeClass('d-none');

        // Disable used carats in all dropdowns
        disableUsedCarats();
    });

    // Handle row removal
    $(document).on('click', '.remove-row', function() {
        const $row = $(this).closest('tr');
        const lotNo = $row.find('td').first().text(); // Get the lot number from the first cell
        maxRecords.delete(lotNo); // Remove lotNo from the set

        // Remove the carats used from the set
        const fromLot = $row.find('input[name="from_lot[]"]').val();
        const toLot = $row.find('input[name="to_lot[]"]').val();
        const fromValue = parseInt(fromLot.replace(/BL|GL/, ''));
        const toValue = parseInt(toLot.replace(/BL|GL/, ''));

        for (let i = fromValue; i <= toValue; i++) {
            usedCarats.delete(`${fromLot.startsWith('BL') ? 'BL' : 'GL'}${i < 10 ? '0' : ''}${i}`);
        }

        $row.remove(); // Remove the row

        // Find the original row in the form where the lotNo is present
        const $originalRow = $('.row').find('.col-md-2 h4 span').filter(function() {
            return $(this).text() === lotNo;
        }).closest('.row');

        // Re-enable the dropdowns and the add button in the original row
        const packetsGiven = $originalRow.find('.col-md-1 h4 span').text(); // Get packets given
        $originalRow.find('#from-select-' + packetsGiven).prop('disabled', false);
        $originalRow.find('#to-select-' + packetsGiven).prop('disabled', false);
        $originalRow.find('.add-row').prop('disabled', false);

        // Hide the table if there are no rows left
        if ($('#carat-mapping-table tbody').children().length === 0) {
            $('#carat-mapping-table').addClass('d-none');
        }

        // Re-enable used carats in all dropdowns
        disableUsedCarats();
    });

    // Re-initialize Select2 on dynamically generated select elements
    // $(document).on('DOMNodeInserted', function() {
    //     $('.select2-dynamic').select2({
    //         placeholder: "Select Carat",
    //         allowClear: true
    //     });
    // });

</script>


<!-- testing pending for the following code 

-->


<script>
    $(document).ready(function () {
        $("#editMemberBtn").click(function (event) {
            var submitBtn = $(this);
            var form = submitBtn.closest("form");

            if (submitBtn.prop("disabled")) {
                event.preventDefault(); // Prevent further clicks
                return;
            }

            // Disable the button immediately
            submitBtn.prop("disabled", true).text("Submitting...");

            // Delay form submission by 3 seconds
            setTimeout(function () {
                form.submit();
            }, 3000);
        });

        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    });
</script>
