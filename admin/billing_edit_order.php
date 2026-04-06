<?php
$current_page = "Orders";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Orders</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Orders</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- curve-card -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card curve-card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#tableList" data-toggle="tab"><i class="fas fa-shopping-cart"></i>
                                    </a></li>
                                <li class="nav-item"><a class="nav-link" href="orders.php">Orders List</a>
                                </li>

                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">

                                <form action="actions/billing_edit_orders.php" method="post" enctype="multipart/form-data">

                                    <!-- <div class="card-header ">
                                        <h3 class="card-title text-center">

                                            <strong> Edit Orders:</strong>
                                        </h3>
                                    </div> -->
                                    <div class="card-body">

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

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label class="">Customer Mobile</label>
                                                        <input type="Mobile" class="form-control" name="mobile" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="OrderStatus">Order Status</label>
                                                        <select name="OrderStatus" id="OrderStatus" class="custom-select">
                                                            <option value="New Order">New Order</option>
                                                            <option value="Inprogress">Inprogress</option>
                                                            <option value="Completed">Completed</option>
                                                            <option value="Cancelled">Cancelled</option>
                                                        </select>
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
                                                                    <input type="text" class="form-control" placeholder="Types of plants Type here ...." name="Types_of_plants" id="Types_of_plants" required>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Plant Family (रोपांची जात) :</td>
                                                                <td>
                                                                    <input type="text" class="form-control" name="PlantFamily" placeholder="Plant Family Type here ..." id="seedFamily" required>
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
                                                                    <input type="number" class="form-control" placeholder="Plants Quantity Type here ..." name="PlantsQty" id="PlantsQty" required>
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

                                    </div>
                                    <!-- /.card-body -->
                                    <div class="card-footer text-center">
                                        <button onclick="history.back()" type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                                        <button type="submit" class="btn my-btn-primary-color curve-card" id="editMemberBtn">
                                            <span id="">Save Changes</span>

                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>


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