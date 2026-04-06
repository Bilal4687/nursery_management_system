<?php
$current_page = "Sowing & Germinating";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Sowing & Germinating</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Sowing & Germinating</li>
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
                                <li class="nav-item"><a class="nav-link active" href="#tableList" data-toggle="tab"><i class="fa-solid fa-seedling"></i>
                                    </a></li>
                                <li class="nav-item"><a class="nav-link" href="Sowing_Germinating.php">Sowing & Germinating List</a>
                                </li>

                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">

                                <form action="actions/dd_officer/edit_orders.php" method="post" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <div class="card-header curve-card">
                                            <h3 class="card-title"><img src="../assets/uploads/icons/Sowing.png" alt="Icon" width="50" height="50" class="mr-2"> Sowing </h3>
                                        </div>
                                        <div class="row mt-2">

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Batch No</label>
                                                    <input type="text" class="form-control" name="BatchNo" id="BatchNo" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label> Seed</label>
                                                <div class="input-group m-1">
                                                    <select id="Crop" name="Crop" class="select2 form-control" required>
                                                        <option disabled selected>Select Seed</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label> Seed Variety</label>
                                                <div class="input-group m-1">
                                                    <select id="variety" name="variety" class="select2 form-control" required>
                                                        <option disabled selected>Select Seed Variety</option>
                                                    </select>
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Seed Packets Size</label>
                                                    <input type="text" class="form-control" name="PacketsSize" id="PacketsSize" required>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Seed Packets Qty</label>
                                                    <input type="number" class="form-control" name="PacketsQty" id="PacketsQty" required>
                                                </div>
                                            </div>

                                            <!-- <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Trey Cup Size</label>
                                                    <input type="text" class="form-control" name="TreySize" id="TreySize" required>
                                                </div>
                                            </div> -->


                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Trey Qty</label>
                                                    <input type="number" class="form-control" name="TreyQty" id="TreyQty" required>
                                                </div>
                                            </div>



                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Sowing Date</label>
                                                    <input type="date" class="form-control" name="SowingDate" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Producation Qty</label>
                                                    <input type="number" class="form-control" name="ProducationQty" id="ProducationQty" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Delivery Date:</label>

                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">
                                                                <i class="far fa-calendar-alt"></i>
                                                            </span>
                                                        </div>
                                                        <input type="text" class="form-control float-right" id="reservation">
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="BatchStatus">Batch Status</label>
                                                    <select name="BatchStatus" id="BatchStatus" class="custom-select">
                                                        <option value="">Select Batch Status</option>
                                                        <option value="Sowing">Sowing</option>
                                                        <option value="Germinating">Germinating</option>
                                                        <option value="Growing">Growing</option>
                                                        <option value="Caring">Caring</option>
                                                        <option value="Sorting">Sorting</option>
                                                        <option value="Stocking">Stocking</option>
                                                        <option value="Dispatch">Dispatch</option>
                                                        <option value="Deliver">Deliver</option>
                                                    </select>
                                                </div>

                                            </div>

                                        </div>



                                    </div>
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