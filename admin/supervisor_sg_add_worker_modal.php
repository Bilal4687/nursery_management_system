<!-- Bootstrap Modal -->
<div class="modal fade bd-example-modal-lg Project" id="add_sowing_model" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="assignHMModalLabel"> <i class="nav-icon  fas fa-plus m-1"></i>Add New Worker
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form action="actions/supervisor_sg/save_worker.php" method="post" enctype="multipart/form-data">

                    <div class="modal-body">
                        <h5>Worker Details:</h5>
                        <div class="row">
                            <!-- <div class="col-md-6">
                            <label for="">Lot no</label>
                            <input type="text" class="form-control" name="lot_no" id="lot_no" value="<?php echo $lot_no;?>"readonly required>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                <label for="">Lot sg id</label>
                                <input type="text" class="form-control" name="lot_sg_id" id="lot_sg_id" value="<?php echo $lot_sg_id;?>" readonly required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Lot Status</label>
                                <input type="text" class="form-control" name="lot_status" id="lot_status" value="<?php echo $lot_status;?>" readonly required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                <label for="">Working Date</label>
                                <input type="text" class="form-control" name="working_date" id="working_date" value="<?php echo date('d-M-Y'); ?>" readonly required>  
                                </div>
                            </div> -->
                            <div class="col-md-6 ">
                                <div class="form-group">
                                    <label for="">Name</label>
                                    <input type="text" class="form-control" name="lot_no" id="lot_no" value="<?php echo $lot_no;?>"hidden required>
                                    <input type="text" class="form-control" name="lot_sg_id" id="lot_sg_id" value="<?php echo $lot_sg_id;?>" hidden required>
                                    <input type="text" class="form-control" name="lot_status" id="lot_status" value="<?php echo $lot_status;?>" hidden required>
                                    <input type="text" class="form-control" name="working_date" id="working_date" value="<?php echo date('d-M-Y'); ?>" hidden required>
                                    <input type="text" class="form-control" name="worker_name" id="worker_name" required>
                                </div>
                            </div>
                            <div class="col-md-6 ">
                                <div class="form-group">
                                    <label for="">Working Hour</label>
                                    <select name="working_hr" id="working_hr" class="form-control" required>
                                        <option value=""  selected disabled> select</option>
                                        <option value="Full Day"> Full Day</option>
                                        <option value="Half Day"> Half Day</option>
                                    </select>
                                </div>
                            </div>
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