<!-- Bootstrap Modal -->
<div class="modal fade bd-example-modal-lg Project" id="add_job_model" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="assignHMModalLabel"> <i class="nav-icon  fas fa-plus m-1"></i>Add New Order
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form action="actions/supervisor_sg/save_jobs.php" method="post" enctype="multipart/form-data">

                    <div class="modal-body">

                        <div class="row">

                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Order No</label>
                                    <input type="text" class="form-control" name="OrderNo" id="OrderNo" readonly>
                                </div>
                            </div> -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Customer Name</label>
                                    <input type="text" class="form-control" name="name" id="name" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="">Customer Mobile</label>
                                    <input type="Mobile" class="form-control" name="mobile" required>
                                </div>
                            </div>

                            <!-- <div class="col-md-3">
                                <div class="form-group">
                                    <label class="">Date</label>
                                    <input type="date" value="<?php echo date('Y-m-d'); ?>" class="form-control" name="date" required>
                                </div>
                            </div> -->


                            <div class="col-sm-12">

                                <div class="form-group">
                                    <label>Customer Address</label>
                                    <textarea class="form-control" name="address" rows="2" placeholder="Enter ..."></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <table class="table table-bordered">
                                    <thead>

                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Types of plants (रोपांचे प्रकार) :</td>
                                            <td>
                                                <input type="text" class="form-control" placeholder="Type here .... (इथे टाईप करा ....)" name="Types_of_plants" id="Types_of_plants" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Plant Family (रोपांची जात) :</td>
                                            <td>
                                                <input type="text" class="form-control" name="PlantFamily" placeholder="Type here .... (इथे टाईप करा ....)" id="seedFamily" required>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Order Date (ऑर्डर दिनांक) :</td>
                                            <td>
                                                <input type="date" value="<?php echo date('Y-m-d'); ?>" class="form-control" name="OrderDate" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Delivery Date (डिलिव्हरी दिनांक) :</td>
                                            <td>
                                                <input type="date" class="form-control" name="DeliveryDate" required>
                                                <div class="text-sm" id="endDateError" style="color: red;"></div>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Plants Quantity (रोपांची संख्या) :</td>
                                            <td>
                                                <input type="number" class="form-control" placeholder="Type here .... (इथे टाईप करा ....)" name="PlantsQty" id="PlantsQty" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Price (मूल्य) :</td>
                                            <td>
                                                <input type="number" class="form-control" placeholder="₹" name="Price" id="Price" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Total Amount (एकूण रक्कम) :</td>
                                            <td>
                                                <input type="number" class="form-control" placeholder="₹" name="TotalAmount" id="TotalAmount" readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Advance Payment (ऍडव्हान्स) :</td>
                                            <td>
                                                <input type="number" class="form-control" placeholder="₹" name="AdvancePayment" id="AdvancePayment" required>
                                            </td>
                                        </tr>


                                        <tr>
                                            <td>Balance (शिल्लक) :</td>
                                            <td>
                                                <input type="number" class="form-control" placeholder="₹" name="Balance" id="Balance" readonly>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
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
    // Get references to the order date and delivery date input fields
    var orderDateInput = document.querySelector('input[name="OrderDate"]');
    var deliveryDateInput = document.querySelector('input[name="DeliveryDate"]');
    var endDateError = document.getElementById('endDateError');

    // Add an event listener to the delivery date input field
    deliveryDateInput.addEventListener('change', function() {
        // Get the selected order date and delivery date
        var orderDate = new Date(orderDateInput.value);
        var deliveryDate = new Date(deliveryDateInput.value);

        // Check if the delivery date is greater than the order date
        if (deliveryDate < orderDate) {
            // Display an error message
            endDateError.textContent = "Delivery date cannot be earlier than the order date!";
            deliveryDateInput.value = ""; // Clear the delivery date input field
        } else {
            // Clear the error message
            endDateError.textContent = "";
        }
    });
</script>

<script>
    $(document).ready(function() {
        // Initialize Select2 within the modal
        $('#vendor_id').select2({
            dropdownParent: $('#add_job_model')
        });
    });
</script>

<script>
    // Function to calculate Total Amount and Balance
    function calculateAmounts() {
        var plantsQty = parseFloat(document.getElementById('PlantsQty').value) || 0;
        var price = parseFloat(document.getElementById('Price').value) || 0;
        var advancePayment = parseFloat(document.getElementById('AdvancePayment').value) || 0;

        var totalAmount = plantsQty * price;
        var balance = totalAmount - advancePayment;

        // Display the calculated values
        document.getElementById('TotalAmount').value = totalAmount.toFixed(2);
        document.getElementById('Balance').value = balance.toFixed(2);
    }

    // Attach the function to input change events
    document.getElementById('PlantsQty').addEventListener('input', calculateAmounts);
    document.getElementById('Price').addEventListener('input', calculateAmounts);
    document.getElementById('AdvancePayment').addEventListener('input', calculateAmounts);

    // Initial calculation when the page loads
    calculateAmounts();
</script>