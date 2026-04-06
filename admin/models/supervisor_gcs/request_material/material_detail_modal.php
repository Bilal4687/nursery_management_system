<div class="modal fade MaterialDetailModal" id="MaterialDetailModal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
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
                                                    <h2 class=""><span><i class="fa-solid fa-hand-holding-hand m-1"></i></span>Request Material Details</h2>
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
                                                    <strong>Request Date :</strong>
                                                    <p class="text-muted created_at"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong> Shed :</strong>
                                                    <p class="text-muted shed"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Request For:</strong><br>
                                                    <p class="request_for"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Name :</strong>
                                                    <p class="text-muted item_name"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Variation:</strong>
                                                    <p class="text-muted variation"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Requested Quantity:</strong><br>
                                                    <p class="quantity_requested"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Item Used:</strong><br>
                                                    <p class="item_used"></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Item Remaining:</strong><br>
                                                    <p class="item_remaining"><span class="text-danger"></span></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Item Returned:</strong><br>
                                                    <p class="item_returned"><span class="text-danger"></span></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Request Status:</strong><br>
                                                    <p class="" id="request_status"><span class="badge badge-info"></span></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Item Used For:</strong>
                                                    <p id="item_used_for"></p>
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