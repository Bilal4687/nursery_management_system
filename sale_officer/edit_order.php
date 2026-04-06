<?php
$current_page = "Order Booking";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Order Detail</h1>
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
                                <?php
                                // Check if the order_id is provided in the URL parameters
                                if (isset($_GET['id']) && !empty($_GET['id'])) {
                                    // Get the order ID from the URL
                                    $order_id = $_GET['id'];

                                    // Fetch order details from the database
                                    $fetch_order_query = "SELECT o.is_today_delivered, im.category_id, o.order_id, o.created_date, o.customer_name, o.customer_mobile, o.customer_address, o.order_date, o.delivery_date, o.delivery_mode, o.sowing_date, o.transport_charges, o.total_amount, o.advance_payment, o.balance, o.order_status, o.payment_mode, o.UTRNo, o.cheque_no, oi.order_item_id, oi.item_id, oi.quantity, oi.price 
                                        FROM orders o 
                                        INNER JOIN order_items oi ON o.order_id = oi.order_id 
                                        INNER JOIN items_master im ON oi.item_id = im.item_id
                                        WHERE o.order_id = ?";
                                    $stmt = $conn->prepare($fetch_order_query);
                                    $stmt->bind_param("i", $order_id);
                                    $stmt->execute();
                                    $result = $stmt->get_result();

                                    if ($result && $result->num_rows > 0) {
                                        $row = $result->fetch_assoc(); // Fetch order details

                                        // Store fetched order details in variables
                                        $order_id = $row['order_id'];
                                        $category_id = $row['category_id'];
                                        $created_date = $row['created_date'];
                                        $customer_name = $row['customer_name'];
                                        $customer_mobile = $row['customer_mobile'];
                                        $customer_address = $row['customer_address'];
                                        $order_date = $row['order_date'];
                                        $sowing_date = $row['sowing_date'];
                                        $transport_charges = $row['transport_charges'];
                                        $total_amount = $row['total_amount'];
                                        $advance_payment = $row['advance_payment'];
                                        $balance = $row['balance'];
                                        $order_status = $row['order_status'];
                                        $payment_mode = $row['payment_mode'];
                                        $utr_no = $row['UTRNo'];
                                        $cheque_no = $row['cheque_no'];
                                        $order_item_id = $row['order_item_id'];
                                        $item_id = $row['item_id'];
                                        $quantity = $row['quantity'];
                                        $price = $row['price'];
                                        $delivery_mode = $row['delivery_mode'];
                                        $delivery_date = $row['delivery_date'];
                                        $is_today_delivered  = $row['is_today_delivered'];
                                    } else {
                                        echo "No order found with the provided ID.";
                                        exit(); // Stop further execution
                                    }
                                    // First, fetch the sorting_ids from the delivery table based on order_id
                                    $query = "SELECT sorting_ids FROM delivery WHERE order_id = ?";
                                    $stmt = $conn->prepare($query);
                                    $stmt->bind_param("i", $order_id);
                                    $stmt->execute();
                                    $result = $stmt->get_result();

                                    if ($row = $result->fetch_assoc()) {
                                        // Get the first sorting_id from the comma-separated sorting_ids
                                        $sorting_ids = explode(',', $row['sorting_ids']);
                                        $sorting_id = $sorting_ids[0]; // We assume the first sorting_id is the one we need
                                    }
                                } else {
                                    echo "No order ID provided.";
                                    exit(); // Stop further execution
                                }
                                ?>
                                <?php
                                // Assuming these variables are set earlier in your code
                                // $order_status, $is_today_delivered, $item_id, $order_date, $sowing_date
                                $disable_fields = ($order_status !== "New Order" || $is_today_delivered == 1);
                                ?>
                                <form action="actions/edit_orders.php" method="post" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <h6>Customer Details</h6>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Customer Name</label>
                                                    <input type="text" class="form-control" value="<?php echo $sorting_id ? $sorting_id : 0; ?>" id="sorting_id" name="sorting_id">
                                                    <input type="text" class="form-control" name="name" id="name" value="<?php echo $customer_name; ?>" required>
                                                    <input type="hidden" class="form-control" name="order_id" id="order_id" value="<?php echo $order_id; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="mobile">Customer Mobile</label>
                                                    <input type="text" class="form-control" name="mobile" id="mobile" value="<?php echo $customer_mobile; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="OrderStatus">Order Status</label>
                                                    <select name="order_status" id="order_status" class="custom-select">
                                                        <option value="New Order" <?php if ($order_status == "New Order") echo "selected"; ?>>New Order</option>
                                                        <option value="Processing-S&G" <?php if ($order_status == "Processing-S&G") echo "selected"; ?>>Processing-S&G</option>
                                                        <option value="Processing-G&C" <?php if ($order_status == "Processing-G&C") echo "selected"; ?>>Processing-G&C</option>
                                                        <!-- <option value="Billed" <?php if ($order_status == "Billed") echo "selected"; ?>>Billed</option> -->
                                                        <option value="Dispatched" <?php if ($order_status == "Dispatched") echo "selected"; ?>>Dispatched</option>
                                                        <option value="Delivered" <?php if ($order_status == "Delivered") echo "selected"; ?>>Delivered</option>
                                                        <option value="Completed" <?php if ($order_status == "Completed") echo "selected"; ?>>Completed</option>
                                                        <?php if ($_SESSION['unit'] === 'AdminSaleOfficer') : ?>
                                                            <option value="Cancelled" <?= ($row['order_status'] === 'Cancelled') ? 'selected' : '' ?>>Cancelled</option>
                                                        <?php endif; ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="address">Customer Address</label>
                                                    <textarea class="form-control" name="address" id="address" rows="2" placeholder="Enter customer address..."><?php echo $customer_address; ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <h6>Order Item Details</h6>
                                        <hr>
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <td>Types of Plants (रोपांचे परकार )</td>
                                                    <?php if ($_SESSION['unit'] === 'AdminSaleOfficer') { ?>
                                                        <td>
                                                            <select class="form-control" id="sub_category" name="sub_category" onchange="fetchItems(this.value)" <?php if ($disable_fields) echo 'disabled'; ?>>
                                                                <option value="" selected>Select Types of Plants</option>
                                                                <?php
                                                                // Fetch categories based on parent categories
                                                                $sql = "SELECT category_id, category_name FROM items_categories WHERE parent_category_id IN (?, ?)";
                                                                $stmt = $conn->prepare($sql);
                                                                $parentCategoryId1 = 1;
                                                                $parentCategoryId2 = 54;
                                                                $stmt->bind_param("ii", $parentCategoryId1, $parentCategoryId2);
                                                                $stmt->execute();
                                                                $result = $stmt->get_result();

                                                                if ($result && $result->num_rows > 0) {
                                                                    while ($row = $result->fetch_assoc()) {
                                                                        // Check if the current category_id matches the fetched category_id from the order
                                                                        $selected = ($row['category_id'] == $category_id) ? 'selected' : '';
                                                                        echo '<option value="' . $row["category_id"] . '" ' . $selected . '>' . $row["category_name"] . '</option>';
                                                                    }
                                                                } else {
                                                                    echo '<option value="" disabled>No Types of Plants Found</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                    <?php } else { ?>
                                                        <td>
                                                            <select class="form-control" id="sub_category" name="sub_category" onchange="fetchItems(this.value)" <?php if ($disable_fields) echo 'disabled'; ?>>
                                                                <option value="" selected>Select Types of Plants</option>
                                                                <?php
                                                                // Fetch categories based on parent categories
                                                                $sql = "SELECT category_id, category_name FROM items_categories WHERE parent_category_id IN (?, ?)";
                                                                $stmt = $conn->prepare($sql);
                                                                $parentCategoryId1 = 1;
                                                                $parentCategoryId2 = 54;
                                                                $stmt->bind_param("ii", $parentCategoryId1, $parentCategoryId2);
                                                                $stmt->execute();
                                                                $result = $stmt->get_result();

                                                                if ($result && $result->num_rows > 0) {
                                                                    while ($row = $result->fetch_assoc()) {
                                                                        // Check if the current category_id matches the fetched category_id from the order
                                                                        $selected = ($row['category_id'] == $category_id) ? 'selected' : '';
                                                                        echo '<option value="' . $row["category_id"] . '" ' . $selected . '>' . $row["category_name"] . '</option>';
                                                                    }
                                                                } else {
                                                                    echo '<option value="" disabled>No Types of Plants Found</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                    <?php } ?>
                                                </tr>
                                                <tr>
                                                    <td>Plant Family (रोपांचे जा)</td>

                                                    <?php if ($_SESSION['unit'] === 'AdminSaleOfficer') { ?>
                                                        <td>
                                                            <div class="form-group">
                                                                <select class="form-control" id="item_name" name="item_name" onchange="ClearSowingDate()" <?php if ($disable_fields) echo 'disabled'; ?> required>
                                                                    <option value="" selected>Select Item</option>
                                                                    <?php
                                                                    $sql = "SELECT item_id, item_name, item_code FROM items_master WHERE item_id = ?";
                                                                    $stmt = $conn->prepare($sql);
                                                                    $stmt->bind_param("i", $item_id);
                                                                    $stmt->execute();
                                                                    $result = $stmt->get_result();

                                                                    if ($result && $result->num_rows > 0) {
                                                                        while ($row = $result->fetch_assoc()) {
                                                                            $selected = ($row['item_id'] == $item_id) ? 'selected' : '';

                                                                            echo '<option value="' . $row["item_id"] . '" ' . $selected . '>' . $row["item_name"] . '</option>';
                                                                        }
                                                                    } else {
                                                                        echo '<option value="" disabled>No Items Found</option>';
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <?php if ($disable_fields): ?>
                                                                    <input type="hidden" name="item_name" onchange="ClearSowingDate()" value="<?php echo $item_id; ?>">
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>
                                                    <?php } else { ?>
                                                        <td>
                                                            <div class="form-group">
                                                                <select class="form-control" id="item_name" name="item_name" <?php if ($disable_fields) echo 'disabled'; ?> onchange="ClearSowingDate()" required>
                                                                    <option value="" selected>Select Item</option>
                                                                    <?php
                                                                    $sql = "SELECT item_id, item_name, item_code FROM items_master WHERE item_id = ?";
                                                                    $stmt = $conn->prepare($sql);
                                                                    $stmt->bind_param("i", $item_id);
                                                                    $stmt->execute();
                                                                    $result = $stmt->get_result();

                                                                    if ($result && $result->num_rows > 0) {
                                                                        while ($row = $result->fetch_assoc()) {
                                                                            $selected = ($row['item_id'] == $item_id) ? 'selected' : '';

                                                                            echo '<option value="' . $row["item_id"] . '" ' . $selected . '>' . $row["item_name"] . '</option>';
                                                                        }
                                                                    } else {
                                                                        echo '<option value="" disabled>No Items Found</option>';
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <?php if ($disable_fields): ?>
                                                                    <input type="hidden" name="item_name" onchange="ClearSowingDate()" value="<?php echo $item_id; ?>">
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>
                                                    <?php } ?>
                                                    <!-- <?php if ($_SESSION['unit'] === 'AdminSaleOfficer') {

                                                            ?>
                                                    <?php } else { ?>

                                                    <?php } ?> -->


                                                </tr>
                                                <tr>
                                                    <td>Order Date (आर्डर दिनांक )</td>
                                                    <?php if ($_SESSION['unit'] === 'AdminSaleOfficer') { ?>
                                                        <td>
                                                            <input type="date" class="form-control" name="OrderDate" id="OrderDate" <?php if ($disable_fields) echo 'disabled'; ?> value="<?php echo $order_date; ?>" required>
                                                        </td>
                                                        <?php if ($disable_fields): ?>
                                                            <input type="hidden" class="form-control" name="OrderDate" id="OrderDate" value="<?php echo $order_date; ?>" required></td>

                                                        <?php endif; ?>
                                                    <?php } else { ?>
                                                        <td>
                                                            <input type="date" class="form-control" name="OrderDate" id="OrderDate" <?php if ($disable_fields) echo 'disabled'; ?> value="<?php echo $order_date; ?>" required>
                                                        </td>
                                                        <?php if ($disable_fields): ?>
                                                            <input type="hidden" class="form-control" name="OrderDate" id="OrderDate" value="<?php echo $order_date; ?>" required></td>

                                                        <?php endif; ?>
                                                    <?php } ?>

                                                </tr>

                                                <tr>
                                                    <td>Sowing Date (पेरणी िनांक)</td>
                                                    <?php if ($_SESSION['unit'] === 'AdminSaleOfficer') { ?>
                                                        <td>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <i class="far fa-calendar-alt"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="date" class="form-control float-right" onchange="calculateTentativeDate()" value="<?php echo $sowing_date; ?>" name="sowing_date" id="sowing_date1">


                                                            </div>
                                                        </td>
                                                    <?php } else { ?>
                                                        <td>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <i class="far fa-calendar-alt"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="date" class="form-control float-right" onchange="calculateTentativeDate()" <?php if ($disable_fields) echo 'disabled'; ?> value="<?php echo $sowing_date; ?>" name="sowing_date" id="sowing_date1">
                                                                <?php if ($disable_fields): ?>
                                                                    <input type="hidden" class="form-control float-right" onchange="calculateTentativeDate()" value="<?php echo $sowing_date; ?>" name="sowing_date" id="sowing_date1">
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>
                                                    <?php } ?>

                                                </tr>

                                                <tr>
                                                    <td>Delivery Date (डलीवरी दिनांक)</td>
                                                    <td>
                                                        <?php
                                                        // Function to determine the format of a date string
                                                        function determineDateFormat($date)
                                                        {
                                                            // Check if the date is in YYYY-MM-DD format
                                                            if (DateTime::createFromFormat('Y-m-d', $date) !== false) {
                                                                return 'Y-m-d';
                                                            }
                                                            // Check if the date is in DD-MM-YYYY format
                                                            if (DateTime::createFromFormat('d-m-Y', $date) !== false) {
                                                                return 'd-m-Y';
                                                            }
                                                            if (DateTime::createFromFormat('d-M-Y', $date) !== false) {
                                                                return 'd-M-Y';
                                                            }

                                                            // If none of the formats match, return false
                                                            return false;
                                                        }

                                                        // Function to convert date range string to DateTime objects and format them
                                                        function convertDateRange($dateRange)
                                                        {
                                                            // Split the date range into start and end dates
                                                            list($startDate, $endDate) = explode(' - ', $dateRange);

                                                            // Determine the format of the start and end dates
                                                            $startFormat = determineDateFormat($startDate);
                                                            $endFormat = determineDateFormat($endDate);

                                                            // If both formats are valid, convert to DateTime objects
                                                            if ($startFormat && $endFormat) {
                                                                $start = DateTime::createFromFormat($startFormat, $startDate);
                                                                $end = DateTime::createFromFormat($endFormat, $endDate);
                                                            } else {
                                                                return 'Invalid date format';
                                                            }

                                                            // Format the dates as 'd-M-Y'
                                                            $formattedStart = $start->format('d-M-Y');
                                                            $formattedEnd = $end->format('d-M-Y');

                                                            // Return the formatted date range
                                                            return $formattedStart . ' - ' . $formattedEnd;
                                                        }

                                                        // Convert and display the formatted delivery date
                                                        $formatted_delivery_date = convertDateRange($delivery_date);
                                                        ?>

                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text">
                                                                    <i class="far fa-calendar-alt"></i>
                                                                </span>
                                                            </div>
                                                            <!-- Display the formatted delivery date -->
                                                            <input type="text" class="form-control float-right" value="<?php echo $formatted_delivery_date; ?>" name="delivery_date" id="delivery_date" disabled>
                                                            <input type="hidden" class="form-control float-right" value="<?php echo $formatted_delivery_date; ?>" name="delivery_dateToStore" id="delivery_dateToStore">
                                                        </div>
                                                    </td>
                                                </tr>


                                                <tr>
                                                    <td>Plants Quantity (रोांचे संख्या)</td>
                                                    <td><input type="number" class="form-control" name="PlantsQty" id="PlantsQty" value="<?php echo $quantity; ?>" required step="any"></td>
                                                </tr>

                                                <tr>
                                                    <td>Delivery Mode (पोहच/जागेवर) :</td>
                                                    <td>
                                                        <select class="form-control" name="delivery_mode" id="delivery_mode" required>

                                                            <option value="With Delivery" <?= (isset($delivery_mode) && $delivery_mode == 'With Delivery') ? 'selected' : '' ?>> जागेवर</option>
                                                            <option value="Without Delivery" <?= (isset($delivery_mode) && $delivery_mode == 'Without Delivery') ? 'selected' : '' ?>> पोहच</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Price (मूल्य)</td>

                                                    <?php if ($_SESSION['unit'] === 'AdminSaleOfficer') { ?>

                                                        <td>
                                                            <input type="number" class="form-control" name="Price_to_display" id="Price_to_display" value="<?php echo $price; ?>" required step="any">
                                                            <input type="hidden" class="form-control" name="Price" id="Price" value="<?php echo $price; ?>">
                                                        </td>

                                                    <?php } else { ?>
                                                        <td>
                                                            <input type="number" class="form-control" name="Price_to_display" id="Price_to_display" value="<?php echo $price; ?>" required step="any" readonly>
                                                            <input type="hidden" class="form-control" name="Price" id="Price" value="<?php echo $price; ?>">
                                                        </td>

                                                    <?php } ?>
                                                </tr>


                                                <tr id="transport_charges_row" style="display: none;">
                                                    <td>Transport Charges (वाहतूक शुल्क) :</td>
                                                    <td><input type="number" class="form-control" name="transport_charges" id="transport_charges" required step="any" value="<?php echo $transport_charges; ?>"></td>
                                                </tr>

                                                <tr>
                                                    <td>Total Amount (कुल रक्कम )</td>
                                                    <td>
                                                        <input type="number" class="form-control" name="TotalAmount" id="TotalAmount" value="<?php echo $total_amount; ?>" readonly step="any">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Advance Payment (एडांस)</td>
                                                    <td><input type="number" class="form-control" name="AdvancePayment" id="AdvancePayment" value="<?php echo $advance_payment; ?>" required step="any"></td>
                                                </tr>
                                                <tr>
                                                    <td>Payment Mode (पेमें मोड ) :</td>
                                                    <td>
                                                        <select class="form-control" name="PaymentMode" id="PaymentMode" required onchange="toggleUtrField()">
                                                            <option value="Cash" <?php if ($payment_mode == 'Cash') echo 'selected'; ?>>Cash</option>
                                                            <option value="UPI" <?php if ($payment_mode == 'UPI') echo 'selected'; ?>>UPI</option>
                                                            <option value="NetBanking" <?php if ($payment_mode == 'NetBanking') echo 'selected'; ?>>Net Banking</option>
                                                            <option value="Cheque" <?php if ($payment_mode == 'Cheque') echo 'selected'; ?>>Cheque</option>
                                                        </select>
                                                    </td>
                                                </tr>

                                                <tr class="utr-field" id="utrRow" style="display: none;">
                                                    <td>UTR No :</td>
                                                    <td><input type="text" class="form-control" name="UTRNo" id="UTRNo" placeholder="Enter UTR Number" value="<?php echo $utr_no; ?>"></td>
                                                </tr>

                                                <tr class="cheque-field" id="chequeRow" style="display: none;">
                                                    <td>Cheque No :</td>
                                                    <td><input type="text" class="form-control" name="chequeNo" id="chequeNo" placeholder="Enter Cheque Number" value="<?php echo $cheque_no; ?>"></td>
                                                </tr>

                                                <tr>
                                                    <td>Balance (शिललक)</td>
                                                    <td><input type="number" class="form-control" name="Balance" id="Balance" value="<?php echo $balance; ?>" readonly step="any"></td>
                                                </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer justify-content-center">
                                        <a href="orders.php" class="btn btn-secondary curve-card" data-dismiss="modal">Close</a>
                                        <button type="submit" class="btn my-btn-primary-color curve-card">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <script>
                            // Call the function initially to set the correct field display based on the existing payment mode
                            window.onload = function() {
                                toggleUtrField();
                            };
                        </script>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>

<script>
    function ClearSowingDate() {
        document.getElementById('sowing_date1').value = 'Select Sowing Date';
    }

    function toggleUtrField() {
        var paymentMode = document.getElementById("PaymentMode").value;
        var utrRow = document.getElementById("utrRow");
        var chequeRow = document.getElementById("chequeRow");

        var utrInput = document.getElementById("UTRNo");
        var chequeNoInput = document.getElementById("chequeNo");

        if (paymentMode === "Cash") {
            utrRow.style.display = "none";
            chequeRow.style.display = "none";
        } else if (paymentMode === "UPI") {
            chequeRow.style.display = "none";
            utrRow.style.display = "table-row";
            chequeRow.value = "";
        } else if (paymentMode === "Cheque" || paymentMode === "NetBanking") {
            chequeRow.style.display = "table-row";
            utrRow.style.display = "none";
        } else {
            utrRow.style.display = "none";
            chequeRow.style.display = "none";
        }
    }

    // Call the function initially to set the correct field display based on the existing payment mode
    window.onload = function() {
        toggleUtrField();
    };
</script>

<script>
    $(document).ready(function() {
        $('#item_name').select2({


        });


        $('#reservation').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD'
            }
        });
        $('#sowing_date').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD'
            }
        });
    });

    function fetchItems(categoryId) {
        $.ajax({
            url: 'actions/fetch_items.php', // Replace with the URL of your PHP script to fetch items
            type: 'POST',
            data: {
                category_id: categoryId
            },
            dataType: 'json',
            success: function(response) {
                $('#item_name').empty(); // Clear previous options
                if (response && response.length > 0) {
                    response.forEach(function(item) {
                        $('#item_name').append('<option value="' + item.item_id + '">' + item.item_name + '</option>');
                    });
                } else {
                    $('#item_name').append('<option value="" disabled>No Items Found</option>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching items:', error);
            }
        });
    }
</script>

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
    //     // Function to round the total amount according to the specified scenario
    //     function roundTotalAmount(totalAmount) {
    //         var integerPart = Math.floor(totalAmount);
    //         var decimalPart = totalAmount - integerPart;

    //         if (decimalPart < 0.5) {
    //             return integerPart;
    //         } else {
    //             return integerPart + 1;
    //         }
    //     }

    //     // Function to calculate Total Amount and Balance
    //     function calculateAmounts() {
    //         var plantsQty = parseFloat(document.getElementById('PlantsQty').value) || 0;
    //         var price = parseFloat(document.getElementById('Price_to_display').value) || 0;
    //         var advancePayment = parseFloat(document.getElementById('AdvancePayment').value) || 0;
    //         var transportCharges = parseFloat(document.getElementById('transport_charges').value) || 0;

    //         var totalAmount = (plantsQty * price) + transportCharges;
    //         var roundedTotalAmount = roundTotalAmount(totalAmount);
    //         var balance = roundedTotalAmount - advancePayment;

    //         // Display the calculated values
    //         document.getElementById('TotalAmount').value = roundedTotalAmount.toFixed(2);
    //         document.getElementById('Balance').value = balance.toFixed(2);
    //     }

    //     // Attach the function to input change events
    //     document.getElementById('PlantsQty').addEventListener('input', calculateAmounts);
    //     document.getElementById('Price_to_display').addEventListener('input', calculateAmounts);
    //     document.getElementById('AdvancePayment').addEventListener('input', calculateAmounts);
    //     document.getElementById('transport_charges').addEventListener('input', calculateAmounts);

    //     // Show or hide the transport charges row based on delivery mode
    //    // Show or hide the transport charges row based on delivery mode
    //    document.getElementById('delivery_mode').addEventListener('change', function() {
    //         if (this.value === 'With Delivery') {
    //             document.getElementById('transport_charges_row').style.display = '';
    //         } else {
    //             document.getElementById('transport_charges_row').style.display = 'none';
    //             document.getElementById('transport_charges').value = 0;
    //         }
    //         calculateAmounts();
    //     });


    //     // Initial visibility of transport charges row
    //     if (document.getElementById('delivery_mode').value === 'With Delivery') {
    //         document.getElementById('transport_charges_row').style.display = '';
    //     } else {
    //         document.getElementById('transport_charges_row').style.display = 'none';
    //     }

    //     // Initial calculation when the page loads
    //     calculateAmounts();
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
        var price = parseFloat(document.getElementById('Price_to_display').value) || 0;
        var advancePayment = parseFloat(document.getElementById('AdvancePayment').value) || 0;
        var transportCharges = parseFloat(document.getElementById('transport_charges').value) || 0;

        var totalAmount = (plantsQty * price) + transportCharges;
        var roundedTotalAmount = roundTotalAmount(totalAmount);
        var balance = roundedTotalAmount - advancePayment;

        // Display the calculated values
        document.getElementById('TotalAmount').value = roundedTotalAmount.toFixed(2);
        document.getElementById('Balance').value = balance.toFixed(2);
    }

    // Attach the function to input change events
    document.getElementById('PlantsQty').addEventListener('input', calculateAmounts);
    document.getElementById('Price_to_display').addEventListener('input', calculateAmounts);
    document.getElementById('AdvancePayment').addEventListener('input', calculateAmounts);
    document.getElementById('transport_charges').addEventListener('input', calculateAmounts);

    // Show or hide the transport charges row based on delivery mode
    document.getElementById('delivery_mode').addEventListener('change', function() {
        if (this.value === 'With Delivery') {
            document.getElementById('transport_charges_row').style.display = '';
        } else {
            document.getElementById('transport_charges_row').style.display = 'none';
            document.getElementById('transport_charges').value = 0;
        }
        calculateAmounts();
    });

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
        'Marigold': 25, //ok
        'Chilli': 35, // Special handling for Chilli
        'Watermelon': 25, //ok
        'Broccoli': 25, //ok
        'Cabbage': 25, //ok
        'Capsicum': 25, //ok //old 30,
        'Cucumber': 25, //ok// old 20,
        'Drum Stick': 30,
        'Muskmelon': 25,
        'Daisy': 25,
        'Tomato': 25,
        'Cauliflower': 25,
        'Brinjal': 25, //ok, 30 old
        'Bitter Gourd': 25,
        'Zukini': 25,
        'Taur': 25,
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
        const sowingDate = document.getElementById('sowing_date1').value;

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
        // if (subCategory === 'Chilli' || subCategory === 'Capsicum') {old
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
        }  else if (subCategory === 'Papya') {
            if (sowingDay >= 1 && sowingDay <= 5) {
                startDay = 6;
                endDay = 10;
                deliveryMonthOffset = 1; // Move to next month for this case
            } else if (sowingDay >= 6 && sowingDay <= 10) {
                startDay = 11;
                endDay = 15;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 11 && sowingDay <= 15) {
                startDay = 16;
                endDay = 20;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 16 && sowingDay <= 20) {
                startDay = 21;
                endDay = 25;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 21 && sowingDay <= 25) {
                startDay = 26;
                endDay = 30;
                deliveryMonthOffset = 1;
            } else if (sowingDay >= 26 && sowingDay <= 31) {
                startDay = 1;
                endDay = 5;
                deliveryMonthOffset = 2;
            }
        } else if (subCategory === 'Drum Stick') { //Drum Stick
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
        }   else if (subCategory === 'Tomato') {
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
        } else {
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
        document.getElementById('delivery_date').value = deliveryRange;
        document.getElementById('delivery_dateToStore').value = deliveryRange;
    }

    // Listen for changes in the sub_category dropdown
    document.getElementById('sub_category').addEventListener('change', function() {
        // Clear previous delivery date and enable sowing date picker
        document.getElementById('delivery_date').value = 'Delivery Date';
        document.getElementById('delivery_dateToStore').value = 'Delivery Date';
        document.getElementById('sowing_date1').click(); // Open the sowing date picker
    });
</script>



<!-- <script>
        // Mapping of sub_category names to processing days
        const subCategoryDays = {
            'Marigold': 25,
            'Chilli': 30,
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

        function calculateTentativeDate() {
            const subCategory = document.getElementById('sub_category').selectedOptions[0]?.text;
            const sowingDate = document.getElementById('sowing_date1').value;

            if (!sowingDate || !subCategoryDays[subCategory]) return;

            const daysToAdd = subCategoryDays[subCategory];
            const startDate = new Date(sowingDate);
            startDate.setDate(startDate.getDate() + daysToAdd);

            const tentativeDeliveryDateFormatted = getTentativeDeliveryDateFormatted(startDate);
            const tentativeDeliveryDate = getTentativeDeliveryDate(startDate);

            document.getElementById('reservation').value = tentativeDeliveryDateFormatted;
            document.getElementById('reservation_to_store').value = tentativeDeliveryDate;
        }

        function getTentativeDeliveryDateFormatted(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = date.getDate();
            let startDay, endDay;

            if (day <= 5) {
                startDay = 1;
                endDay = 5;
            } else if (day <= 10) {
                startDay = 6;
                endDay = 10;
            } else if (day <= 15) {
                startDay = 11;
                endDay = 15;
            } else if (day <= 20) {
                startDay = 16;
                endDay = 20;
            } else if (day <= 25) {
                startDay = 21;
                endDay = 25;
            } else {
                startDay = 26;
                endDay = 30;
            }

            const startDate = new Date(year, month - 1, startDay);
            const endDate = new Date(year, month - 1, endDay);

            return `${formatDate(startDate)} - ${formatDate(endDate)}`;
        }

        function getTentativeDeliveryDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = date.getDate();
            let startDay, endDay;

            if (day <= 5) {
                startDay = 1;
                endDay = 5;
            } else if (day <= 10) {
                startDay = 6;
                endDay = 10;
            } else if (day <= 15) {
                startDay = 11;
                endDay = 15;
            } else if (day <= 20) {
                startDay = 16;
                endDay = 20;
            } else if (day <= 25) {
                startDay = 21;
                endDay = 25;
            } else {
                startDay = 26;
                endDay = 30;
            }

            return `${year}-${month}-${String(startDay).padStart(2, '0')} - ${year}-${month}-${String(endDay).padStart(2, '0')}`;
        }

        function formatDate(date) {
            return date.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            }).replace(/\s/g, '-');
        }

        document.getElementById('sub_category').addEventListener('change', function() {
            document.getElementById('reservation').value = 'Delivery Date';
            document.getElementById('reservation_to_store').value = 'Delivery Date';
            document.getElementById('sowing_date1').value = 'Select Sowing Date';
            document.getElementById('sowing_date1').click();
        });
    </script> -->