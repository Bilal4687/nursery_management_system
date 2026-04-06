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
                        <li class="breadcrumb-item active">Inventory Management</li>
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
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">
                                    <h3 class="card-title">Item Master Details</h3>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-md add-button  curve-card" data-toggle="modal" data-target="#add_items_model">
                                        <i class="fa fa-plus" aria-hidden="true"></i> Add New Inventory
                                    </button>
                                </div>

                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                           <table class="table nowrap" id="example1">
    <thead>
        <tr>
            <th>Item ID</th>
            <th>Product Category</th>
            <th>Product</th>
            <th>Item Name</th>
               <!-- <th>Item Code</th>-->
          <th>Lot No</th>
            <th>Size</th>
            <th>Unit</th>
            <!-- <th>Unit Price</th> -->
            <th>Quantity in Stock</th>
            <th>Created</th>
            <th>Manufacture Date</th>
            <th>Expiry Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT 
                    i.item_id,
                    item_code,
                    i.item_name, 
                    i.date_of_manufacture, 
                    i.expiry_date,
                    c.category_name, 
                    pc.category_name as parent_category_name, 
                    v.variation_type, 
                    v.variation_value, 
                    i.unit_price, 
                    i.quantity_in_stock,
                    i.created_date 
                FROM 
                    items_master i 
                LEFT JOIN 
                    items_categories c ON i.category_id = c.category_id 
                LEFT JOIN 
                    items_variations v ON i.variation_id = v.variation_id 
                LEFT JOIN 
                    items_categories pc ON c.parent_category_id = pc.category_id
                ORDER BY 
                    i.item_id DESC;";

        $result = $conn->query($sql);

        // Check if there are any rows returned
        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                $expiredClass = '';
                $hoverText = '';

                if (!empty($row['expiry_date'])) {
                    // Calculate the difference between the current date and the expiry date
                    $currentDate = new DateTime();
                    $expiryDate = new DateTime($row['expiry_date']);
                    $interval = $currentDate->diff($expiryDate);
                    $daysLeft = $interval->days;

                    // Check if the product is within 30 days of its expiry date
                    if ($daysLeft <= 30 && $currentDate <= $expiryDate) {
                        $expiredClass = 'expired';
                        $hoverText = "This product will expire in $daysLeft days";
                    }
                }
        ?>
                <tr class="<?= $expiredClass ?>" title="<?= $hoverText ?>">
                    <td><?= $row['item_id'] ?></td>
                    <td><?= $row['parent_category_name'] ?></td>
                    <td><?= $row['category_name'] ?></td>
                    <td><?= $row['item_name'] ?></td>
                    <td><?= $row['item_code'] ?></td>
                    <td><?= $row['variation_type'] ?></td>
                    <td><?= $row['variation_value'] ?></td>
                    <td class="font-weight-bold"><?= $row['quantity_in_stock'] ?></td>
                    <td><?= date('d-M-Y', strtotime($row['created_date'])); ?></td>
                    <td><?= $row['date_of_manufacture'] ? date('d-M-Y', strtotime($row['date_of_manufacture'])) : 'NA'; ?></td>
                    <td><?= $row['expiry_date'] ? date('d-M-Y', strtotime($row['expiry_date'])) : 'NA'; ?></td>
                    <td>
                        <!-- Show item details -->

                        <!-- Edit item -->
                        <a class="btn btn-info btn-sm rounded-pill" href="edit_item_master.php?id=<?= $row['item_id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit">
                            <i class="fa fa-pencil fs-18"></i>
                        </a>
                        <!-- Delete item -->
                        <a class="btn btn-danger btn-sm rounded-pill delete_item_master" href="#" data-id="<?= $row['item_id'] ?>" data-toggle="tooltip" data-placement="top" title="Delete">
                            <i class="fa fa-trash fs-18"></i>
                        </a>
                    </td>
                </tr>
        <?php
            }
        } else {
            // No data found message
            echo "<tr><td colspan='12'>No data found</td></tr>";
        }
        ?>
    </tbody>
</table>

<!-- Add some CSS for the expired class -->
<style>
    .expired {
        background-color: lightcoral;
    }
</style>





                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
        </div>
</div>
</section>
</div>



<?php require('models/store/add_Items_model.php'); ?>






<?php require('includes/footer.php'); ?>
<script src="ajax/store/update_status.js"></script>

<script src="ajax/store/manage_job.js"></script>
<script src="ajax/store/delete_item_master.js"></script>
<script>
    $(document).ready(function() {
        // Function to fetch parent categories and populate the select dropdown
        function fetchParentCategories() {
            $.ajax({
                url: 'actions/store/get_parent_categories.php',
                type: 'GET',
                success: function(response) {
                    $('#parent_category').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching parent categories:', error);
                }
            });
        }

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

        // Function to fetch variation types and populate the select dropdown
        function fetchVariationTypes() {
            $.ajax({
                url: 'actions/store/get_variation_types.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    // Populate the select options with variation types
                    data.forEach(function(variation) {
                        $('#variety').append('<option value="' + variation.variation_type + '">' + variation.variation_type + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching variation types:', error);
                }
            });
        }

        // Initial loading of parent categories
        fetchParentCategories();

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