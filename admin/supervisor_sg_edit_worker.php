<?php
ob_start();
$current_page = "Supervisor SG Sowing & Germinating";
// Include your database connection file here
// include '../config/database.php';
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// require('../config/function.php');


// Check if ID parameter is set in the URL
if (isset($_GET['id'])) {
    // Retrieve worker ID from URL parameter
    $worker_id = $_GET['id'];

    // Query to fetch worker details based on ID
    $query = "SELECT * FROM lot_sg__worker WHERE worker_id = $worker_id";
    $result = mysqli_query($conn, $query);

    // Check if the worker exists
    if (mysqli_num_rows($result) == 1) {
        // Fetch worker details
        $worker = mysqli_fetch_assoc($result);

        // Extract worker details

        $lot_sg_id = $worker['lot_sg_id'];
        $worker_name = $worker['worker_name'];
        $working_date = $worker['working_date'];
        $working_hr = $worker['working_hr'];

        // Handle form submission if POST request
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Retrieve updated form data
            $new_worker_name = $_POST['worker_name'];
            $new_working_hr = $_POST['working_hr'];

            // Update worker details in the database
            $update_query = "UPDATE lot_sg__worker SET worker_name='$new_worker_name', working_hr='$new_working_hr' WHERE worker_id = $worker_id";

            if (mysqli_query($conn, $update_query)) {
                // Redirect to a success page or display success message
                header("Location: supervisor_sg_edit_sowing.php?id=$lot_sg_id");
                exit();
            } else {
                // Display an error message if update fails
                echo "Error updating record: " . mysqli_error($conn);
            }
        }
    } else {
        // Display an error message if worker ID is invalid
        echo "Worker not found";
    }
} else {
    // Display an error message if ID parameter is not set in the URL
    echo "ID parameter missing";
}
 
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Labour Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Edit Labour Details</li>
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
                                <li class="nav-item"><a class="nav-link" href="edit_sowing.php?id=<?= $lot_sg_id; ?>">Edit Labour Details</a>
                                </li>

                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">

                                <form action="" method="post" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <div class="card-header curve-card">
                                            <h3 class="card-title"><img src="../assets/uploads/icons/labour.png" alt="Icon" width="50" height="50" class="mr-2">Edit Labour Details</h3>

                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-6 ">
                                                <div class="form-group">
                                                    <label for="">Name</label>

                                                    <input type="text" class="form-control" name="lot_sg_id" id="lot_sg_id" value="<?php echo $lot_sg_id; ?>" hidden required>
                                                    <?php

                                                    // Query to fetch worker names from workers table
                                                    $fetch_worker = "SELECT id, name FROM workers";
                                                    $result = $conn->query($fetch_worker);

                                                    // Close connection
                                                    $conn->close();

                                                    ?>
                                                    <select name="worker_name" id="worker_name" class="form-control select2 mr-2" required>
                                                        <option value="">Select Worker</option>
                                                        <?php
                                                        // Check if the query fetched any data
                                                        if ($result->num_rows > 0) {
                                                            // Output each worker as an option in the dropdown
                                                            while ($row = $result->fetch_assoc()) {
                                                                $selected = ($worker_name == $row['name']) ? 'selected' : '';
                                                                echo "<option value='" . $row['name'] . "' $selected>" . htmlspecialchars($row['name']) . "</option>";
                                                            }
                                                        } else {
                                                            echo "<option value=''>No workers available</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 ">
                                                <div class="form-group">
                                                    <label for="">Working Hour</label>
                                                    <select name="working_hr" id="working_hr" class="form-control" required>
                                                        <option value="" disabled> select</option>
                                                        <option value="Full Day" <?php if ($working_hr == "Full Day") echo "selected"; ?>> Full Day</option>
                                                        <option value="Half Day" <?php if ($working_hr == "Half Day") echo "selected"; ?>> Half Day</option>

                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <hr>






                                    </div>
                                    <div class="card-footer text-center">
                                        <button onclick="history.back()" type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                                        <button type="submit" class="btn my-btn-primary-color curve-card" id="editWorkerBtn">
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
ob_end_flush(); ?>