<div class="modal fade bd-example-modal-lg growing_details_model" id="growing_details_model" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form action="actions/save_jobs.php" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row justify-content-center">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-md-9">
                                                    <h2 class=""><span><i class="fa-solid fa-hand-holding-hand m-1"></i></span>Growing & Caring Details</h2>
                                                </div>
                                                <div class="col-md-3 text-right">
                                                    <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="50" height="50" class="mr-2">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <strong>Sowing Date:</strong>
                                                    <p class="text-muted sowing_date"></p>
                                                </div>
                                                <!-- <div class="col-md-4">
                                                    <strong> Delivery Date:</strong>
                                                    <p class="text-muted delivery_date"></p>
                                                </div> -->
                                                <div class="col-md-4">
                                                    <strong>Batch No/Lot No:</strong>
                                                    <p class="text-muted lot_no"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Category :</strong>
                                                    <p class="text-muted category_name"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Item Name:</strong>
                                                    <p class="text-muted item_name"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Trey Cup Size:</strong>
                                                    <p class="text-muted tray_size"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Trey Qty:</strong>
                                                    <p class="text-muted tray_qty"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Date Of Movement :</strong>
                                                    <p class="text-muted date_of_movement"><span class="text-danger"></span></p>
                                                </div>
                                                <!-- <div class="col-md-4">
                                                    <strong>Transerferd to Shed Section:</strong>
                                                    <p class="text-muted transfered_to_shed"><span class="text-danger"></span></p>
                                                </div> -->
                                                <!-- <div class="col-md-4">
                                                    <strong>Bed No:</strong>
                                                    <div class="bed-details"></div>

                                                </div> -->
                                                <!-- <div class="col-md-4">
                                                    <strong>Qty.Moved on Bed:</strong>
                                                    <p class="text-muted qty_moved_on_bed"><span class="text-danger"></span></p>
                                                </div> -->
                                                <div class="col-md-4">
                                                    <strong>Batch Status:</strong>
                                                    <p class="text-muted" id="lot_status"><span class="badge" style="background-color: #a8cf45; color: white;"></span></p>
                                                </div>
                                            </div>

                                            <div class="container mt-3">
                                                <div class="row">
                                                    <div class="col-md-6 text-center" id="bed_table" style="visibility: hidden;">
                                                        <div class="card-body p-0">
                                                        <strong>Bed's Detail:</strong>
                                                            <table class="table table-sm mt-2 table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Sr No</th>
                                                                        <th>Unit</th>
                                                                        <th>Bed No</th>
                                                                        <th>Quantity</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="bedtableBody">
                                                                    <!-- Table Body Content -->
                                                                </tbody>
                                                                <tfoot>
                                                                    <tr>
                                                                        <th colspan="3">Total</th>
                                                                        <th id="totalQuantity">0</th>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 text-center">
                                                        <strong>Worker's Name:</strong>
                                                        <table class="table table-bordered table-sm mt-2">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Worker Name</th>
                                                                    <th>Working Hours</th>
                                                                    <!-- <th>Phase</th> -->
                                                                </tr>
                                                            </thead>
                                                            <tbody class="worker-table-body">


                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>