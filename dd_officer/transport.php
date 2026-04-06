<?php
// ob_start();
$current_page = "Orders";
// Include your database connection file here
// include '../config/database.php';
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
// require('../config/function.php');

// Retrieve the order_id ID from the AJAX request
$order_id = $_GET['id'];


?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Add Transportation Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Add Transportation Details</li>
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
                                <li class="nav-item"><a class="nav-link" href="edit_sowing.php?id=<?= $lot_sg_id; ?>">Transport Details</a>
                                </li>

                            </ul>
                        </div>
                        <!-- .card-header -->
                        <div class="card-body">
                            <div class="tab-content">


                                <form action="actions/add_transport.php" method="POST" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <div class="card-header curve-card">
                                            <h3 class="card-title"><img src="../assets/uploads/icons/transport.png" alt="Icon" width="100" height="100" class="mr-2">Add Vehicle Details</h3>

                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-6 ">
                                                <div class="form-group">
                                                    <label for="">Driver Name</label>

                                                    <input type="text" class="form-control" name="order_id" id="order_id" value="<?php echo $order_id; ?>" hidden required>


                                                    <input type="text" class="form-control" name="driver_name" id="driver_name" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 ">
                                                <div class="form-group">
                                                    <label for="">Vehicle No</label>
                                                    <input type="text" class="form-control" name="vehicle_no" id="vehicle_no" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 ">
                                                <div class="form-group">
                                                    <label for="">Entry Reading</label>
                                                    <input type="number" class="form-control" name="entry_reading" id="entry_reading" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 ">
                                                <div class="form-group">
                                                    <label for="">Exit Reading</label>
                                                    <input type="number" class="form-control" name="exit_reading" id="exit_reading" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 ">
                                                <div class="form-group">
                                                    <label for="">Platform No</label>
                                                    <select name="platform_no" id="platform_no" class="form-control">
                                                        <option value="" selected disabled>Select Platform</option>
                                                        <option value="Platform No 1">Platform No 1</option>
                                                        <option value="Platform No 2">Platform No 2</option>
                                                        <option value="Platform No 3">Platform No 3</option>
                                                        <option value="Platform No 4">Platform No 4</option>
                                                        <option value="Platform No 5">Platform No 5</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- <div class="col-md-6 ">
                                                <div class="form-group">
                                                    <label for="">Delivery Charges</label>
                                                    <input type="number" class="form-control" name="delivery_charges" id="delivery_charges" required>
                                                </div>
                                            </div> -->

                                            <div class="col-md-6 ">
                                                <div class="form-group">
                                                    <label for="">Date</label>
                                                    <input type="date" class="form-control" name="out_date" id="out_date">
                                                </div>
                                            </div>
                                        </div>

                                        <hr>






                                    </div>
                                    <div class="card-footer text-center">
                                        <button onclick="history.back()" type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                                        <button type="submit" class="btn my-btn-primary-color curve-card" id="addtransport">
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

<?php require('includes/footer.php');
// ob_end_flush();
?>