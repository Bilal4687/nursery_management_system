<div class="modal fade bd-example-modal-md Project" id="add_items_model" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="add_itemsModalLabel"> <i class="nav-icon fas fa-plus m-1"></i>Add Item Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form action="actions/save_Inward_Items_.php" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="item_name">Item Name</label>
                                    <input list="item_names" class="form-control" id="item_name" name="item_name" required>
                                    <?php $query = "SELECT item_name FROM purchase_history";
                                    $result = mysqli_query($conn, $query);

                                    // Check if query executed successfully
                                    if ($result) {
                                        // Start datalist
                                        echo '<datalist id="item_names">';

                                        // Loop through results and populate options
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo '<option value="' . $row['item_name'] . '">';
                                        }

                                        // End datalist
                                        echo '</datalist>';
                                    } else {
                                        // Display error if query fails
                                        echo "Error fetching item names: " . mysqli_error($conn);
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="item_code">Lot No</label>
                                    <input type="text" class="form-control" id="item_code" name="item_code" value="" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="parent_category">Product Category</label>
                            <select class="form-control" id="parent_category" name="parent_category" required>
                                <option value="" selected>Select Product Category</option>
                                <!-- Options will be populated dynamically using JavaScript -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="sub_category">Product</label>
                            <select class="form-control" id="sub_category" name="sub_category" required>
                                <option value="" selected>Select Product</option>
                                <!-- Options will be populated dynamically using JavaScript -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="variety">Size</label>
                            <select class="form-control" id="variety" name="variety" required>
                                <option value="" selected>Select Size</option>
                                <!-- Options will be populated dynamically using JavaScript -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="variation_value">Unit</label>
                            <select class="form-control" id="variation_value" name="variation_value" required>
                                <option value="" selected>Select Unit</option>
                                <!-- Options will be populated dynamically using JavaScript -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="quantity_in_stock">Quantity in Stock</label>
                            <input type="number" class="form-control" id="quantity_in_stock" name="quantity_in_stock" required>
                        </div>

                        <div class="form-group">
                            <label for="purchase_date">Purchase Date</label>
                            <input type="date" class="form-control datepicker" value="<?= date('Y-m-d'); ?>" id="purchase_date" name="purchase_date" required>
                        </div>
                       <div class="form-group">
                            <label for="date_of_manufacture">Date of Manufacture</label>
                            <input type="date" class="form-control datepicker" id="date_of_manufacture" name="date_of_manufacture" required>
                        </div>
                        <div class="form-group">
                            <label for="expiry_date">Expiry Date</label>
                            <input type="date" class="form-control datepicker" id="expiry_date" name="expiry_date" required>
                        </div>
                        <div class="form-group">
                            <label for="invoice_number">Invoice Number (Optional)</label>
                            <input type="text" class="form-control" id="invoice_number" name="invoice_number">
                        </div>
                        <div class="form-group">
                            <label for="attachment">Attachment <small>(Optional)</small> (PDF or Image only)</label>
                            <input type="file" class="form-control-file" id="attachment" name="attachment" accept=".pdf, .jpg, .jpeg, .png">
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