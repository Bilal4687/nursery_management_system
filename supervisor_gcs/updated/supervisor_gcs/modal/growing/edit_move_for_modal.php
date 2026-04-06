<div class="modal fade bd-example-modal-lg edit_move_for_modal" id="edit_move_for_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="assignHMModalLabel"> <i class="nav-icon  fas fa-plus m-1"></i>Edit Growing & Caring Detail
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
                                            <span><i class="fa-solid fa-pencil m-1"></i></span>
                                            Edit Growing & Caring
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

                                    <form id="edit_move_for_growing_form" enctype="multipart/form-data">
                                        <div class="modal-body">

                                            <div class="card-header curve-card">
                                                <h3 class="card-title"><img src="../assets/uploads/icons/Growing.png" alt="Icon" width="50" height="50" class="mr-2 mt-0">Growing & Caring</h3>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Lot No</label>
                                                        <input type="hidden" class="form-control" name="lot_sg_id" id="lot_sg_id" required>
                                                        <input type="hidden" class="form-control" name="lot_gcs_id" id="lot_gcs_id">
                                                        <input type="text" style="padding: 20px;" class="form-control" name="lot_no_for_display" id="lot_no_for_display" disabled>
                                                        <input type="hidden" class="form-control" name="lot_no" id="lot_no">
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
                                                        <label for="tray_size">Tray Size</label>
                                                        <input type="text" style="padding: 20px;" class="form-control" name="tray_size" id="tray_size" placeholder="Enter Tray Size" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="tray_qty">Tray Qty</label>
                                                        <input type="text" style="padding: 20px;" class="form-control" name="tray_qty" id="tray_qty" placeholder="Enter Tray Qty" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="transfered_to_shed">Transerferd to Shed Section</label>
                                                        <select name="transfered_to_shed" id="transfered_to_shed" class="custom-select">
                                                  
                                                        
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="bed_no">Select Bed</label>
                                                        <select name="bed_no" id="bed_no" class="custom-select">
                                                           
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="qty_moved_on_bed">Qty.Moved on Bed</label>
                                                        <input type="text" style="padding: 20px;" class="form-control" name="qty_moved_on_bed" id="qty_moved_on_bed" placeholder="Enter Move On Bed" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="lot_status">Lot Status</label>
                                                        <select name="lot_status" id="lot_status" class="custom-select status-dropdown">
                                                            <option value="Growing">Growing</option>
                                                            <option value="Caring">Caring</option>
                                                            <option value="Done">Done</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4"></div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="worker_name">Worker's Name</label>
                                                        <div class="input-group">
                                                            <input type="text" style="padding: 20px;" class="form-control" name="worker_name" id="worker_name" placeholder="Enter Worker Name" required>
                                                            <div class="input-group-append">
                                                                <button type="button" class="btn btn-primary btn-sm add_worker">Add Worker</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4"></div>


                                            </div>
                                            <div class="container">
                                                <div class="row justify-content-center">
                                                    <div class="col-md-8 text-center">
                                                        <strong>Worker's Name:</strong>
                                                        <table class="table table-bordered table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Worker Name</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="worker-table-body">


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
                <button type="button" class="btn my-btn-primary-color curve-card" id="editMoveForGrowingBtn">
                    <span id="editMoveForGrowingText">Edit</span>
                    <span id="editMoveForGrowingLoader" class="d-none">
                        <i class="fas fa-spinner fa-spin"></i> Moving...
                    </span>
                </button>
            </div>
        </div>


    </div>
</div>