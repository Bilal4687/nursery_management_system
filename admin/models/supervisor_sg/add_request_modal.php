<!-- Bootstrap Modal -->
<div class="modal fade bd-example-modal-lg Project" id="add_sowing_model" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="assignHMModalLabel"> <i class="nav-icon  fas fa-plus m-1"></i>Add New Demand Request
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form id="demandRequestForm" action="actions/supervisor_sg/request/save_request.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" id="bufferOrderId" name="bufferOrderId">
                    <input type="hidden" id="orderDate" name="orderDate">
                    <input type="hidden" id="deliveryDate" name="deliveryDate">
                    <input type="hidden" id="sowingDate" name="sowingDate">
                    <input type="hidden" id="createdDate" name="createdDate">
                    <input type="hidden" id="item_name_for_buffer_order" name="item_name_for_buffer_order">
                    <input type="hidden" id="item_id" name="item_id">
                    <input type="hidden" id="price" name="price">
                    <input type="hidden" id="order_ids" name="order_ids">
                    <input type="hidden" id="customer_name" name="customer_name">
                    <div class="modal-body">
                        <h5>Demand Request:</h5>
                        <input type="text" class="form-control" name="unit" id="unit" value="<?php echo $_SESSION['unit']; ?>" hidden>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Variety Name</label>
                                    <h4><b><span id="itemNameInput" class="text-dark"></span></b></h4>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Order Qty</label>
                                    <h4 id="spqtyh"><b><span id="orderQuantity" class="text-secondary"></span> Plants</b></h4>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="spqtyh">Estimate Quantity</label>
                                    <h4 id="spqtyh"><b><span id="estimatedQuantity" class="text-primary"></span> Plants</b></h4>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Production Qty</label>
                                    <input type="number" class="form-control" name="capacity" id="capacity" hidden required>
                                    <input type="number" class="form-control" name="production" id="production" hidden required>
                                    <h4 id="spqtyh"><b><span id="spqty" class="text-success"></span> Plants</b></h4>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="spqtyh">Buffer Qty</label>
                                    <h4 id="spqtyh"><b><span id="BufferQty" class="text-secondary">0</span> Plants</b></h4>
                                    <h4 id="spqtyh"><b>
                                            <input type="hidden" id="BufferQtyToStore" name="BufferQtyToStore">
                                            <input type="hidden" id="dumdumQty" name="dumdumQty">
                                    </h4>
                                </div>
                            </div>

                        </div>

                        <hr>
                        <div class="row mt-3">
                            <div class="col-sm-12 col-lg">
                                <label>Category</label>
                                <div class="input-group">
                                    <select id="parent_category" name="parent_category" class="select2 form-control" required>
                                        <option disabled selected>Select Category</option>
                                        <?php
                                        // Your PHP code to fetch seed categories from the database
                                        // SQL query to fetch seed categories
                                        $sql = "SELECT * FROM `items_categories`
                                                WHERE `category_name` IN ('Seed') 
                                                AND `parent_category_id` = 0"; // Assuming the top-level category for seeds is 1

                                        $result = mysqli_query($conn, $sql);

                                        // Check if any rows were returned
                                        if (mysqli_num_rows($result) > 0) {
                                            // Loop through categories to generate options
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                echo "<option value=\"{$row['category_id']}\">{$row['category_name']}</option>";
                                            }
                                        } else {
                                            echo "<option disabled>No seed categories found</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg">
                                <label>Crop</label>
                                <div class="input-group">
                                    <select id="seed_category" name="seed_id" class="select2 form-control" required>
                                        <option disabled selected>Select Crop</option>

                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 col-lg">
                                <label> Variety</label>
                                <div class="input-group">
                                    <select id="seed_item" name="seed_variety_id" class="select2 form-control" required>
                                        <option disabled selected>Select Variety</option>
                                    </select>
                                </div>
                            </div>

                            <!-- <div class="col-sm-12 col-lg ">
                                <label> Packets Size</label>
                                <div class="input-group">
                                    <select id="seed_variation" name="packets_size" class="select2 form-control" required>
                                        <option disabled selected>Select Packets Size</option>
                                    </select>
                                </div>
                            </div> -->

                            <div class="col-sm-12 col-lg">
                                <div class="form-group">
                                    <label for="">Qty in Stock</label>
                                    <input type="number" class="form-control" name="qty" id="qty" readonly required>
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg">
                                <div class="form-group">
                                    <label for="">Qty</label>
                                    <input type="number" class="form-control" name="packets_qty" id="PacketsQty" min="1" max="" required>
                                    <input type="hidden" class="form-control" name="supervisor_user_id" value="<?php echo $_SESSION['user_id']; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-4">
                                <label for="">Trey Cup Size</label>
                                <div class="input-group">
                                    <select id="tray_item_id" name="tray_item_id" class="select2 form-control" required>
                                        <option disabled selected>Select Category</option>

                                        <?php

                                        $traysql = "SELECT im.item_id, im.item_name FROM items_master im JOIN items_categories ic ON im.category_id = ic.category_id WHERE ic.parent_category_id = 11"; // Assuming the top-level category for seeds is 1

                                        $trayresult = mysqli_query($conn, $traysql);

                                        // Check if any rows were returned
                                        if (mysqli_num_rows($trayresult) > 0) {
                                            // Loop through categories to generate options
                                            while ($trayrow = mysqli_fetch_assoc($trayresult)) {
                                                echo "<option value=\"{$trayrow['item_id']}\">{$trayrow['item_name']}</option>";
                                            }
                                        } else {
                                            echo "<option disabled>No Tray found</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4 ">
                                <div class="form-group">
                                    <label for="TrayQtyStock">Trey Qty in Stock</label>
                                    <input type="number" class="form-control" name="TrayQtyStock" id="TrayQtyStock" readonly required>
                                </div>
                            </div>
                            <div class="col-md-4 ">
                                <div class="form-group">
                                    <label for="TreyQty">Trey Qty</label>
                                    <input type="number" class="form-control" name="tray_quantity_requested" id="TreyQty" min="1" max="" required>
                                </div>
                            </div>

                        </div>
                        <hr>
                        <div class="row mt-3">
                            <div class="col-md-4">
                                <label for="">Cocopeat</label>
                                <div class="input-group">
                                    <select id="coco_item_id" name="coco_item_id" class="select2 form-control" required>
                                        <option disabled selected>Select Category</option>
                                        <?php
                                        // Your PHP code to fetch seed categories from the database
                                        // SQL query to fetch seed categories
                                        $cocosql = "SELECT im.item_id, im.item_name FROM items_master im JOIN items_categories ic ON im.category_id = ic.category_id WHERE ic.parent_category_id = 52"; // Assuming the top-level category for seeds is 1

                                        $cocoresult = mysqli_query($conn, $cocosql);

                                        // Check if any rows were returned
                                        if (mysqli_num_rows($cocoresult) > 0) {
                                            // Loop through categories to generate options
                                            while ($cocorow = mysqli_fetch_assoc($cocoresult)) {
                                                // $selected = ($cocorow['item_id'] == 122) ? ' selected' : '';
                                                echo "<option value=\"{$cocorow['item_id']}\">{$cocorow['item_name']}</option>";
                                            }
                                        } else {
                                            echo "<option disabled>No coco found</option>";
                                        }
                                        ?>

                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4 ">
                                <div class="form-group">
                                    <label for="cocoQtyStock">Cocopeat Qty in Stock</label>
                                    <input type="number" class="form-control" name="cocoQtyStock" id="cocoQtyStock" readonly required>

                                </div>
                            </div>
                            <div class="col-md-4 ">
                                <div class="form-group">
                                    <label for="coco_quantity_requested">Cocopeat Qty</label>
                                    <input type="number" class="form-control" name="coco_quantity_requested" id="coco_quantity_requested" min="1" max="" readonly required>
                                </div>
                            </div>


                        </div>




                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                        <button type="submit" id="submitBtn" class="btn my-btn-primary-color curve-card">Submit</button>


                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize Select2 within the modal
        $('#parent_category').select2({
            dropdownParent: $('#add_sowing_model')
        });
        $('#seed_category').select2({
            dropdownParent: $('#add_sowing_model')
        });
        $('#seed_variation').select2({
            dropdownParent: $('#add_sowing_model')
        });
        $('#seed_item').select2({
            dropdownParent: $('#add_sowing_model')
        });
        $('#tray_item_id').select2({
            dropdownParent: $('#add_sowing_model')
        });
        $('#coco_item_id').select2({
            dropdownParent: $('#add_sowing_model')
        });
    });


    //Date range picker
    $('#reservation').daterangepicker()

    $(document).ready(function() {
        // Initialize Select2 for #tray_item_id and #coco_item_id
        // Initialize Select2 for #coco_item_id
        $('#coco_item_id').select2();
        const trayRatios = {
            78: 20, // Tray Big - 126
            80: 24, // Tray Small - 126
            85: 30, // Tray Cup - 70
            86: 12, // Tray Cup - 60 Square
            88: 30, // Tray Cup - 40
            89: 38, // Tray Cup - 104 (Small)
            91: 30, // Tray Cup - 102
            92: 30, // Tray Cup - 150
            93: 30, // Tray Cup - 100
            232: 19 // Tray Cup - 104 (Big)
        };


        // Initialize Select2 for #tray_item_id and #coco_item_id
        $('#tray_item_id, #coco_item_id').select2();


        // Disable options with ratio 30 on page load for #tray_item_id
        $('#tray_item_id option').each(function() {
            let itemId = parseInt($(this).val());
            if (trayRatios[itemId] === 30) {
                $(this).prop('disabled', true);
            }
        });

        function updateCocoQuantity() {
            // Select option where value is 122 in #coco_item_id and trigger change event
            $('#coco_item_id').val('122').trigger('change.select2').trigger('change');

            let selectedItemId = parseInt($('#tray_item_id').val());
            let trayQty = parseInt($('#TreyQty').val());
            let ratio = trayRatios[selectedItemId] || 30; // Use default ratio of 30 if not specified

          //  if (ratio === 30) {
            //    $('#tray_item_id').prop('disabled', true).trigger('change.select2'); // Disable Select2 and trigger change event
           // } else {
           //     $('#tray_item_id').prop('disabled', false).trigger('change.select2'); // Enable Select2 and trigger change event
          //  } 

            if (trayQty) {
                let cocoQuantity = trayQty / ratio;
                cocoQuantity = Math.ceil(cocoQuantity); // Round up to the next whole number
                $('#coco_quantity_requested').val(cocoQuantity);
            } else {
                $('#coco_quantity_requested').val('');
            }
        }

        $('#TreyQty').change(function() {
            let itemId = $(this).val(); // Get the selected tray item ID
            let capacity = $('#capacity').val();
            let production = capacity * itemId;
            $('#production').val(production);
            $('#spqty').html(production);
            updateCocoQuantity(); // Ensure coco quantity is updated when TreyQty changes
            updateBufferQty(); // Ensure bufferQty is updated when spqty changes
        });
        $('#tray_item_id').change(function() {
            updateCocoQuantity();
        });




        $('#coco_item_id').on('change', function() {
            console.log("coco_item_id changed");
            var cocoitemId = $(this).val(); // Get the selected tray item ID
            $('#coco_quantity_requested').val(0);

            // AJAX request
            $.ajax({
                url: 'actions/supervisor_sg/get_coco.php', // PHP script to handle the request
                type: 'POST',
                data: {
                    cocoitemId: cocoitemId
                }, // Send selected tray item ID as data
                success: function(response) {
                    // Populate cocoQtyStock select element with fetched data
                    console.log(response);
                    // Parse the JSON response into a JavaScript object
                    var data = JSON.parse(response);

                    // Retrieve and display quantity in stock for the selected variation
                    var quantityInStock = data.quantity_in_stock[0];
                    var cococapacity = data.cococapacity[0];
                    console.log("coco" + quantityInStock + cococapacity);
                    $('#cocoQtyStock').val(quantityInStock);
                    $('#cococapacity').val(cococapacity);
                    // Set the maximum value for the input field based on the quantity in stock
                    $('#coco_quantity_requested').attr('max', quantityInStock);
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });

        // Buffer Quantity Calculation
        function updateBufferQty() {
            const orderQuantity = parseFloat($('#orderQuantity').text()) || 0; // Get the order quantity from #orderQuantity
           console.log('orderQuantity', orderQuantity);
           
            const productionQuantity = parseFloat($('#production').val()) || 0; // Get the production quantity from input field

            // Calculate buffer quantity as productionQuantity - orderQuantity
            const bufferQty = productionQuantity - orderQuantity;
            const dumdumQty = bufferQty + orderQuantity;

            $('#BufferQty').text(bufferQty.toFixed(2)); // Display buffer quantity formatted to two decimal places
            $('#BufferQtyToStore').val(bufferQty.toFixed(2)); // Store buffer quantity in hidden input or a form field
            $('#dumdumQty').val(dumdumQty.toFixed(2)); // Store buffer quantity in hidden input or a form field
         
        }
    });
</script>
<script>
    $(document).ready(function() {
        $('#demandRequestForm').on('submit', function(e) {
            // Prevent the default form submission
            e.preventDefault();

            // Get values from the form
            var itemName = $('#itemNameInput').text().trim();
            // Get selected option's data-item_name attribute
            var selectedOption = $('#seed_item option:selected');
            var selectedItemName = selectedOption.data('item_name').trim();

            console.log('selectedItemName', selectedItemName);
            console.log('itemName', itemName);

            // Check if itemName and selectedItemName match
            if (itemName !== "" && selectedItemName !== "" && itemName !== selectedItemName) {
                Swal.fire({
                    icon: 'error',
                    title: 'Item Name Mismatched',
                    text: 'Please select the correct item name for the request.',
                });
            } else {
                // Create an object with all form values
                const formData = {
                    capacity: $('#capacity').val(),
                    production: $('#production').val(),
                    parent_category: $('#parent_category option:selected').text(),
                    seed_id: $('#seed_category option:selected').text(),
                    seed_variety_id: $('#seed_item option:selected').text(),
                    packets_size: $('#seed_variation option:selected').text(),
                    packets_qty: $('#PacketsQty').val(),
                    tray_item_id: $('#tray_item_id option:selected').text(),
                    tray_quantity_requested: $('#TreyQty').val(),
                    coco_item_id: $('#coco_item_id option:selected').text(),
                    coco_quantity_requested: $('#coco_quantity_requested').val()
                };

                // Create the table HTML with the new format
                const tableHTML = `
                <table class="table table-bordered table-lg" style="background: #fff6c8;">
                    <thead class="thead-dark">
                        <tr>
                            <th>Field</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Plants production (रंची संख्ा)</td>
                            <td><b>${formData.production} plants</b></td>
                        </tr>
                        <tr>
                            <td>Seed (ोपंच नाव)</td>
                            <td><b>${formData.seed_id}</b></td>
                        </tr>
                        <tr>
                            <td>Seed Variety (रपाचे परका)</td>
                            <td><b>${formData.seed_variety_id}</b></td>
                        </tr>
                        <tr>
                            <td>Packets Quantity</td>
                            <td><b>${formData.packets_qty}</b></td>
                        </tr>
                        <tr>
                            <td>Tray Type</td>
                            <td><b>${formData.tray_item_id}</b></td>
                        </tr>
                        <tr>
                            <td>Tray Quantity Requested</td>
                            <td><b>${formData.tray_quantity_requested}</b></td>
                        </tr>
                        <tr>
                            <td>Coco-peat Type</td>
                            <td><b>${formData.coco_item_id}</b></td>
                        </tr>
                        <tr>
                            <td>Coco Quantity Requested</td>
                            <td><b>${formData.coco_quantity_requested}</b></td>
                        </tr>
                    </tbody>
                </table>
            `;

                // Display SweetAlert confirmation with the generated table
                Swal.fire({
                    title: 'Confirm Submission',
                    html: tableHTML,
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: 'Cancel',
                    confirmButtonText: 'Yes, submit it!',
                    reverseButtons: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Submit the form if the user confirms
                        $('#demandRequestForm')[0].submit();
                    }
                });
            }
        });
    });
</script>