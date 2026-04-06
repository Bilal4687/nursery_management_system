<div class="modal fade bd-example-modal-sm add_variety_modal" id="add_variety_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="assignHMModalLabel"> <i class="nav-icon fas fa-plus m-1"></i>Add Variety</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form action="actions/Variety.php" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="category">Category</label>
               
                        </div>
                        <div class="form-group">
                            <label for="variety_name">Variety Name</label>
                            <input type="text" class="form-control" id="variety_name" name="variety_name" required>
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
