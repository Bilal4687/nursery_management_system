<div class="modal fade bd-example-modal-lg" id="sorting_quality_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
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

                                    <form id="UpdateSortingQualityWise" enctype="multipart/form-data">
                                        <div class="modal-body">

                                            <div class="card-header curve-card">
                                                <h3 class="card-title"><img src="../assets/uploads/icons/Sorting.png" alt="Icon" width="50" height="50" class="mr-2"> Sorting </h3>
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="">Lot No</label>
                                                        <input type="text" class="form-control" name="lot_no_to_display1" id="lot_no_to_display1" disabled>
                                                        <input type="hidden" class="form-control" name="lot_no1" id="lot_no1">
                                                        <input type="hidden" class="form-control" name="sorting_id" id="sorting_id">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="">Tray Taken</label>
                                                        <input type="text" class="form-control" name="tray_taken1" id="tray_taken1" disabled>
                                                        <input type="hidden" class="form-control" name="tray_taken" id="tray_taken">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="">Grade A</label>
                                                        <input type="number" class="form-control" name="quality_a" id="quality_a" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="">Wastage</label>
                                                        <input type="number" class="form-control" name="wastage" id="wastage" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="">Without Sorting</label>
                                                        <input type="number" class="form-control" name="quality_b_for_display" id="quality_b_for_display" required disabled>
                                                        <input type="hidden" class="form-control" name="quality_b" id="quality_b" required>
                                                    </div>
                                                </div>

                                            </div>

                                            <!-- <div class="row">
                                                
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="lot_status">Lot Status</label>
                                                        <select name="lot_status" id="lot_status" class="custom-select">
                                                            <option value="">Select Lot Status</option>
                                                            <option value="Sorting">Sorted</option>
                                                            <option value="Done">Done</option>
                                                            <option value="Ready To Deliver">Ready To Deliver</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="worker_name">Worker's Name</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="worker_name1" id="worker_name1" placeholder="Enter Worker Name" required>
                                                            <div class="input-group-append">
                                                                <button type="button" class="btn btn-primary btn-sm" onclick="addRow1()">Add Worker</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div> -->

                                            <!-- <div class="row mt-3" id="worker_table1" style="display: none;">
                                                <div class="col-md-8 offset-md-2">
                                                    <div class="card-body p-0">
                                                        <table class="table table-sm table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th>Sr No</th>
                                                                    <th>Worker's Name</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="tableBody1">
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div> -->
                                            <div class="container">
                                                <div class="row justify-content-center">
                                                    <div class="col-md-8 text-center">
                                                        <strong>Worker's Name:</strong>
                                                        <table class="table table-bordered table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Worker Name</th>
                                                                    <th>Worker Hours</th>
                                                                    <!-- <th>Action</th> -->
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
                <button type="button" class="btn my-btn-primary-color curve-card" id="SortQualityWiseBtn">
                    <span id="SortQualityWiseText">Update</span>
                    <span id="SortQualityWiseLoader" class="d-none">
                        <i class="fas fa-spinner fa-spin"></i> Moving...
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>