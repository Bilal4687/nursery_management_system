<?php
$current_page = "Purchase Management";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Purchase Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Purchase Management</li>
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
                                <div class="col-4">
                                    <h3 class="card-title"> Purchase Details</h3>
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-md add-button  curve-card" data-toggle="modal" data-target="#add_items_model">
                                        <i class="fa fa-plus" aria-hidden="true"></i> Add New Purchase
                                    </button>


                                </div>

                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th>Purchase Id</th>
                                        <th>Product</th>
                                        <th>Item Name</th>
                                        <th>Lot No</th>
                                        <th>Size</th>
                                        <th>Unit</th>
                                        <th>Quantity Purchased</th>
                                        <th>Invoice Number</th>
                                        <th>Attachment</th>
                                        <th>Purchase Date</th>
                                        <th>Manufacture Date</th>
                                        <th>Expiry Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT 
                    ph.purchase_id,
                    ph.item_code,
                    ph.item_name,
                    ph.unit_price,
                    ph.quantity_purchased,
                    ph.attachment,
                    ph.invoice_number,
                    ph.date_of_manufacture,
                    ph.expiry_date,
                    ph.purchase_date,
                    ic.category_id AS purchase_category_id,
                    ic.category_name AS purchase_category_name,
                    ic.parent_category_id AS purchase_parent_category_id,
                    iv.variation_id,
                    iv.variation_type,
                    iv.variation_value
                FROM 
                    purchase_history ph
                LEFT JOIN 
                    items_categories ic ON ph.category_id = ic.category_id
                LEFT JOIN 
                    items_variations iv ON ph.variation_id = iv.variation_id;";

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
                                            <tr class="<?= $expiredClass ?>" title="<?= $hoverText ?? '' ?>">
                                                <td><?= $row['purchase_id'] ?></td>
                                                <td><?= $row['purchase_category_name'] ?></td>
                                                <td><?= $row['item_name'] ?></td>
                                                <td><?= $row['item_code'] ?></td>
                                                <td><?= $row['variation_type'] ?></td>
                                                <td><?= $row['variation_value'] ?></td>
                                                <td class="font-weight-bold"><?= $row['quantity_purchased'] ?></td>
                                                <td><?php echo empty($row['invoice_number']) ? 'NA' : $row['invoice_number']; ?></td>
                                                <td>
                                                    <!-- View attachment (link triggers lightbox) -->
                                                    <?php if (empty($row['attachment'])) : ?>
                                                        NA
                                                    <?php elseif (pathinfo($row['attachment'], PATHINFO_EXTENSION) === 'pdf') : ?>
                                                        <a href="../assets/uploads/<?= $row['attachment'] ?>" class="text-dark" target="_blank">View PDF</a>
                                                    <?php else : ?>
                                                        <a href="../assets/uploads/<?= $row['attachment'] ?>" class="text-dark" data-lightbox="attachments" data-title="Attachment">View</a>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= date('d-M-Y', strtotime($row['purchase_date'])); ?></td>
                                                <td><?= $row['date_of_manufacture'] ? date('d-M-Y', strtotime($row['date_of_manufacture'])) : 'NA'; ?></td>
                                                <td><?= $row['expiry_date'] ? date('d-M-Y', strtotime($row['expiry_date'])) : 'NA'; ?></td>
                                                <td>
                                                    <!-- Edit item -->
                                                    <!-- <a class="btn btn-info btn-sm rounded-pill" href="edit_item_master.php?id=<?= $row['item_id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit">
                            <i class="fa fa-pencil fs-18"></i>
                        </a> -->
                                                    <!-- Delete item -->
                                                    <a class="btn btn-danger btn-sm rounded-pill delete-purchase" href="#" data-id="<?= $row['purchase_id'] ?>" data-toggle="tooltip" data-placement="top" title="Delete">
                                                        <i class="fa fa-trash fs-18"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        // No data found message
                                        echo "<tr><td colspan='13'>No data found</td></tr>";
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



<?php require('models/store/add_Inward_Items_model.php'); ?>






<?php require('includes/footer.php'); ?>
<script src="ajax/store/update_status.js"></script>

<script src="ajax/store/manage_job.js"></script>
<script src="ajax/store/delete_item_master.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>


<script>
    // PDF.js initialization for displaying PDFs in the lightbox
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Lightbox for all PDF links
        lightbox.option({
            'resizeDuration': 200,
            'wrapAround': true,
            'alwaysShowNavOnTouchDevices': true,
            'disableScrolling': true,
            'showImageNumberLabel': false,
            'imageFadeDuration': 300,
            'fadeDuration': 300,
            'positionFromTop': 100,
            'disableKeyboardControls': false, // Enable keyboard controls
            'disableZoom': false, // Enable zooming
            'disableDownload': false, // Enable downloading
            'disableExternalLinks': false, // Allow external links in lightbox
            'fileExt': 'pdf' // Specify file extension for PDFs
        });
    });
</script>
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