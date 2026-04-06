<?php
$current_page = "worker_management";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"> Manage Workers</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Manage Workers</li>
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
                                    <h3 class="card-title">Workers Details</h3>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-md add-button curve-card" data-toggle="modal" data-target="#add_worker_modal">
                                        <i class="fa fa-plus" aria-hidden="true"></i> Add New Worker
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table class="table nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th>Worker ID</th>
                                        <th>Name</th>
                                        <th>Contact</th>
                                        <th>Aadhar No</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT * FROM workers"; // Query to fetch workers from the database
                                    $result = $conn->query($sql);

                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {
                                    ?>
                                            <tr>
                                                <td><?= $row['id'] ?></td>
                                                <td><?= htmlspecialchars($row['name']) ?></td>
                                                <td><?= $row['contact'] ? htmlspecialchars($row['contact']) : 'N/A'; ?></td>
                                                <td><?= $row['aadhar_no'] ? htmlspecialchars($row['aadhar_no']) : 'N/A'; ?></td>
                                                <td>
                                                    <a href="edit_worker2.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm rounded-pill">
                                                        <i class="fa fa-pencil"></i> 
                                                    </a>

                                                    <!-- Delete worker -->
                                                    <a class="btn btn-danger btn-sm rounded-pill delete-btn" href="#" data-id="<?= $row['id'] ?>" data-toggle="tooltip" data-placement="top" title="Delete">
                                                        <i class="fa fa-trash fs-18"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='6'>No workers found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>

                <!-- Add some custom CSS for table responsiveness -->
                <style>
                    .table-nowrap {
                        white-space: nowrap;
                    }
                </style>

            </div>
        </div>
</div>
</section>
</div>



<!-- Bootstrap Modal -->
<div class="modal fade bd-example-modal-lg Project" id="add_worker_modal" tabindex="-1" role="dialog" aria-labelledby="addWorkerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="addWorkerModalLabel">
                    <i class="nav-icon fas fa-plus m-1"></i>Add New Worker
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form action="actions/supervisor_sg/save_worker2.php" method="post">
                    <div class="modal-body">
                        <div class="row">
                            <!-- Worker Name -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="worker_name">Worker Name</label>
                                    <input type="text" class="form-control" name="name" id="worker_name" required>
                                </div>
                            </div>

                            <!-- Contact (Optional) -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="worker_contact">Contact (Optional)</label>
                                    <input type="text" class="form-control" name="contact" id="worker_contact" placeholder="Enter contact number">
                                </div>
                            </div>

                            <!-- Aadhar No (Optional) -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="worker_aadhar">Aadhar No (Optional)</label>
                                    <input type="text" class="form-control" name="aadhar_no" id="worker_aadhar" placeholder="Enter Aadhar number">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn my-btn-primary-color curve-card">Add Worker</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>






<?php require('includes/footer.php'); ?>
<script src="ajax/supervisor_sg/update_status.js"></script>

<script src="ajax/supervisor_sg/manage_job.js"></script>
<script src="ajax/supervisor_sg/delete_item_master.js"></script>
<script>


$('.delete-btn').click(function(e) {
        e.preventDefault();
        
        var item_id = $(this).data('id');
        
        // Confirmation dialog using SweetAlert
        Swal.fire({
            title: 'Are you sure?',
            text: 'You will not be able to recover this item!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // AJAX request to delete the item
                $.ajax({
                    url: 'actions/supervisor_sg/delete_worker.php',
                    type: 'POST',
                    data: { item_id: item_id },
                    success: function(response) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'The item has been deleted.',
                            icon: 'success'
                        }).then((result) => {
                            // Reload the page or update the item list
                            location.reload(); // Reload the page
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error deleting item:', error);
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while deleting the item.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    });










    $(document).ready(function() {
        // Function to fetch parent categories and populate the select dropdown
        function fetchParentCategories() {
            $.ajax({
                url: 'actions/supervisor_sg/get_parent_categories.php',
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
                url: 'actions/supervisor_sg/get_sub_categories.php',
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
                url: 'actions/supervisor_sg/get_variation_types.php',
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
                url: 'actions/supervisor_sg/get_variation_values.php',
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