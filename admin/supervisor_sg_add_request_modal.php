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
                <form id="demandRequestForm" action="actions/supervisor_sg/save_request.php" method="post" enctype="multipart/form-data" >

                    <div class="modal-body">
                        <h5>Demand Request:</h5>
                        <div class="row">
                            <!-- <div class="col-md-6 ">
                                <div class="form-group">
                                    <label for="">Order Id</label>
                                    <input type="text" class="form-control" name="customer_order_id" id="customer_order_id" >
                                </div>
                            </div> -->
                            <!-- <div class="col-md-6 ">
                                <div class="form-group">
                                    <label for="">Request For</label>
                                    <select name="request_for" id="request_for" class="form-control">
                                        <option value="" disabled selected>Choose..</option>
                                        <option value="Demand" selected>Demand</option>
                                        <option value="Return" disabled>Return</option>
                                    </select>
                                </div>
                            </div> -->

                            <!-- <div class="col-md-6 ">
                                <div class="form-group">
                                    <label for="">Lot No</label> -->
                            <input type="text" class="form-control" name="unit" id="unit" value="<?php echo $_SESSION['unit']; ?>" hidden>
                            <!-- <input type="text" class="form-control" name="lot_no" id="lotNo" value="" hidden  required> -->
                            <!-- </div>
                            </div> -->
                            <div class="col-lg-8"></div>
                            <div class="col-md-4 ">
                                <div class="form-group">
                                    <label for="">Production Qty</label>
                                    <input type="number" class="form-control" name="capacity" id="capacity" hidden required>
                                    <input type="number" class="form-control" name="production" id="production" hidden required>
                                    <h4 id="spqtyh"><b><span id="spqty" class="text-success"></span> Plants</b></h4>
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

                            <div class="col-sm-12 col-lg ">
                                <label> Packets Size</label>
                                <div class="input-group">
                                    <select id="seed_variation" name="packets_size" class="select2 form-control" required>
                                        <option disabled selected>Select Packets Size</option>
                                    </select>
                                </div>
                            </div>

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



                            <!-- <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Trey Cup Size</label>
                                    <input type="text" class="form-control" name="TreySize" id="TreySize" required>
                                </div>
                            </div> -->

                            <div class="col-md-4">
                                <label for="">Trey Cup Size</label>
                                <div class="input-group">
                                    <select id="tray_item_id" name="tray_item_id" class="select2 form-control" required>
                                        <option disabled selected>Select Category</option>
                                        <?php
                                        // Your PHP code to fetch seed categories from the database
                                        // SQL query to fetch seed categories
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
                        <button type="submit" class="btn my-btn-primary-color curve-card">Submit</button>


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

    function confirmSubmission(event) {
        event.preventDefault();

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
                    
                    <!--<tr>
                        <td>Tray capacity (ट्रे क्षमता)</td>
                        <td>${formData.capacity}</td>
                    </tr> -->
                    <tr>
                        <td>Plants production (रोपांची संख्या)</td>
                        <td><b>${formData.production} plants</b></td>
                    </tr>
                    <tr>
                        <td>Seed (रोपांचे नाव)</td>
                        <td><b>${formData.seed_id}</b></td>
                    </tr>
                    <tr>
                        <td>Seed Variety (रोपांचे प्रकार)</td>
                        <td><b>${formData.seed_variety_id}</b></td>
                    </tr>
                    <tr>
                        <td>packets qty</td>
                        <td><b>${formData.packets_qty}</b></td>
                    </tr>
                    <tr>
                        <td>Tray Type</td>
                        <td><b>${formData.tray_item_id}</b></td>
                    </tr>
                    <tr>
                        <td>tray quantity requested</td>
                        <td><b>${formData.tray_quantity_requested}</b></td>
                    </tr>
                    <tr>
                        <td>Coco-peat Type</td>
                        <td><b>${formData.coco_item_id}</b></td>
                    </tr>
                    <tr>
                        <td>coco quantity requested</td>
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
            cancelButtonText: 'Cancel!',
            confirmButtonText: 'Yes, submit it!',
            reverseButtons: false
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit the form if the user confirms
                event.target.submit();
            }
        });
    }

    // Attach the confirmSubmission function to the form's submit event
    document.querySelector('#demandRequestForm').addEventListener('submit', confirmSubmission);
    //Date range picker
    $('#reservation').daterangepicker()
</script>

