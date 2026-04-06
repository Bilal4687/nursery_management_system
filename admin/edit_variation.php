<?php
$current_page = "Categories";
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
                                    <h3 class="card-title">Edit Items Variations Details</h3>
                                </div>
                            </div>
                        </div>

                        <?php

                        // Fetch data for the selected variation
                        $variationId = $_GET['variation_id'];
                        $sql = "SELECT variation_id, variation_type, variation_value FROM items_variations WHERE variation_id = $variationId";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        ?>

                        <div class="card-body table-responsive">
                            <!-- Form to add new parent category -->
                            <div class="mb-3">
                                <form action="actions/store/edit_variation.php" method="post">
                                    <div class="form-group">
                                        <label for="variation_type">Size</label>
                                        <!-- Pre-fill the variation type input field -->
                                        <input type="hidden" class="form-control" id="variation_id" name="variation_id" value="<?= $row['variation_id']; ?>" required>
                                        <input type="text" class="form-control" id="variation_type" name="variation_type" value="<?= $row['variation_type']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="variation_value">Unit</label>
                                        <!-- Pre-fill the variation value input field -->
                                        <input type="text" class="form-control" id="variation_value" name="variation_value" value="<?= $row['variation_value']; ?>" required>
                                    </div>
                                    <button type="submit" class="btn add-button curve-card">Save Changes</button>
                                </form>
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