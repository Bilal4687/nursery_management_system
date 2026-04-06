<div class="modal fade" id="ManageMaterialModal" tabindex="-1" role="dialog" aria-labelledby="ManageMaterialModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="assignHMModalLabel"> <i class="nav-icon fas fa fa-tasks m-1"></i>Manage Material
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
                                            <span><i class="fa-solid fa fa-tasks m-1"></i></span>
                                            Manage Material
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
                                <form id="useMaterial" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <div class="row">

                                            <div class="col-md-12">
                                                <div class="form-group mt-1">
                                                    <label for="">Shed</label>
                                                    <input type="hidden" value="" class="form-control request_id" name="request_id" id="request_id">
                                                    <input type="text" disabled class="form-control shed_for_display" name="shed_for_display" id="shed_for_display">
                                                    <input type="hidden" class="form-control shed_for_fetching_lot_no" name="shed_for_fetching_lot_no" id="shed_for_fetching_lot_no">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group mt-1">
                                                    <label for="">Name</label>
                                                    <input type="hidden" value="" class="form-control request_id" name="request_id" id="request_id">
                                                    <input type="text" disabled class="form-control product_name" name="product_name" id="product_name">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="">Variation Type</label>
                                                    <input type="text" disabled class="form-control product_variation" name="product_variation" id="product_variation">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-1">
                                                    <label for="">Unit</label>
                                                    <input type="text" disabled class="form-control product_packet_size" name="product_packet_size" id="product_packet_size">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group mt-1">
                                                    <label for="">Material Qty</label>
                                                    <input type="text" disabled class="form-control quantity_requested" name="quantity_requested" id="quantity_requested">
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-2">
                                                <div class="d-flex justify-content-between">
                                                    <div class="col-md-9">
                                                        <div class="form-group">
                                                            <label for="">Remaining Material Qty</label>
                                                            <input type="text" disabled class="form-control item_remaining" style="padding: 1.250rem 0.75rem;" name="item_remaining" id="item_remaining" placeholder="Enter Material Quantity" required>
                                                            <input type="hidden" class="form-control item_remaining" style="padding: 1.250rem 0.75rem;" name="item_remaining_for_store" id="item_remaining_for_store" placeholder="Enter Material Quantity" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label for="" class="hidden-label">Qty</label>
                                                        <button type="button" class="btn my-btn-primary-color curve-card material_return_btn">Return</button>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group mt-1">
                                                    <label for="">Use Material Qty</label>
                                                    <input type="number" class="form-control item_used" name="item_used" id="item_used" placeholder="Enter Material Qty">
                                                    <span id="item_used_error"></span>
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
                <button type="button" class="btn my-btn-primary-color curve-card material_use_btn">Save</button>
            </div>
        </div>
    </div>
</div>