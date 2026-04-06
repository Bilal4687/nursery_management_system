000000000000.........................<div class="modal fade bd-example-modal-lg request_material_modal" id="request_material_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="assignHMModalLabel"> <i class="nav-icon  fas fa-plus m-1"></i>Request New Material
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-9">
                                        <h2 class="">
                                            <span><i class="fa-solid fa-hand-holding-hand m-1"></i></span>
                                            Raise Request For Material
                                            <span class="badge badge-secondary m-0 lotbadge"></span>
                                        </h2>
                                    </div>

                                    <div class="col-md-4 text-right">
                                        <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="50" height="50" class="mr-2">
                                    </div>

                                </div>
                            </div>
                            <div class="card-body">
                                <form id="RaiseRequestForMaterial" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label>Select Lot Number</label>
                                                <div class="input-group m-1 mb-2">
                                                    <select id="lot_number" name="lot_number[]" class="select2 form-control" multiple="multiple" data-placeholder="Select Lot Numbers" style="width: 100%;" required>
                                                        <!-- Options will be populated dynamically using PHP -->
                                                        <?php
                                                        $supervisor_gcs_id = $_SESSION['user_id'];
                                                        $unit_value = $_SESSION['unit'];

                                                        // Fetch lot_no and item_name from lot_gcs__mapping table with the specified conditions
                                                      $sql = "SELECT gcs.lot_no, gcsm.lot_gcs_id, gcsm.unit, gcsm.lot_gcs_mapping_status, im.item_name
                                                        FROM lot_gcs__mapping gcsm
                                                        LEFT JOIN lot_gcs gcs ON gcsm.lot_gcs_id = gcs.lot_gcs_id
                                                        LEFT JOIN items_master im ON gcs.item_id = im.item_id
                                                        WHERE gcsm.lot_gcs_mapping_status = 'Growing In Progress' 
                                                        -- AND gcsm.unit = '$unit_value'
                                                        ";

                                                        $result = $conn->query($sql);

                                                        if ($result->num_rows > 0) {
                                                            // Output data of each row
                                                            while ($row = $result->fetch_assoc()) {
                                                                echo '<option value="' . $row['lot_no'] . '">' . $row['lot_no'] . ' - ' . $row['item_name'] . '</option>';
                                                            }
                                                        } else {
                                                            echo '<option disabled>No lot found</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>


                                            <div class="col-md-4">
                                                <label>Category</label>
                                                <div class="input-group m-1">
                                                    <select id="parent_category_id" name="parent_category_id" class="select2 form-control" required disabled>
                                                        <option disabled selected>Select Category</option>
                                                        <?php

                                                        // Fetch parent categories where parent_category_id is 0
                                                        $GetParentCategory = "SELECT category_id, category_name FROM items_categories WHERE parent_category_id = 0 AND category_name = 'Pestisides' OR category_name = 'Fertilizers'";
                                                        $result_GetParentCategory = $conn->query($GetParentCategory);

                                                        // Check if there are any rows fetched
                                                        if ($result_GetParentCategory->num_rows > 0) {
                                                            while ($row_GetParentCategory = $result_GetParentCategory->fetch_assoc()) {
                                                                // Output each parent category as an option
                                                                if ($row_GetParentCategory['category_id'] != 1 && $row_GetParentCategory['category_name'] != 'Seed') {
                                                                    echo '<option value="' . $row_GetParentCategory['category_id'] . '">' . $row_GetParentCategory['category_name'] . '</option>';
                                                                }
                                                            }
                                                        } else {
                                                            // If no parent categories found
                                                            echo '<option disabled>No parent categories found</option>';
                                                        }

                                                        // Close the database connection
                                                        $conn->close();
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>





                                            <div class="col-md-4">
                                                <div class="input-group m-1">
                                                    <label for="">Name</label>
                                                    <select id="category_name_select" name="category_name_select" class="select2 form-control" required>
                                                        <option disabled selected>Select Product Name</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label>Variety</label>
                                                <div class="input-group m-1">
                                                    <select id="product_variation" name="product_variation" class="select2 form-control" required>
                                                        <option disabled selected>Select Variation</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- <div class="col-md-4 mt-2">
                                                <label>Product Variation</label>
                                                <div class="input-group m-1">
                                                    <select id="product_variation" name="product_variation" class="select2 form-control" required>
                                                        <option disabled selected>Select Variation</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-4 mt-2">
                                                <label>Product Packet Size</label>
                                                <div class="input-group m-1">
                                                    <select id="product_packet_size" name="product_packet_size" class="select2 form-control" required>
                                                        <option disabled selected>Select Packet Size</option>
                                                    </select>
                                                </div>
                                            </div> -->


                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="">Quantity In Stock</label>
                                                    <input type="text" class="form-control" style="padding: 1.250rem 0.75rem;" name="quantity_in_stock" id="quantity_in_stock" placeholder="Material Quantity" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mt-1">
                                                    <label for="">Material Qty</label>
                                                    <input type="number" class="form-control" style="padding: 1.250rem 0.75rem;" name="quantity_requested" id="quantity_requested" placeholder="Enter Material Quantity" required>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn my-btn-primary-color curve-card raise-request-btn">Raise Request</button>
            </div>
        </div>


    </div>
</div>