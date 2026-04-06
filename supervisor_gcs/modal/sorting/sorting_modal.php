<div class="modal fade bd-example-modal-lg sorting_modal" id="sorting_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="assignHMModalLabel"> <i class="nav-icon  fas fa-plus m-1"></i>Sorting Detail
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
                                            Sorting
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

                                    <form id="sortingForm" enctype="multipart/form-data">
                                        <div class="modal-body">

                                            <div class="card-header curve-card">
                                                <h3 class="card-title"><img src="../assets/uploads/icons/12.png" alt="Icon" width="50" height="50" class="mr-2 mt-0">Sorting</h3>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <input type="hidden" id="lot_gcs_id" name="lot_gcs_id">
                                                        <label for="shed">Shed</label>
                                                        <input type="text" class="form-control" name="shed" id="shed" placeholder="Shed" disabled>
                                                        <input type="hidden" class="form-control" name="shed_to_store" id="shed_to_store" placeholder="Shed">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="bed">Select Bed</label>
                                                        <select name="bed[]" id="bed" class="select2 form-control" disabled multiple="multiple" data-placeholder="Select Bed" style="width: 100%;" required>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="lot_no">Lot Number</label>
                                                        <input type="text" class="form-control" name="lot_no_to_display" id="lot_no_to_display" placeholder="Lot Number" disabled>
                                                        <input type="hidden" class="form-control" name="lot_no" id="lot_no">
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="category">Category</label>
                                                        <input type="text" class="form-control" name="category" id="category" placeholder="Category" disabled>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="item_name">Item Name</label>
                                                        <input type="text" class="form-control" name="item_name" id="item_name" placeholder="Item Name" disabled>
                                                    </div>
                                                </div>


                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="total_tray">Tray Size</label>
                                                        <input type="text" class="form-control" name="tray_size" id="tray_size" placeholder="Total Tray" disabled>
                                                        <input type="hidden" class="form-control tray_size_for_display" name="tray_size_for_display" id="tray_size_for_display" placeholder="Total Tray">

                                                    </div>
                                                </div>

                                                <!-- <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="tray_taken">Tray Taken</label>
                                                        <input type="text" class="form-control" name="tray_taken" id="tray_taken" placeholder="Enter Tray Qty" required>
                                                    </div>
                                                </div> -->
                                                <div class="col-md-2">
                                                    <label for="total_tray">Total Tray</label>
                                                    <input type="text" class="form-control" name="total_tray" id="total_tray" placeholder="Total Tray" disabled>
                                                    <input type="hidden" class="form-control" name="total_tray_for_display" id="total_tray_for_display" placeholder="Total Tray">

                                                </div>
                                                <div class="col-md-2">
                                                    <label for="total_tray">Remaining Tray</label>
                                                    <input type="text" class="form-control" name="tray_qty_temp" id="tray_qty_temp" placeholder="Total Tray" disabled>
                                                    <input type="hidden" class="form-control" name="tray_qty_temp_for_display" id="tray_qty_temp_for_display" placeholder="Total Tray">

                                                </div>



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
                                                            <select name="worker_name" id="worker_name" class="form-control select2 mr-2" required>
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
                                            <div class="row mt-3" id="worker_table" style="display: none;">
                                                <div class="col-md-8 offset-md-2"> <!-- Offset-md-2 centers the column -->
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
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer text-center">
                <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                <button type="button" class="btn my-btn-primary-color curve-card" id="StartSortingProcessBtn">
                    <span id="StartSortingProcessText">Save</span>
                    <span id="StartSortingProcessLoader" class="d-none">
                        <i class="fas fa-spinner fa-spin"></i> Moving...
                    </span>
                </button>
            </div>
        </div>


    </div>
</div>