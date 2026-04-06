<style>
    .utr-field {
        display: none;
    }

    /* Toggle Switch Container */
    .switch {
        position: relative;
        display: inline-block;
        width: 34px;
        height: 20px;
    }

    /* Hide default checkbox */
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    /* Slider */
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 20px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 12px;
        width: 12px;
        border-radius: 50%;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
    }

    /* Checked slider */
    input:checked+.slider {
        background-color: #4CAF50;
        /* Green color when checked */
    }

    input:checked+.slider:before {
        transform: translateX(14px);
    }

    /* Rounded slider */
    .slider.round {
        border-radius: 34px;
    }

    .slider.round:before {
        border-radius: 50%;
    }


    .highlighted-row {
        background-color: #d4edda;
        transition: background-color 0.5s ease, opacity 0.5s ease;
        opacity: 1;
    }

    .fade-out {
        opacity: 1.5;
        /* Adjust this as needed */
    }
</style>
<!-- Bootstrap Modal -->
<div class="modal fade bd-example-modal-lg Project" id="add_order_model" tabindex="-1" role="dialog"
    aria-labelledby="mySmallModalLabel" aria-hidden="true">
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

                <form action="actions/save_order.php" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">

                            <div class="col-md">
                                <h6>Customer Details</h6>
                            </div>
                            <div class="col-md-auto">
                                <a href="Customers.php" class="btn btn-sm btn-primary " data-toggle="tooltip"
                                    data-placement="top" title="Add New Customer">
                                    New Customer
                                </a>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Customer Name</label>
                                    <select class="form-control" name="name" id="name" style="width: 100%;" required>
                                        <option value="" selected>Select Customer Name</option>

                                        <?php
                                        // Fetch and display customer names from the database
                                        $sql = "SELECT * FROM customers ORDER BY `customer_id` DESC";
                                        $result = mysqli_query($conn, $sql);

                                        if (mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                echo '<option value="' . $row['customer_name'] . '" data-id="' . $row['customer_id'] . '">' . $row['customer_name'] . '</option>';
                                            }
                                        } else {
                                            echo '<option value="">No customers found</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mobile">Customer Mobile</label>
                                    <input type="text" class="form-control" name="mobile" id="mobile" required readonly>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="address">Customer Address</label>
                                    <textarea class="form-control" name="address" id="address" rows="2"
                                        readonly></textarea>
                                </div>
                            </div>
                        </div>

                        <h6>Order Item Details</h6>
                        <hr>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td>Types of Plants (रोपांचे प्रकार) :</td>
                                        <td>
                                            <select class="form-control" id="sub_category" name="sub_category"
                                                onchange="fetchItems(this.value)" required>
                                                <option value="" selected>Select Types of Plants</option>
                                                <?php
                                                // Fetch and display child categories dynamically from the database
                                                $sql = "SELECT category_id, category_name FROM items_categories WHERE parent_category_id IN (?, ?)";
                                                $stmt = $conn->prepare($sql);
                                                $parentCategoryId1 = 1;
                                                $parentCategoryId2 = 54;
                                                $stmt->bind_param("ii", $parentCategoryId1, $parentCategoryId2);
                                                $stmt->execute();
                                                $result = $stmt->get_result();

                                                if ($result && $result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        echo '<option value="' . $row["category_id"] . '">' . $row["category_name"] . '</option>';
                                                    }
                                                } else {
                                                    echo '<option value="" disabled>No Types of Plants Found</option>';
                                                }
                                                ?>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Plant Family (रोपांचे जात) :</td>
                                        <td>
                                            <div class="form-group">
                                                <select class="form-control" id="item_name" name="item_name" required>
                                                    <option value="" selected>Select Item</option>
                                                </select>
                                            </div>
                                        </td>
                                        <!-- <input type="text" class="form-control" name="Types_of_plants" id="Types_of_plants" required> -->
                                    </tr>

                                    <tr>
                                        <td>Order Date (ऑर्डर दिनांक) :</td>
                                        <td><input type="date" class="form-control" name="OrderDate" id="OrderDate"
                                                value="<?php echo date('Y-m-d'); ?>" required></td>
                                    </tr>
                                    <tr>
                                        <td>Sowing Date (पेरणी दिनांक) :</td>
                                        <td>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="far fa-calendar-alt"></i>
                                                    </span>
                                                </div>
                                                <input type="date" class="form-control float-right" name="sowing_date"
                                                    id="sowing_date" required onchange="calculateTentativeDate()">
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Delivery Date -->
                                    <tr>
                                        <td>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label style="font-weight: 500;" for="alertSwitch">Delivery Date
                                                        (डलिव्हरी दिनांक)</label>
                                                </div>
                                                <div class="col-md-4 text-right">
                                                    <div class="form-check d-flex align-items-center">
                                                        <label class="mr-2" style="font-weight: 500;" for="">Instant
                                                            Delivery</label>
                                                        <label class="switch" title="Create Pre Bill">
                                                            <input class="form-check-input delivery-date-toggle"
                                                                type="checkbox" name="delivery-date-toggle"
                                                                id="delivery-date-toggle">
                                                            <span class="slider round"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">
                                                        <i class="far fa-calendar-alt"></i>
                                                    </span>
                                                </div>
                                                <input type="text" class="form-control float-right" name="DeliveryDate"
                                                    id="reservation" disabled>
                                                <input style="display: none;" type="text"
                                                    class="form-control float-right"
                                                    name="DeliveryDateForTakingFromBUffer"
                                                    id="DeliveryDateForTakingFromBUffer">
                                                <input type="hidden" class="form-control float-right"
                                                    name="DeliveryDateToStore" id="reservation_to_store">
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Plants Quantity (रोपांची संख्या) :</td>
                                        <td><input type="number" class="form-control" name="PlantsQty" id="PlantsQty"
                                                required step="any"></td>
                                    </tr>
                                    <tr>
                                        <td>Delivery Mode (पोहोच/जागेवर) :</td>
                                        <td>
                                            <select class="form-control" name="delivery_mode" id="delivery_mode"
                                                required>
                                                <option value="" selected>Select Delivery Mode</option>
                                                <option value="With Delivery">जागेवर </option>
                                                <option value="Without Delivery">पोहोच</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Price (मूलय) :</td>
                                        <td><input type="number" class="form-control" name="Price" id="Price" required
                                                step="any"></td>
                                    </tr>
                                    <tr id="transport_charges_row" style="display: none;">
                                        <td>Transport Charges (वाहतूक शुल्क) :</td>
                                        <td><input type="number" class="form-control" name="transport_charges"
                                                id="transport_charges" required step="any" value="0"></td>
                                    </tr>
                                    <tr>
                                        <td>Total Amount (एकूण रक्कम) :</td>
                                        <td><input type="number" class="form-control" name="TotalAmount"
                                                id="TotalAmount" readonly step="any"></td>
                                    </tr>
                                    <tr>
                                        <td>Advance Payment (ऍडव्हान्स) :</td>
                                        <td><input type="number" class="form-control" name="AdvancePayment"
                                                id="AdvancePayment" required step="any"></td>
                                    </tr>
                                    <tr>
                                        <td>Payment Mode (पेमेंट मोड) :</td>
                                        <td>
                                            <select class="form-control" name="PaymentMode" id="PaymentMode" required
                                                onchange="toggleUtrField()">
                                                <option value="">Select Payment Mode</option>
                                                <option value="Cash">Cash</option>
                                                <option value="UPI">UPI</option>
                                                <option value="NetBanking">Net Banking</option>
                                                <option value="Cheque">Cheque</option>
                                            </select>
                                        </td>
                                    </tr>

                                    <tr class="utr-field" id="utrRow" style="display: none;">
                                        <td>UTR / Cheque No :</td>
                                        <td><input type="text" class="form-control" name="UTRNo" id="UTRNo"
                                                placeholder="Enter UTR Number"></td>
                                    </tr>

                                    <tr class="cheque-field" id="chequeRow" style="display: none;">
                                        <td>UTR / Cheque No :</td>
                                        <td><input type="text" class="form-control" name="chequeNo" id="chequeNo"
                                                placeholder="Enter Cheque Number"></td>
                                    </tr>

                                    <tr>
                                        <td>Balance (शिल्लक) :</td>
                                        <td><input type="number" class="form-control" name="Balance" id="Balance"
                                                readonly></td>
                                    </tr>
                                </tbody>
                            </table>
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
    function toggleUtrField() {
        var paymentMode = document.getElementById("PaymentMode").value;
        var utrRow = document.getElementById("utrRow");
        var chequeRow = document.getElementById("chequeRow");

        var utrInput = document.getElementById("UTRNo");
        var chequeNoInput = document.getElementById("chequeNo");

        if (paymentMode === "Cash") {
            // Reset all input field values
            utrInput.value = "";
            chequeNoInput.value = "";
            utrRow.style.display = "none";
            chequeRow.style.display = "none";
        } else if (paymentMode === "Cheque") {
            // Reset UTR input field value
            utrInput.value = "";
            utrRow.style.display = "none";
            chequeRow.style.display = "table-row";

        } else if (paymentMode === "UPI" || paymentMode === "NetBanking") {
            // Reset cheque input field value
            chequeNoInput.value = "";
            utrRow.style.display = "table-row";
            chequeRow.style.display = "none";
        } else {
            utrRow.style.display = "none";
            chequeRow.style.display = "none";
        }
    }
</script>
<script>
    // Get references to the order date and delivery date input fields
    var orderDateInput = document.querySelector('input[name="OrderDate"]');
    var deliveryDateInput = document.querySelector('input[name="DeliveryDate"]');
    var endDateError = document.getElementById('endDateError');

    // Add an event listener to the delivery date input field
    deliveryDateInput.addEventListener('change', function () {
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
    // // Function to round the total amount according to the specified scenario
    // function roundTotalAmount(totalAmount) {
    //     var integerPart = Math.floor(totalAmount);
    //     var decimalPart = totalAmount - integerPart;

    //     if (decimalPart < 0.5) {
    //         return integerPart;
    //     } else {
    //         return integerPart + 1;
    //     }
    // }

    // // Function to calculate Total Amount and Balance
    // function calculateAmounts() {
    //     var plantsQty = parseFloat(document.getElementById('PlantsQty').value) || 0;
    //     var price = parseFloat(document.getElementById('Price').value) || 0;
    //     var advancePayment = parseFloat(document.getElementById('AdvancePayment').value) || 0;
    //     var transportCharges = parseFloat(document.getElementById('transport_charges').value) || 0;

    //     var totalAmount = (plantsQty * price) + transportCharges;
    //     var roundedTotalAmount = roundTotalAmount(totalAmount);
    //     var balance = roundedTotalAmount - advancePayment;

    //     // Display the calculated values
    //     document.getElementById('TotalAmount').value = roundedTotalAmount.toFixed(2);
    //     document.getElementById('Balance').value = balance.toFixed(2);
    // }

    //      // Event listener to show/hide transport charges based on delivery mode
    //      document.getElementById('delivery_mode').addEventListener('change', function() {
    //         if (this.value === 'With Delivery') {
    //             document.getElementById('transport_charges_row').style.display = '';
    //         } else {
    //             document.getElementById('transport_charges_row').style.display = 'none';
    //             document.getElementById('transport_charges').value = 0;
    //             calculateAmounts(); // Recalculate amounts after setting transport charges to 0
    //         }
    //     });


    // // Attach the function to input change events
    // document.getElementById('PlantsQty').addEventListener('input', calculateAmounts);
    // document.getElementById('Price').addEventListener('input', calculateAmounts);
    // document.getElementById('AdvancePayment').addEventListener('input', calculateAmounts);
    // document.getElementById('transport_charges').addEventListener('input', calculateAmounts);

    //  // Initial visibility of transport charges row
    //  if (document.getElementById('delivery_mode').value === 'With Delivery') {
    //         document.getElementById('transport_charges_row').style.display = '';
    //     } else {
    //         document.getElementById('transport_charges_row').style.display = 'none';
    //     }

    // // Initial calculation when the page loads
    // calculateAmounts();

    // Function to round the total amount according to the specified scenario
    function roundTotalAmount(totalAmount) {
        var remainder = totalAmount % 10;

        if (remainder > 0 && remainder < 10) {
            return totalAmount - remainder;
        } else if (remainder === 0) {
            return totalAmount;
        }
    }

    // Function to calculate Total Amount and Balance
    function calculateAmounts() {
        var plantsQty = parseFloat(document.getElementById('PlantsQty').value) || 0;
        var price = parseFloat(document.getElementById('Price').value) || 0;
        var advancePayment = parseFloat(document.getElementById('AdvancePayment').value) || 0;
        var transportCharges = parseFloat(document.getElementById('transport_charges').value) || 0;

        var totalAmount = (plantsQty * price) + transportCharges;
        var roundedTotalAmount = roundTotalAmount(totalAmount);
        var balance = roundedTotalAmount - advancePayment;

        // Display the calculated values
        document.getElementById('TotalAmount').value = roundedTotalAmount.toFixed(2);
        document.getElementById('Balance').value = balance.toFixed(2);
    }

    // Event listener to show/hide transport charges based on delivery mode
    document.getElementById('delivery_mode').addEventListener('change', function () {
        if (this.value === 'With Delivery') {
            document.getElementById('transport_charges_row').style.display = '';
        } else {
            document.getElementById('transport_charges_row').style.display = 'none';
            document.getElementById('transport_charges').value = 0;
            calculateAmounts(); // Recalculate amounts after setting transport charges to 0
        }
    });

    // Attach the function to input change events
    document.getElementById('PlantsQty').addEventListener('input', calculateAmounts);
    document.getElementById('Price').addEventListener('input', calculateAmounts);
    document.getElementById('AdvancePayment').addEventListener('input', calculateAmounts);
    document.getElementById('transport_charges').addEventListener('input', calculateAmounts);

    // Initial visibility of transport charges row
    if (document.getElementById('delivery_mode').value === 'With Delivery') {
        document.getElementById('transport_charges_row').style.display = '';
    } else {
        document.getElementById('transport_charges_row').style.display = 'none';
    }

    // Initial calculation when the page loads
    calculateAmounts();
</script>

<script>
    // Mapping of sub_category names to processing days
    // Mapping of sub_category names to processing days
    const subCategoryDays = {
        'Marigold': 30, //ok
        'Chilli': 35, // Special handling for Chilli
        'Watermelon': 30, //ok
        'Broccoli': 25, //ok
        'Cabbage': 25, //ok
        'Capsicum': 25, //ok //old 30,
        'Cucumber': 30, //ok// old 20,
        'Drum Stick': 30,
        'Muskmelon': 25,
        'Daisy': 25,
        'Tomato': 25,
        'Cauliflower': 25,
        'Brinjal': 25, //ok, 30 old
        'Bitter Gourd': 25,
        'Zukini': 25,
        'Taur': 30,
        'Papya': 40
    };

    // Helper function to format the date as 'DD-MMM-YYYY'
    function formatDate(date) {
        const options = {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        };
        return date.toLocaleDateString('en-GB', options).replace(/ /g, '-');
    }

    // Function to calculate and set the tentative delivery date range
    function calculateTentativeDate() {
        const subCategory = document.getElementById('sub_category').selectedOptions[0].text;
        const sowingDate = document.getElementById('sowing_date').value;

        if (!sowingDate || !subCategoryDays[subCategory]) {
            return;
        }

        const sowingDateObj = new Date(sowingDate);
        const sowingDay = sowingDateObj.getDate();
        const sowingMonth = sowingDateObj.getMonth(); // Month is 0-indexed in JavaScript
        const sowingYear = sowingDateObj.getFullYear();

        const daysToAdd = subCategoryDays[subCategory];

        let startDay, endDay, deliveryMonthOffset = 0;

        // Special case for Chilli or other categories that need next month for early days
        // if (subCategory === 'Chilli' || subCategory === 'Capsicum') { //old
        if (subCategory === 'Chilli' || subCategory === 'Capsicum') {
            if (sowingDay >= 1 && sowingDay <= 5) {
                startDay = 11;
                endDay = 15;
                deliveryMonthOffset = 1; // Move to next month for this case
            } else if (sowingDay >= 6 && sowingDay <= 10) {
                startDay = 16;
                endDay = 20;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 11 && sowingDay <= 15) {
                startDay = 21;
                endDay = 25;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 16 && sowingDay <= 20) {
                startDay = 26;
                endDay = 30;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 21 && sowingDay <= 25) {
                startDay = 1;
                endDay = 5;
                deliveryMonthOffset = 2;
            } else if (sowingDay >= 26 && sowingDay <= 31) {
                startDay = 6;
                endDay = 10;
                deliveryMonthOffset = 2;
            }
        } else if (subCategory === 'Cucumber1') { //Cucumber
            if (sowingDay >= 1 && sowingDay <= 5) {
                startDay = 16;
                endDay = 20;
                // deliveryMonthOffset = 0; // Move to next month for this case
            } else if (sowingDay >= 6 && sowingDay <= 10) {
                startDay = 21;
                endDay = 25;
                // deliveryMonthOffset = 0;
            } else if (sowingDay >= 11 && sowingDay <= 15) {
                startDay = 26;
                endDay = 30;
                // deliveryMonthOffset = 0;
            } else if (sowingDay >= 16 && sowingDay <= 20) {
                startDay = 1;
                endDay = 5;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 21 && sowingDay <= 25) {
                startDay = 6;
                endDay = 10;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 26 && sowingDay <= 31) {
                startDay = 11;
                endDay = 15;
                deliveryMonthOffset = 1;
            }
        }
        else if (subCategory === 'Bitter Gourd1') { //Bitter Gourd
            if (sowingDay >= 1 && sowingDay <= 5) {
                startDay = 21;
                endDay = 25;
                // deliveryMonthOffset = 0; // Move to next month for this case
            } else if (sowingDay >= 6 && sowingDay <= 10) {
                startDay = 26;
                endDay = 30;
                deliveryMonthOffset = 0;
            } else if (sowingDay >= 11 && sowingDay <= 15) {
                startDay = 1;
                endDay = 5;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 16 && sowingDay <= 20) {
                startDay = 6;
                endDay = 10;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 21 && sowingDay <= 25) {
                startDay = 11;
                endDay = 15;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 26 && sowingDay <= 31) {
                startDay = 16;
                endDay = 20;
                deliveryMonthOffset = 1;
            }
        }
        else if (subCategory === 'Papya') {
            if (sowingDay >= 1 && sowingDay <= 5) {
                startDay = 16;
                endDay = 20;
                deliveryMonthOffset = 1; // Move to next month for this case
            } else if (sowingDay >= 6 && sowingDay <= 10) {
                startDay = 21;
                endDay = 25;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 11 && sowingDay <= 15) {
                startDay = 26;
                endDay = 30;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 16 && sowingDay <= 20) {
                startDay = 1;
                endDay = 5;
                deliveryMonthOffset = 2;
            } else if (sowingDay >= 21 && sowingDay <= 25) {
                startDay = 6;
                endDay = 10;
                deliveryMonthOffset = 2;
            } else if (sowingDay >= 26 && sowingDay <= 31) {
                startDay = 11;
                endDay = 15;
                deliveryMonthOffset = 2;
            }
        }
        else if (subCategory === 'Drum Stick') { //Drum Stick
            if (sowingDay >= 1 && sowingDay <= 5) {
                startDay = 1;
                endDay = 5;
                deliveryMonthOffset = 1; // Move to next month for this case
            } else if (sowingDay >= 6 && sowingDay <= 10) {
                startDay = 6;
                endDay = 10;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 11 && sowingDay <= 15) {
                startDay = 11;
                endDay = 15;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 16 && sowingDay <= 20) {
                startDay = 16;
                endDay = 20;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 21 && sowingDay <= 25) {
                startDay = 21;
                endDay = 25;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 26 && sowingDay <= 31) {
                startDay = 26;
                endDay = 30;
                deliveryMonthOffset = 1;
            }
        }
        else if (subCategory === 'Tomato') {
            // Standard processing for other subcategories
            if (sowingDay >= 1 && sowingDay <= 5) {
                // Sowing Date: 01-05 (Mar) → Delivery Date: 26-30 (Mar)
                startDay = 26;
                endDay = 30;
                //deliveryMonthOffset = 0;  Same month
                deliveryMonthOffset = 0;
            } else if (sowingDay >= 6 && sowingDay <= 10) {
                // Sowing Date: 06-10 (Mar) → Delivery Date: 01-05 (Apr)
                startDay = 1;
                endDay = 5;
                deliveryMonthOffset = 1; // Next month
            } else if (sowingDay >= 11 && sowingDay <= 15) {
                // Sowing Date: 11-15 (Mar) → Delivery Date: 06-10 (Apr)
                startDay =  6;
                endDay = 10;
                deliveryMonthOffset = 1; // Next month
            } else if (sowingDay >= 16 && sowingDay <= 20) {
                // Sowing Date: 16-20 (Mar) → Delivery Date: 11-15 (Apr)
                startDay = 11;
                endDay = 15;
                deliveryMonthOffset = 1; // Next month
            } else if (sowingDay >= 21 && sowingDay <= 25) {
                // Sowing Date: 21-25 (Mar) → Delivery Date: 16-20 (Apr)
                startDay = 16;
                endDay = 20;
                deliveryMonthOffset = 1; // Next month
            } else if (sowingDay >= 26 && sowingDay <= 31) {
                // Sowing Date: 26-30 (Mar) → Delivery Date: 21-25 (Apr)
                startDay = 21;
                endDay = 25;
                deliveryMonthOffset = 1; // Next month
            }
        }
        //  else if (subCategory === 'Brinjal') {
        //     // Standard processing for other subcategories
        //     if (sowingDay >= 1 && sowingDay <= 5) {
        //         startDay = daysToAdd === 25 ? 21 : 26;
        //         endDay = daysToAdd === 25 ? 25 : 30;
        //     } else if (sowingDay >= 6 && sowingDay <= 10) {
        //         startDay = daysToAdd === 25 ? 26 : 1;
        //         endDay = daysToAdd === 25 ? 30 : 5;
        //         deliveryMonthOffset = 1; // Move to next month for this case
        //     } else if (sowingDay >= 11 && sowingDay <= 15) {
        //         startDay = daysToAdd === 25 ? 1 : 6;
        //         endDay = daysToAdd === 25 ? 5 : 10;
        //         deliveryMonthOffset = 1;
        //     } else if (sowingDay >= 16 && sowingDay <= 20) {
        //         startDay = daysToAdd === 25 ? 6 : 11;
        //         endDay = daysToAdd === 25 ? 10 : 15;
        //         deliveryMonthOffset = 1;
        //     } else if (sowingDay >= 21 && sowingDay <= 25) {
        //         startDay = daysToAdd === 25 ? 11 : 16;
        //         endDay = daysToAdd === 25 ? 15 : 20;
        //         deliveryMonthOffset = 1;
        //     } else if (sowingDay >= 26 && sowingDay <= 31) {
        //         startDay = daysToAdd === 25 ? 16 : 21;
        //         endDay = daysToAdd === 25 ? 20 : 25;
        //         deliveryMonthOffset = 1;
        //     }
        // }
        else {
            // Standard processing for other subcategories
            if (sowingDay >= 1 && sowingDay <= 5) {
                // Sowing Date: 01-05 (Mar) → Delivery Date: 26-30 (Mar)
                startDay = 26;
                endDay = 30;
                deliveryMonthOffset = 0; // Same month
            } else if (sowingDay >= 6 && sowingDay <= 10) {
                // Sowing Date: 06-10 (Mar) → Delivery Date: 01-05 (Apr)
                startDay = 1;
                endDay = 5;
                deliveryMonthOffset = 1; // Next month
            } else if (sowingDay >= 11 && sowingDay <= 15) {
                // Sowing Date: 11-15 (Mar) → Delivery Date: 06-10 (Apr)
                startDay = 6;
                endDay = 10;
                deliveryMonthOffset = 1; // Next month
            } else if (sowingDay >= 16 && sowingDay <= 20) {
                // Sowing Date: 16-20 (Mar) → Delivery Date: 11-15 (Apr)
                startDay = 11;
                endDay = 15;
                deliveryMonthOffset = 1; // Next month
            } else if (sowingDay >= 21 && sowingDay <= 25) {
                // Sowing Date: 21-25 (Mar) → Delivery Date: 16-20 (Apr)
                startDay = 16;
                endDay = 20;
                deliveryMonthOffset = 1; // Next month
            } else if (sowingDay >= 26 && sowingDay <= 31) {
                // Sowing Date: 26-30 (Mar) → Delivery Date: 21-25 (Apr)
                startDay = 21;
                endDay = 25;
                deliveryMonthOffset = 1; // Next month
            }
        }


        // Calculate the tentative delivery month and year
        let deliveryStartDate = new Date(sowingYear, sowingMonth + deliveryMonthOffset, startDay);
        let deliveryEndDate = new Date(sowingYear, sowingMonth + deliveryMonthOffset, endDay);

        // Format the dates as 'DD-MMM-YYYY'
        const formattedStartDate = formatDate(deliveryStartDate);
        const formattedEndDate = formatDate(deliveryEndDate);

        const deliveryRange = `${formattedStartDate} - ${formattedEndDate}`;

        // Set the delivery range to both input fields
        document.getElementById('reservation').value = deliveryRange;
        document.getElementById('reservation_to_store').value = deliveryRange;
    }

    // Listen for changes in the sub_category dropdown
    document.getElementById('sub_category').addEventListener('change', function () {
        // Clear previous delivery date and enable sowing date picker
        document.getElementById('reservation').value = 'Delivery Date';
        document.getElementById('reservation_to_store').value = 'Delivery Date';
        document.getElementById('sowing_date').click(); // Open the sowing date picker
    });
</script>

<!-- Pure Working Code  -->

<!-- 
<script>
// Mapping of sub_category names to processing days
const subCategoryDays = {
    'Marigold': 25,
    'Chilli': 35,
    'Watermelon': 25,
    'Broccoli': 25,
    'Cabbage': 25,
    'Capsicum': 30,
    'Cucumber': 20,
    'Drum Stick': 30,
    'Muskmelon': 25,
    'Daisy': 25,
    'Tomato': 25,
    'Cauliflower': 25,
    'Brinjal': 30
};

// Helper function to format the date as 'DD-MMM-YYYY'
function formatDate(date) {
    const options = { day: '2-digit', month: 'short', year: 'numeric' };
    return date.toLocaleDateString('en-GB', options).replace(/ /g, '-');
}

// Function to calculate and set the tentative delivery date range
function calculateTentativeDate() {
    const subCategory = document.getElementById('sub_category').selectedOptions[0].text;
    const sowingDate = document.getElementById('sowing_date').value;

    if (!sowingDate || !subCategoryDays[subCategory]) {
        return;
    }

    const sowingDateObj = new Date(sowingDate);
    const sowingDay = sowingDateObj.getDate();
    const sowingMonth = sowingDateObj.getMonth(); // Month is 0-indexed in JavaScript
    const sowingYear = sowingDateObj.getFullYear();

    const daysToAdd = subCategoryDays[subCategory];

    // Map sowing date ranges to delivery date ranges
    let startDay, endDay;
    if (sowingDay >= 1 && sowingDay <= 5) {
        startDay = daysToAdd === 25 ? 21 : 26;
        endDay = daysToAdd === 25 ? 25 : 30;
    } else if (sowingDay >= 6 && sowingDay <= 10) {
        startDay = daysToAdd === 25 ? 26 : 1;
        endDay = daysToAdd === 25 ? 30 : 5;
    } else if (sowingDay >= 11 && sowingDay <= 15) {
        startDay = daysToAdd === 25 ? 1 : 6;
        endDay = daysToAdd === 25 ? 5 : 10;
    } else if (sowingDay >= 16 && sowingDay <= 20) {
        startDay = daysToAdd === 25 ? 6 : 11;
        endDay = daysToAdd === 25 ? 10 : 15;
    } else if (sowingDay >= 21 && sowingDay <= 25) {
        startDay = daysToAdd === 25 ? 11 : 16;
        endDay = daysToAdd === 25 ? 15 : 20;
    } else if (sowingDay >= 26 && sowingDay <= 31) {
        startDay = daysToAdd === 25 ? 16 : 21;
        endDay = daysToAdd === 25 ? 20 : 25;
    }

    // Calculate the tentative delivery month and year
    let deliveryStartDate = new Date(sowingYear, sowingMonth, startDay);
    let deliveryEndDate = new Date(sowingYear, sowingMonth, endDay);

    // Handle month rollover for delivery date if necessary
    if (startDay < sowingDay) {
        deliveryStartDate.setMonth(sowingMonth + 1); // Move to the next month
    }
    if (endDay < sowingDay || endDay < startDay) {
        deliveryEndDate.setMonth(sowingMonth + 1); // Move to the next month
    }

    // Format the dates as 'DD-MMM-YYYY'
    const formattedStartDate = formatDate(deliveryStartDate);
    const formattedEndDate = formatDate(deliveryEndDate);
    
    const deliveryRange = `${formattedStartDate} - ${formattedEndDate}`;

    // Set the delivery range to both input fields
    document.getElementById('reservation').value = deliveryRange;
    document.getElementById('reservation_to_store').value = deliveryRange;
}

// Listen for changes in the sub_category dropdown
document.getElementById('sub_category').addEventListener('change', function () {
    // Clear previous delivery date and enable sowing date picker
    document.getElementById('reservation').value = 'Delivery Date';
    document.getElementById('reservation_to_store').value = 'Delivery Date';
    document.getElementById('sowing_date').click(); // Open the sowing date picker
});
</script> -->