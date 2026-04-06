<?php
$current_page = "Material Requests";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<style>
    .bg-sucess-light {
        background-color: #d9fdd3 !important;
    }

    .bg-danger-light {
        background-color: #FF7F7F !important;
    }
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Material Requests</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Material Requests</li>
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
                                    <h3 class="card-title">Material Requests Details</h3>
                                </div>
                                <!-- <div class="col-md-1">
                                    <button type="button" class="btn btn-md add-button  curve-card" data-toggle="modal" data-target="#add_items_model">
                                        <i class="fa fa-plus" aria-hidden="true"></i> Add New
                                    </button>


                                </div> -->

                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table table-sm nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th>Request ID</th>
                                        <th>Date</th>
                                        <th>Request For</th>
                                        <th>Lot No</th>
                                        <th>Item Name</th>
                                        <th>Product</th>
                                        <th>Size</th>
                                        <th>Unit</th>
                                        <th>Qty Requested</th>
                                        <th>Item Returned</th>
                                        <th>Tray</th>
                                        <th>Tray Demand</th>
                                        <th>Tray Return</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT r.request_id, r.request_for, r.lot_sg_id,r.remark, r.coco_item_id, r.lot_gcs_id, r.lot_no, r.shed, r.quantity_requested, r.item_used, r.item_returned, r.item_remaining, r.request_status, r.return_status, r.supervisor_user_id, r.tray_quantity_requested,r.tray_item_id, r.tray_returned, r.created_at, im.item_name, im2.item_name AS tray_name, ic.category_name, iv.variation_type, iv.variation_value FROM request r 
                                            LEFT JOIN items_master im ON r.item_id = im.item_id
                                            LEFT JOIN items_categories ic ON im.category_id = ic.category_id
                                            LEFT JOIN items_variations iv ON im.variation_id = iv.variation_id
                                            LEFT JOIN items_master im2 ON r.tray_item_id = im2.item_id;";

                                    $result = $conn->query($sql);

                                    // Check if there are any rows returned
                                    if ($result && $result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {
                                            $badge_class = '';
                                            switch ($row['request_for']) {
                                                case 'Demand':
                                                    $badge_class = 'badge-info';
                                                    break;
                                                case 'Return':
                                                    $badge_class = 'badge-danger';
                                                    break;
                                                default:
                                                    $badge_class = 'badge-warning'; // Default to secondary if status is not recognized
                                                    break;
                                            }
                                    ?>
                                            <tr class="<?= ($row['request_status'] == 'Return Approved' || $row['request_status'] == 'Demand Approved') ? 'bg-sucess-light' : ($row['request_status'] == 'Rejected' ? 'bg-danger-light' : ''); ?>">
                                                <td><?= $row['request_id'] ?></td>
                                                <td><?= date('d-M-Y', strtotime($row['created_at'])) ?></td>
                                                <td><span class="badge <?= $badge_class; ?>"><?= $row['request_for']; ?></span></td>
                                                <td><?= $row['lot_no'] ?></td>
                                                <!-- <td><?= $row['shed'] ?></td> -->
                                                <td><?= $row['item_name'] ?></td>
                                                <td><?= $row['category_name'] ?></td>
                                                <td><?= $row['variation_type'] ?></td>
                                                <td><?= $row['variation_value'] ?></td>
                                                <td><strong><?= $row['quantity_requested'] ?></strong></td>
                                                <td><strong><?= $row['item_returned'] ?></strong></td>
                                                <td><strong><?= $row['tray_name'] ?></strong></td>
                                                <td><strong><?= $row['tray_quantity_requested'] ?></strong></td>
                                                <td><strong><?= $row['tray_returned'] ?></strong></td>
                                                <td>
                                                    <select title="<?= $row['remark']; ?>" data-item_name="<?php echo $row['item_name'] ?>" data-id="<?= $row['request_id']; ?>" data-tray-id="<?= $row['tray_item_id']; ?>" data-coco-id="<?= $row['coco_item_id']; ?>" class="request_status form-control form-control-sm" <?= ($row['request_status'] == 'Return Approved' || $row['request_status'] == 'Demand Approved') ? 'disabled' : ''; ?>>
                                                        <?php if ($row['request_for'] == 'Return') : ?>
                                                            <option value="Return Pending" <?= ($row['request_status'] == 'Return Pending') ? 'selected' : '' ?>>Return Pending</option>
                                                            <option value="Return Approved" <?= ($row['request_status'] == 'Return Approved') ? 'selected' : '' ?>>Return Approved</option>
                                                        <?php else : ?>
                                                            <option value="Demand Pending" <?= ($row['request_status'] == 'Demand Pending') ? 'selected' : '' ?>>Demand Pending</option>
                                                            <option value="Demand Approved" <?= ($row['request_status'] == 'Demand Approved') ? 'selected' : '' ?>>Demand Approved</option>
                                                        <?php endif; ?>
                                                        <option value="Rejected" <?= ($row['request_status'] == 'Rejected') ? 'selected' : '' ?>>Rejected</option>
                                                    </select>
                                                </td>

                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        // No data found message
                                        echo "<tr><td colspan='14'>No data found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>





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



<!-- Modals -->
<div class="modal fade" id="AddLotNumber" tabindex="-1" aria-labelledby="AddLotNumberLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- Use modal-lg for larger modal -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddLotNumberLabel">Add Lot Number</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="lotNumberForm" action="actions/store/update_request_status.php" method="POST">
                    <input type="hidden" id="requestId" name="requestId">
                    <input type="hidden" id="tray_id" name="tray_id">
                    <input type="hidden" id="coco_id" name="coco_id">
                    <div class="form-group">
                        <label for="quantity_requested">Quantity Requested</label>
                        <input type="text" class="form-control" id="quantity_requested" name="quantity_requested" disabled>
                    </div>

                    <!-- Table for displaying lot numbers -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Variety Name</th>
                                    <th>Lot Number</th>
                                    <th>Available Quantity</th>
                                    <th>Take Quantity</th>
                                </tr>
                            </thead>
                            <tbody id="lotTableBody">
                                <!-- Rows will be populated dynamically using JavaScript -->
                            </tbody>
                        </table>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="remarksModal" tabindex="-1" aria-labelledby="remarksModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="remarksModalLabel">Add Remarks</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="remarksForm" action="actions/store/update_request_status.php" method="POST">
                    <!-- Hidden input field to store request_id -->
                    <input type="hidden" id="requestId" name="requestId">
                    <div class="form-group">
                        <label for="remarks">Remarks:</label>
                        <textarea class="form-control" id="remarks" name="remarks" required></textarea>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>




<?php require('includes/footer.php'); ?>
<script src="ajax/store/update_status.js"></script>

<script src="ajax/store/manage_job.js"></script>
<script src="ajax/store/delete_item_master.js"></script>

<script>
    $(document).ready(function() {
        // Handle onchange event for request_status select element
        $('body').on('change', '.request_status', function(e) {
            const id = $(this).data("id");
            const value = $(this).val();
            const trayId = $(this).data("tray-id"); // Retrieve tray_id from the selected option
            const cocoItemId = $(this).data("coco-id"); // Retrieve coco_item_id from the selected option

            // Handle "Rejected" status
            if (value === 'Rejected') {
                $('#requestId').val(id); // Populate request_id in the modal
                $('#remarksModal').modal('show'); // Show modal for remarks
            }
            // Handle "Demand Approved" with trayId
            else if (value === 'Demand Approved' && trayId != 0) {
                const item_name = $(this).data("item_name");
                $('#requestId').val(id);
                $('#tray_id').val(trayId);
                $('#coco_id').val(cocoItemId);
                fetchItemCodes(id, item_name); // Fetch item codes for modal
                $('#AddLotNumber').modal('show');
            }
            // Handle "Demand Approved" without trayId
            else if (value === 'Demand Approved' && trayId == 0) {
                updateRequestStatus(id, value, null, trayId, cocoItemId); // Pass trayId and cocoItemId
            }
            // Handle other statuses
            else {
                updateRequestStatus(id, value, null, trayId, cocoItemId); // Pass trayId and cocoItemId
            }

        });

        // Handle form submission for remarks modal (Rejected status)
        $('#remarksForm').on('submit', function(e) {
            e.preventDefault(); // Prevent default form submission
            const id = $('#requestId').val();
            const value = 'Rejected';

            // Send AJAX request to update the status
            updateRequestStatus(id, value, {
                remarks: $('#remarks').val()
            }, null, null);
            $('#remarksModal').modal('hide'); // Hide modal after submission
        });

        // Handle form submission for Add Lot Number modal (Demand Approved status)
        $('#lotNumberForm').on('submit', function(e) {
            e.preventDefault(); // Prevent default form submission
            const id = $('#requestId').val();
            const value = 'Demand Approved';
            const trayId = $('#tray_id').val();
            const cocoId = $('#coco_id').val(); // Fetch cocoId

            // Collect lot numbers and quantities
            const itemData = [];
            $('#lotTableBody tr').each(function() {
                const item_id = $(this).find('.take-quantity').data('item_id');
                const lot_no = $(this).find('td:nth-child(2)').text();
                const take_qty = $(this).find('.take-quantity').val();

                if (take_qty > 0) {
                    itemData.push({
                        item_id,
                        lot_no,
                        take_qty
                    });
                }
            });

            // Send AJAX request to update the status
            updateRequestStatus(id, value, itemData, trayId, cocoId);
            $('#AddLotNumber').modal('hide'); // Hide modal after submission
        });


        // Function to update request status via AJAX
        function updateRequestStatus(id, value, itemData, trayId, cocoId) {
            $.ajax({
                type: "POST",
                url: "actions/store/update_request_status.php",
                data: {
                    id: id,
                    value: value,
                    itemData: itemData, // Optional data for "Demand Approved"
                    trayId: trayId, // Pass trayId if available
                    cocoId: cocoId // Pass cocoId if available
                },
                success: function(response) {
                        
                      
                    toastr.success("Request status updated successfully!"); // Show success notification
                  location.reload(); // Reload the page to reflect changes
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText); // Log any errors
                    toastr.error("Failed to update request status!"); // Show error notification
                }
            });
        }

        // Function to fetch item codes and populate the select dropdown
        function fetchItemCodes(requestId, item_name) {
            $.ajax({
                type: "POST",
                url: "actions/store/get_item_codes.php",
                data: {
                    requestId: requestId,
                    itemName: item_name
                },
                success: function(response) {
                    const data = JSON.parse(response);

                    if (data.itemCodes && data.quantityRequested) {
                        // Populate the quantity_requested field
                        if (data.quantityRequested.length > 0) {
                            $('#quantity_requested').val(data.quantityRequested[0].quantity_requested);
                        } else {
                            $('#quantity_requested').val('');
                        }

                        // Clear and populate the table
                        $('#lotTableBody').empty();
                        data.itemCodes.forEach(function(item) {
                            const row = `
                        <tr>
                            <td>${item_name}</td>
                            <td>${item.item_code}</td>
                            <td>${item.quantity_in_stock}</td>
                            <td><input type="number" class="form-control take-quantity" name="take_quantity[]" data-item_id="${item.item_id}" max="${item.quantity_in_stock}" min="0"></td>
                        </tr>
                    `;
                            $('#lotTableBody').append(row);
                        });
                    } else {
                        console.error('Invalid response structure:', data);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching item codes:', error);
                }
            });
        }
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