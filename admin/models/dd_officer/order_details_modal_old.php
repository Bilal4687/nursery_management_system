<!-- Bootstrap Modal -->
<div class="modal fade bd-example-modal-lg order_details_modal" id="order_details_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form action="actions/dd_officer/save_jobs.php" method="post" enctype="multipart/form-data">

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row justify-content-center">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-md-9">
                                                    <h2 class=""><span><i class="fas fa-shopping-cart m-1"></i></span>Order Details</h2>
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
                                                    <strong>Order Date & Time:</strong>
                                                    <p class="text-muted">2023-12-11 19:01 PM</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Order ID:</strong>
                                                    <p class="text-muted">#20580</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Customer Name:</strong>
                                                    <p class="text-muted">Suraj Pawar</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Customer Mobile:</strong>
                                                    <p class="text-muted">9999999999</p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Order Status:</strong>
                                                    <p class="text-muted"><span class="badge badge-warning">Inprogress</span></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong>Customer Address:</strong>
                                                    <p class="text-muted">Lorem ipsum, dolor sit amet consectetur adipisicing elit, non rem blanditiis.</p>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <table class="table table-bordered">
                                                    <thead>

                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>रोपांचे प्रकार :</td>
                                                            <td>दलही</td>
                                                        </tr>
                                                        <tr>
                                                            <td>रोपांची जात :</td>
                                                            <td>कांदा</td>
                                                        </tr>
                                                        <tr>
                                                            <td>रोपांची संख्या :</td>
                                                            <td>10</td>
                                                        </tr>
                                                        <tr>
                                                            <td>ऑर्डर दिनांक :</td>
                                                            <td>2023-12-12</td>
                                                        </tr>
                                                        <tr>
                                                            <td>डिलिव्हरी दिनांक :</td>
                                                            <td>2023-12-15</td>
                                                        </tr>
                                                        <tr>
                                                            <td>ऍडव्हान्स :</td>
                                                            <td>₹500</td>
                                                        </tr>
                                                    </tbody>
                                                </table>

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
            dropdownParent: $('#order_details_modal')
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