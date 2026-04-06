<!-- Bootstrap Modal -->
<div class="modal fade bd-example-modal-lg" id="sorting_details_model" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form action="actions/supervisor_gcs/save_jobs.php" method="post" enctype="multipart/form-data">

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row justify-content-center">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-md-9">
                                                    <h2 class=""><span><i class="nav-icon fa-solid fa-sort m-1"></i></span>Sorting</h2>
                                                </div>
                                                <div class="col-md-3 text-right">
                                                    <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="50" height="50" class="mr-2">
                                                    <!-- <span class="text-muted">icon.jpg</span> -->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <strong>Sorted Date:</strong>
                                                    <p class="text-muted date_sorted"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong> Shed</strong>
                                                    <p class="text-muted transfered_to_shed"> </p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Batch Status:</strong>
                                                    <p class="text-muted"><span class="badge lot_status"></span></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Lot No : </strong>
                                                    <p class="text-muted lot_no"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Seed :</strong>
                                                    <p class="text-muted category_name"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Seed Variety:</strong>
                                                    <p class="text-muted item_name"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Tray Size:</strong>
                                                    <p class="text-muted tray_size"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Tray Qty:</strong>
                                                    <p class="text-muted tray_qty"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Tray Taken:</strong>
                                                    <p class="text-muted tray_taken"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong> Grade-A :</strong>
                                                    <p class="text-muted quality_a"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong> Without Sorting :</strong>
                                                    <p class="text-muted quality_b"><span class="text-danger">Not Updated</span></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong> Wastage :</strong>
                                                    <p class="text-muted wastage"><span class="text-danger">Not Updated</span></p>
                                                </div>

                                                <div class="col-md-4">
                                                    <strong> Dispatch Qty :</strong><br>
                                                    <p class="badge dispatch_qty" style="background-color : #a8cf45; color : #fff"></p>
                                                </div>

                                                <!-- <div class="col-md-4">
                                                    <strong>Bed</strong>
                                                    <p class="text-muted bed_no"></p>
                                                    <div class="bed-details"></div>

                                                </div>     -->

                                                <div class="container">
                                                    <div class="row justify-content-center">
                                                        <div class="col-md-8 text-center">
                                                            <strong>Worker's Name:</strong>
                                                            <table class="table table-bordered table-sm mt-2">
                                                                <thead>
                                                                    <tr>
                                                                        <th>#</th>
                                                                        <th>Worker Name</th>
                                                                        <th>Working hours</th>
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
                        </div>


                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>