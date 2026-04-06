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
                    <h1 class="m-0">Manage Categories</h1>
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
                if (isset($_GET['Category_id']) && $_GET['Category_id'] !== "") {
                    $sql_check = "SELECT * FROM items_categories WHERE category_id = {$_GET['Category_id']}";
                    $result_status = mysqli_query($conn, $sql_check) or die("Query Failed.");
                    if (mysqli_num_rows($result_status) > 0) {
                        while ($row = mysqli_fetch_assoc($result_status)) {
                ?>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row justify-content-between">
                                            <div class="col-md-4">
                                                <h3 class="card-title">Parent Categories Details</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body table-responsive">
                                        <div class="mb-3">
                                            <h2>Edit Product Category	</h2>
                                            <form action="actions/store/edit_parent_category.php" method="post">
                                                <div class="form-group">
                                                    <label for="parent_category_name">Product Category :</label>
                                                    <!-- Output the value of parent category name -->
                                                    <input type="hidden" class="form-control" id="category_id" name="category_id" value="<?= $row['category_id']; ?>" required>

                                                    <input type="text" class="form-control" value="<?= $row['category_name']; ?>" id="parent_category_name" name="parent_category_name" required>
                                                </div>
                                                <button type="submit" class="btn add-button curve-card">Save Changes</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    }
                } elseif (isset($_GET['ParentCategory_id']) && $_GET['ParentCategory_id'] !== "") {
                    // Fetch data for the selected category
                    $categoryId = $_GET['ParentCategory_id'];
                    $sql = "SELECT category_id, category_name, parent_category_id FROM items_categories WHERE category_id = $categoryId";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_assoc($result);
                ?>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">
                                    <h3 class="card-title">Categories Details</h3>
                                </div>
                            </div>
                        </div>
                        <div class="card-body table-responsive">
                            <div class="mb-3">
                                <h2>Edit New Category</h2>
                                    <form action="actions/store/edit_category.php" method="post">
                                        <div class="form-group">
                                            <label for="category_name">Product</label>
                                            <!-- Pre-fill the category name input field -->
                                            <input type="hidden" class="form-control" id="category_id" name="category_id" value="<?= $row['category_id']; ?>" required>
                                            <input type="text" class="form-control" id="category_name" name="category_name" value="<?= $row['category_name']; ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="parent_category_id">Product Category</label>
                                            <select class="form-control" id="parent_category_id" name="parent_category_id" required>
                                                <?php
                                                // Fetch and populate parent categories dynamically using PHP
                                                $sql = "SELECT category_id, category_name FROM items_categories WHERE parent_category_id = 0";
                                                
                                                $result = mysqli_query($conn, $sql);                         
                                                if ($result && mysqli_num_rows($result) > 0) {
                                                    while ($parentRow = mysqli_fetch_assoc($result)) {
                                                        // Check if this parent category is the selected one
                                                        $selected = ($parentRow['category_id'] == $row['parent_category_id']) ? 'selected' : '';
                                                        echo '<option value="' . $parentRow["category_id"] . '" ' . $selected . '>' . $parentRow["category_name"] . '</option>';
                                                    }
                                                } else {
                                                    echo '<option value="" selected>No Parent Categories Found</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn add-button curve-card">Save Changes</button>
                                    </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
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