<?php
$current_page = "Inventory Management";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Inventory Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Manage Categories</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- curve-card -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <?php
                if (isset($_GET['id']) && $_GET['id'] !== "") {
                    $sql_check = "SELECT * FROM items_master WHERE item_id = {$_GET['id']}";
                    $result_status = mysqli_query($conn, $sql_check) or die("Query Failed.");
                    if (mysqli_num_rows($result_status) > 0) {
                        while ($row = mysqli_fetch_assoc($result_status)) {
                ?>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row justify-content-between">
                                            <div class="col-md-4">
                                                <h3 class="card-title">Edit Item Master Details</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body table-responsive">
                                        <div class="mb-3">
                                            <form action="actions/store/edit_item_master.php" method="post" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label for="item_name">Item Name</label>
                                                        <input type="hidden" class="form-control" id="item_id" name="item_id" value="<?= $row['item_id']; ?>" required>
                                                        <input type="text" class="form-control" id="item_name" name="item_name" value="<?= $row['item_name']; ?>" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="item_code">Lot No</label>
                                                        <input type="text" class="form-control" id="item_code" name="item_code" value="<?= $row['item_code']; ?>" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="parent_category">Product Category</label>
                                                        <select class="form-control" id="parent_category" name="parent_category" required>
                                                            <?php
                                                            // Fetch and populate parent categories dynamically using PHP
                                                            $sql = "SELECT category_id, category_name FROM items_categories WHERE parent_category_id = 0";

                                                            $result = mysqli_query($conn, $sql);
                                                            if ($result && mysqli_num_rows($result) > 0) {
                                                                while ($parentRow = mysqli_fetch_assoc($result)) {
                                                                    // Check if this parent category is the selected one
                                                                    $selected = ($parentRow['category_id'] == $row['category_id']) ? 'selected' : '';
                                                                    echo '<option value="' . $parentRow["category_id"] . '" ' . $selected . '>' . $parentRow["category_name"] . '</option>';
                                                                }
                                                            } else {
                                                                echo '<option value="" selected>No Product Category Found</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="sub_category">Product </label>
                                                        <select class="form-control" id="sub_category" name="sub_category" required>
                                                            <?php
                                                            // Fetch and populate sub-categories dynamically using PHP
                                                            $sql = "SELECT category_id, category_name FROM items_categories WHERE parent_category_id <> 0";

                                                            $result = mysqli_query($conn, $sql);
                                                            if ($result && mysqli_num_rows($result) > 0) {
                                                                while ($subRow = mysqli_fetch_assoc($result)) {
                                                                    // Check if this sub-category is the selected one
                                                                    $selected = ($subRow['category_id'] == $row['category_id']) ? 'selected' : '';
                                                                    echo '<option value="' . $subRow["category_id"] . '" ' . $selected . '>' . $subRow["category_name"] . '</option>';
                                                                }
                                                            } else {
                                                                echo '<option value="" selected>No Product Found</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>


                                                    <div class="form-group">
                                                        <label for="variety">Size</label>
                                                        <select class="form-control" id="variety" name="variety" required>
                                                            <?php
                                                            // Fetch and populate variation types dynamically using PHP
                                                            $sql = "SELECT DISTINCT variation_type,variation_id FROM items_variations";

                                                            $result = mysqli_query($conn, $sql);
                                                            if ($result && mysqli_num_rows($result) > 0) {
                                                                while ($variationRow = mysqli_fetch_assoc($result)) {
                                                                    // Check if this variation type is the selected one
                                                                    $selected = ($variationRow['variation_id'] == $row['variation_id']) ? 'selected' : '';
                                                                    echo '<option value="' . $variationRow["variation_type"] . '" ' . $selected . '>' . $variationRow["variation_type"] . '</option>';
                                                                }
                                                            } else {
                                                                echo '<option value="" disabled>No Size Found</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="variation_value">Unit </label>
                                                        <select class="form-control" id="variation_value" name="variation_value" required>
                                                            <option value="" selected>Select Unit </option>
                                                            <?php
                                                            // Fetch and populate variation values dynamically using PHP
                                                            $sql = "SELECT variation_id, variation_value FROM items_variations";

                                                            $result = mysqli_query($conn, $sql);
                                                            if ($result && mysqli_num_rows($result) > 0) {
                                                                while ($variationRow = mysqli_fetch_assoc($result)) {
                                                                    // Check if this variation value is the selected one
                                                                    $selected = ($variationRow['variation_id'] == $row['variation_id']) ? 'selected' : '';
                                                                    echo '<option value="' . $variationRow["variation_id"] . '" ' . $selected . '>' . $variationRow["variation_value"] . '</option>';
                                                                }
                                                            } else {
                                                                echo '<option value="" disabled>No Unit  Found</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="quantity_in_stock">Quantity in Stock</label>
                                                        <input type="number" class="form-control" id="quantity_in_stock" value="<?= $row['quantity_in_stock']; ?>" name="quantity_in_stock" required>
                                                    </div>
                                                  
                                                   <div class="form-group">
                            <label for="date_of_manufacture">Date of Manufacture</label>
                            <input type="date" class="form-control datepicker" value="<?= $row['date_of_manufacture']; ?>" id="date_of_manufacture" name="date_of_manufacture" >
                        </div>
                        <div class="form-group">
                            <label for="expiry_date">Expiry Date</label>
                            <input type="date" class="form-control datepicker" value="<?= $row['expiry_date']; ?>" id="expiry_date" name="expiry_date" >
                        </div>
                                                </div>
                                                <div class="modal-footer justify-content-center">
                                                    <button type="button" class="btn btn-secondary curve-card" onclick="window.history.back();">Back</button>
                                                    <button type="submit" class="btn my-btn-primary-color curve-card">Submit</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                <?php
                        }
                    }
                } ?>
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
        // Function to fetch sub-categories based on the selected parent category and populate the select dropdown
        function fetchSubCategories(parentCategoryId) {
            $.ajax({
                url: 'actions/store/get_sub_categories.php',
                type: 'POST',
                data: {
                    parent_category_id: parentCategoryId
                },
                success: function(response) {
                    $('#sub_category').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching sub-categories:', error);
                }
            });
        }

        // Event handler for parent category selection change
        $('#parent_category').change(function() {
            var parentCategoryId = $(this).val();
            fetchSubCategories(parentCategoryId);
        });

        // Event handler for variation type selection change
        $('#variety').change(function() {
            var variationType = $(this).val(); // Get the selected variation type
            fetchVariationValues(variationType); // Call the function with the variation type
        });

        // Function to fetch variation values based on the selected variation type and populate the select dropdown
        function fetchVariationValues(variationType) {
            $.ajax({
                url: 'actions/store/get_variation_values.php',
                type: 'GET',
                dataType: 'json',
                data: {
                    variationType: variationType // Pass variation type instead of variation ID
                },
                success: function(data) {
                    $('#variation_value').empty().append('<option value="" selected>Select Variant Value</option>');
                    $.each(data, function(index, value) {
                        $('#variation_value').append('<option value="' + value.variation_id + '">' + value.variation_value + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching variation values:', error);
                }
            });
        }

        // Fetch variation types and populate the "Variation Type" select on document ready
        fetchVariationTypes();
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