<!-- Bootstrap Modal -->
<div class="modal fade bd-example-modal-lg Project" id="add_sowing_model" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="assignHMModalLabel"> <i class="nav-icon  fas fa-plus m-1"></i>Add New Sowing
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form action="actions/supervisor_sg/save_sowings.php" method="post" enctype="multipart/form-data">

                    <div class="modal-body">
                        <h5>Sowing Details:</h5>
                        <div class="row">
                            <!-- <div class="col-md-6 ">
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
                            </div> -->
                            <hr>
                            <div class="col-md-6 ">
                                <div class="form-group">
                                    <label for="">Lot No</label>
                                    <input type="text" class="form-control" name="lot_no" id="lotNo" required>
                                </div>
                            </div>
                            <div class="col-md-6 ">
                                <div class="form-group">
                                    <label for="">Production Qty</label>
                                    <input type="text" class="form-control" name="total_production" id="total_production" required>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-3">

                            <div class="col-md-3">
                                <label>Seed</label>
                                <div class="input-group">
                                    <select id="seed_category" name="seed_id" class="select2 form-control" required>
                                        <option disabled selected>Select Seed</option>
                                        <?php
                                        // Your PHP code to fetch seed categories from the database
                                        // SQL query to fetch seed categories
                                        $sql = "SELECT category_id, category_name FROM items_categories WHERE parent_category_id = 1"; // Assuming the top-level category for seeds is 1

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

                            <div class="col-md-3">
                                <label> Seed Variety</label>
                                <div class="input-group">
                                    <select id="seed_item" name="seed_variety_id" class="select2 form-control" required>
                                        <option disabled selected>Select Seed Variety</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 ">
                                <label> Seed Packet Size</label>
                                <div class="input-group">
                                    <select id="seed_variation" name="packets_size" class="select2 form-control" required>
                                        <option disabled selected>Select Seed Packet Size</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 ">
                                <div class="form-group">
                                    <label for="">Seed Packets Qty</label>
                                    <input type="number" class="form-control" name="packets_qty" id="PacketsQty" required>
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

                            <div class="col-md-6">
                                <label for="">Trey Cup Size</label>
                                <div class="input-group">
                                    <select id="TreySize" name="tray_item_id" class="select2 form-control" required>
                                        <option disabled selected>Select Size</option>
                                        <option value="126 Big">126 Big</option>
                                        <option value="126 Small">126 Small</option>
                                        <option value="70 Cup">70 Cup</option>
                                        <option value="60 Cup">60 Cup</option>
                                        <option value="40 Cup">40 Cup</option>
                                        <option value="104 Cup">104 Cup</option>
                                        <option value="102 Cup">102 Cup</option>
                                        <option value="150 Cup">150 Cup</option>
                                        <option value="10 Cup">10 Cup</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6 ">
                                <div class="form-group">
                                    <label for="TreyQty">Trey Qty</label>
                                    <input type="number" class="form-control" name="tray_quantity_requested" id="TreyQty" required>
                                </div>
                            </div>

                        </div>
                        <hr>
                        <div class="row mt-3">

                            <!-- <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Delivery From</label>
                                    <input type="date" class="form-control" name="DeliveryFrom" required>
                                </div>
                            </div> -->

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Sowing Date</label>
                                    <input type="date" class="form-control" name="sowing_date" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Delivery Date</label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="far fa-calendar-alt"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control float-right" name="delivery_date" id="reservation" value="03/18/2024 - 04/03/2024">
                                    </div>
                                    <!-- /.input group -->
                                </div>
                            </div>
                            <!-- <div class="col-md-6">
                                <label for="lot_status">Lot Status</label>
                                <div class="input-group">
                                    <select id="lot_status" name="lot_status" class="form-control" required>
                                        <option disabled selected>Select Status</option>
                                        <option value="Sowing">Sowing</option>
                                        <option value="Germinating">Germinating</option>
                                        <option value="Done">Done</option>
                                    </select>
                                </div>
                            </div> -->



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
        $('#variety').select2({
            dropdownParent: $('#add_sowing_model')
        });
        $('#variety').select2({
            dropdownParent: $('#add_sowing_model')
        });
        $('#Crop').select2({
            dropdownParent: $('#add_sowing_model')
        });
        $('#TreySize').select2({
            dropdownParent: $('#add_sowing_model')
        });
    });

    //Date range picker
    $('#reservation').daterangepicker()
</script>