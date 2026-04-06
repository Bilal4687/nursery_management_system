<?php
$current_page = "Party details";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Party details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card curve-card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#tableList" data-toggle="tab"><i
                                            class="fas fa-user"></i> Customer Details</a></li>
                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <?php
                                // Check if the customer_id is provided in the URL parameters
                                if (isset($_GET['id']) && !empty($_GET['id'])) {
                                    // Get the customer ID from the URL
                                    $customer_id = $_GET['id'];

                                    // Fetch customer details from the database
                                    $fetch_customer_query = "SELECT customer_id, customer_name, customer_mobile, alternate_customer_mobile, customer_village, customer_taluka, customer_district FROM customers WHERE customer_id = ?";
                                    $stmt = $conn->prepare($fetch_customer_query);
                                    $stmt->bind_param("i", $customer_id);
                                    $stmt->execute();
                                    $result = $stmt->get_result();

                                    if ($result && $result->num_rows > 0) {
                                        $row = $result->fetch_assoc(); // Fetch customer details
                                
                                        // Store fetched customer details in variables
                                        $customer_id = $row['customer_id'];
                                        $customer_name = $row['customer_name'];
                                        $customer_mobile = $row['customer_mobile'];
                                        $alternate_customer_mobile = $row['alternate_customer_mobile'];
                                        $customer_village = $row['customer_village'];
                                        $customer_taluka = $row['customer_taluka'];
                                        $customer_district = $row['customer_district'];
                                    } else {
                                        echo "No customer found with the provided ID.";
                                        exit(); // Stop further execution
                                    }
                                } else {
                                    echo "No customer ID provided.";
                                    exit(); // Stop further execution
                                }
                                ?>
                                <form action="actions/edit_customers.php" method="post" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <h6>Customer Details</h6>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Customer Name</label>
                                                    <input type="text" class="form-control" name="name" id="name"
                                                        value="<?php echo $customer_name; ?>" required>
                                                    <input type="hidden" class="form-control" name="customer_id"
                                                        id="customer_id" value="<?php echo $customer_id; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="mobile">Customer Mobile</label>
                                                    <input type="text" class="form-control" name="mobile" id="mobile"
                                                        value="<?php echo $customer_mobile; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="alternate_mobile">Alternate Mobile Number</label>
                                                    <input type="text" class="form-control" name="alternate_mobile"
                                                        id="alternate_mobile"
                                                        value="<?php echo $alternate_customer_mobile; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="village">Customer Village</label>
                                                    <input type="text" class="form-control" name="village" id="village"
                                                        value="<?php echo $customer_village; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="taluka">Customer Taluka</label>
                                                    <input type="text" class="form-control" name="taluka" id="taluka"
                                                        value="<?php echo $customer_taluka; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="district">Customer District</label>
                                                    <input type="text" class="form-control" name="district"
                                                        id="district" value="<?php echo $customer_district; ?>"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer justify-content-center">
                                        <a href="Customers.php" class="btn btn-secondary curve-card"
                                            data-dismiss="modal">Close</a>
                                        <button type="submit"
                                            class="btn my-btn-primary-color curve-card">Submit</button>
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
    $(document).ready(function () {
        // Custom scripts if needed
    });
</script>