<?php
$current_page = "Items Variations";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Manage Variations</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Manage Variations</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- curve-card -->
    <section class="content">

        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">
                                    <h3 class="card-title">Items Variations Details</h3>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <!-- Form to add new parent category -->
                            <div class="mb-3">
                                <form action="actions/store/add_variation.php" method="post">
                                    <div class="form-group">
                                        <label for="variation_type">Variation Type :</label>
                                        <input type="text" class="form-control" id="variation_type" name="variation_type" required>
                                        <label for="variation_value">Variation Value :</label>
                                        <input type="text" class="form-control" id="variation_value" name="variation_value" required>
                                    </div>
                                    <button type="submit" class="btn add-button curve-card">Add Parent Category</button>
                                </form>
                            </div>

                            <!-- Table to display existing parent categories -->
                            <div class="mb-3">
                                <h2>Parent Categories</h2>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>variation_id</th>
                                                <th>variation_type</th>
                                                <th>variation_value</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Fetch parent categories from the database
                                            $sql = "SELECT * FROM items_variations";
                                            $result = $conn->query($sql);

                                            // Check if there are any rows returned
                                            if ($result->num_rows > 0) {
                                                // Output parent categories dynamically
                                                while ($row = $result->fetch_assoc()) {
                                                    echo "<tr>";
                                                    echo "<td>" . $row['variation_id'] . "</td>";
                                                    echo "<td>" . $row['variation_type'] . "</td>";
                                                    echo "<td>" . $row['variation_value'] . "</td>";
                                                    // Edit button
                                                    echo "<td><a href='edit_variation.php?variation_id=" . $row['variation_id'] . "' class='btn btn-info btn-sm rounded-pill ' data-toggle='tooltip' data-placement='top' title='Edit'><i class='fa fa-pencil fs-18'></i></a>
                                                    <a href='#' class='btn btn-danger btn-sm rounded-pill delete-variation' data-id='" . $row['variation_id'] . "' data-name='" . $row['variation_type'] . "' data-toggle='tooltip' data-placement='top' title='Delete'><i class='fa fa-trash fs-18'></i></a></td>";

                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='4'>No parent categories found</td></tr>";
                                            }
                                            ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>

             
            </div>
        </div>

    </section>

</div>



<?php require('models/store/add_Items_model.php'); ?>





<?php require('includes/footer.php'); ?>
<script src="ajax/store/update_status.js"></script>

<!-- <script src="ajax/manage_job.js"></script> -->
<script src="ajax/store/delete_parent_category.js"></script>




<script>
    $(document).ready(function() {  

        // Fetch and populate parent categories dynamically using AJAX
        $.ajax({
            url: 'actions/store/get_parent_categories.php',
            type: 'GET',
            success: function(response) {
                $('#parent_category_id').html(response);
            }
        });
    });
</script>

<script>
    // Check if the session variable for status is set
    <?php
    if (isset($_SESSION['status'])) {
    ?>

        // Display the appropriate SweetAlert message based on the status
        <?php
        if ($_SESSION['status_code'] == 'success') {
        ?>
            swal.fire("Success", "<?php echo $_SESSION['status']; ?>", "success");
        <?php
        } else if ($_SESSION['status_code'] == 'error') {
        ?>
            swal.fire("Error", "Error: <?php echo $_SESSION['status']; ?>", "error");
        <?php
        }
        ?>


        // Unset the session variable after displaying the alert
        <?php
        unset($_SESSION['status']);
        unset($_SESSION['status_code']);
        ?>

    <?php
    }
    ?>
</script>