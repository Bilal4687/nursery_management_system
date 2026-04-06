<div class="modal fade" id="editWorkerModal" tabindex="-1" role="dialog" aria-labelledby="editWorkerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="editWorkerModalLabel">Edit Worker Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editWorkerForm">
                    <input type="hidden" id="editWorkerId" name="worker_id">
                    <input type="hidden" id="editSortingId" name="sorting_id">
                    <div class="form-group">
                        <label for="editWorkerName">Worker's Name</label>
                        <input type="text" class="form-control" id="editWorkerName" name="worker_name">
                        
                    </div>
                    <div class="form-group">
                        <label for="editWorkingHours">Working Hours</label>
                        <select class="form-control" id="editWorkingHours" name="working_hours">
                            <!-- Populate options dynamically with fetched data -->
                        </select>
                    </div>
                    <!-- Add more fields as needed -->
                    <button type="button" class="btn my-btn-primary-color curve-card editWorkerBtn">Save Changes</button>
                    <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>