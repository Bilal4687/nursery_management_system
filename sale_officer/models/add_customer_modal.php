<!-- Add New Customer Modal -->
<div class="modal fade" id="add_customer_modal" tabindex="-1" role="dialog" aria-labelledby="addCustomerModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header">
                <h5 class="modal-title" id="addCustomerModalLabel">Add New Customer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="add_customer_form" method="post" action="actions/add_customer.php">
                    <div class="form-group">
                        <label for="customer_name">Name</label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                    </div>
                    <div class="form-group">
                        <label for="customer_mobile">Mobile Number</label>
                        <input type="text" class="form-control" id="customer_mobile" name="customer_mobile" required>
                    </div>
                    <div class="form-group">
                        <label for="alternate_customer_mobile">Alternate Mobile Number</label>
                        <input type="text" class="form-control" id="alternate_customer_mobile"
                            name="alternate_customer_mobile">
                    </div>
                    <div class="form-group">
                        <label for="customer_village">Village</label>
                        <input type="text" class="form-control" id="customer_village" name="customer_village" required>
                    </div>
                    <div class="form-group">
                        <label for="customer_taluka">Taluka</label>
                        <input type="text" class="form-control" id="customer_taluka" name="customer_taluka" required>
                    </div>
                    <div class="form-group">
                        <label for="customer_district">District</label>
                        <input type="text" class="form-control" id="customer_district" name="customer_district"
                            required>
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