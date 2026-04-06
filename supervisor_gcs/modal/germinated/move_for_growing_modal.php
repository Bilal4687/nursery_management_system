<div class="modal fade bd-example-modal-lg" id="move_for_growing" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="assignHMModalLabel"> <i class="nav-icon  fas fa-plus m-1"></i>Germinated Detail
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
                                            <span><i class="nav-icon fa-solid fa-sort"></i></span>
                                            Move For Growing & Caring
                                            <span class="badge badge-secondary m-0 lotbadge"></span>
                                        </h2>
                                    </div>

                                    <div class="col-md-3 text-right">
                                        <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="50" height="50" class="mr-2">
                                        <!-- <span class="text-muted">icon.jpg</span> -->
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="tab-content">

                                    <form id="move_for_growing_form" enctype="multipart/form-data">
                                        <div class="modal-body">

                                            <div class="card-header curve-card">
                                                <h3 class="card-title"><img src="../assets/uploads/icons/Growing.png" alt="Icon" width="50" height="50" class="mr-2 mt-0">Growing & Caring</h3>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Lot No</label>
                                                        <input type="hidden" class="form-control" name="lot_sg_id" id="lot_sg_id">
                                                        <input type="text" style="padding: 20px;" class="form-control" name="lot_no_for_display" id="lot_no_for_display" disabled>
                                                        <input type="datetime-local" style="display : none;" id="sowing_date" name="sowing_date">
                                                        <input type="hidden" class="form-control" name="lot_no" id="lot_no">
                                                        <input type="hidden" class="form-control" name="item_id" id="item_id">
                                                        <input type="hidden" class="form-control" name="order_id" id="order_id">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="item_name">Variety Name</label>
                                                        <input type="text" style="padding: 20px;" class="form-control" disabled name="item_name_for_display" id="item_name_for_display" placeholder="Enter Tray Size" required>
                                                        <input type="hidden" style="padding: 20px;" class="form-control" name="item_name" id="item_name" placeholder="Enter Tray Size" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="tray_size">Tray Size</label>
                                                        <input type="text" style="padding: 20px;" class="form-control" disabled name="tray_size_for_display" id="tray_size_for_display" placeholder="Enter Tray Size" required>
                                                        <input type="hidden" style="padding: 20px;" class="form-control" name="tray_size" id="tray_size" placeholder="Enter Tray Size" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="tray_qty">Tray Qty</label>
                                                        <input type="hidden" style="padding: 20px;" class="form-control" name="tray_qty" id="tray_qty" placeholder="Enter Tray Qty" required>
                                                        <input type="text" style="padding: 20px;" class="form-control" disabled name="tray_qty_for_display" id="tray_qty_for_display" placeholder="Enter Tray Qty" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="DOM">Date Of Movement Crop</label>
                                                        <input type="date" style="padding: 20px;" class="form-control" name="date_of_movement_crop" id="date_of_movement_crop">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="transfered_to_shed">Transfered To Unit Section</label>
                                                        <select name="transfered_to_shed" id="transfered_to_shed" class="custom-select">
                                                            <option value="">Select Unit</option>
                                                            <option value="Unit 1">Unit 1</option>
                                                            <option value="Unit 2">Unit 2</option>
                                                            <option value="Unit 3">Unit 3</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="bed" id="bed_label">Select Section</label>
                                                        <select name="bed" id="bed" class="custom-select" disabled>
                                                            <option value="" selected>Select Bed</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="bed">Select Bed</label>
                                                        <select name="bed_no" id="bed_no" class="custom-select">
                                                            <option value="" disabled selected>Select Bed</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- <div class="col-md-3"></div> -->
                                                <div class="col-md-6" id="bed_table" style="visibility: hidden;">
                                                    <div class="card-body p-0">
                                                        <table class="table table-sm table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th>Sr No</th>
                                                                    <th>Unit</th>
                                                                    <th>Bed No</th>
                                                                    <th>Quantity</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="bedtableBody">
                                                                <!-- Table Body Content -->
                                                            </tbody>
                                                            <tfoot>
                                                                <tr>
                                                                    <th colspan="3">Total</th>
                                                                    <th id="totalQuantity">0</th>
                                                                    <th></th>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="col-md-3"></div>
                                                <div class="col-md-3">
                                                    <label for="qty_moved_on_bed" class="mr-2">Qty.Moved on Bed</label>
                                                    <div class="form-group d-flex align-items-center">
                                                        <input type="text" class="form-control mr-2" name="qty_moved_on_bed" id="qty_moved_on_bed" placeholder="Enter Move On Bed">
                                                        <button type="button" class="btn" style='background-color : #a8cf45; color : #fff' onclick="addRowForBed()"><i class="nav-icon fas fa-plus"></i></button>
                                                    </div>
                                                </div>

                                                <!-- Bed Table -->
                                            </div>

                                            <div class="row mt-2">

                                                <div class="col-md-3">
                                                    <!-- <div class="form-group">
                                                        <label for="lot_status">Lot Status</label>
                                                        <select name="lot_status" id="lot_status" class="custom-select">
                                                            <option value="">Select Lot Status</option>
                                                            <option value="Growing In Progress">Growing In Progress</option>
                                                            <option value="Growing Done">Growing Done</option>
                                                        </select>
                                                    </div> -->
                                                </div>

                                                <!-- <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="worker_name">Worker's Name</label>
                                                        <div class="input-group">
                                                            <input type="text" style="padding: 20px;" class="form-control" name="worker_name" id="worker_name" placeholder="Enter Worker Name">
                                                            <div class="input-group-append">
                                                                <button type="button" class="btn btn-primary btn-sm" onclick="addRow()">Add Worker</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> -->

                                                <div class="col-md-8">
                                                    <label for="worker_name">Worker's Name</label>
                                                    <div class="input-group d-flex align-items-center">
                                                        <?php
                                                        // Query to fetch worker names from workers table
                                                        $fetch_worker = "SELECT id, name FROM workers";
                                                        $result = $conn->query($fetch_worker);

                                                        // Close connection
                                                        $conn->close();
                                                        ?>
                                                        <!-- Worker Name Dropdown -->
                                                        <div class="col-md-4">
                                                            <select name="worker_name" id="worker_name" class="form-control mr-2" required>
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
                                                        </div>
                                                        <div class="col-md-3">

                                                            <!-- Working Hours Dropdown -->
                                                            <select name="working_hr" id="working_hr" class="form-control mr-2">
                                                                <option value="Full Day">Full Day</option>
                                                                <option value="Half Day">Half Day</option>
                                                            </select>

                                                        </div>
                                                            <!-- Add Worker Button -->
                                                            <div class="input-group-append">
                                                                <button type="button" class="btn btn-primary btn-sm" onclick="addRow()">Add Worker</button>
                                                            </div>
                                                    </div>
                                                </div>


                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-3"></div>
                                                <div class="col-md-6" id="worker_table" style="display: none;">
                                                    <div class="card-body p-0">
                                                        <table class="table table-sm table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Worker's Name</th>
                                                                    <th>Working Hours</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tableBody">
                                                                <!-- Table Body Content -->
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="col-md-3"></div>
                                            </div>


                                        </div>
                                        <div class="card-footer text-center">
                                            <a type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</a>
                                            <button type="submit" class="btn my-btn-primary-color curve-card" id="moveForGrowingBtn">
                                                <span id="moveForGrowingText">Move For Growing</span>
                                                <span id="moveForGrowingLoader" class="d-none">
                                                    <i class="fas fa-spinner fa-spin"></i> Moving...
                                                </span>
                                            </button>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>


    </div>
</div>