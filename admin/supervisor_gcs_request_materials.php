<?php

$current_page = "Request Material";

require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Initialize an empty array to store results
$results = [];


// Check if the user ID is available in the session
// if (!isset($_SESSION['user_id'])) {
//     echo "User ID not found in the session.";
//     exit;
// }

// // Check if the user is an admin
// $is_admin = isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'Admin';
// $supervisorUserId = (int)$_SESSION['user_id'];

// // Prepare the SQL query

//     // For admin, fetch all requests without supervisor_user_id filter
    // $query = "SELECT 
    //     r.request_id, r.remark, r.request_for, im.item_id, im.item_name, im.variation_id, 
    //     im.quantity_in_stock, r.supervisor_user_id, r.request_status, r.shed, 
    //     r.item_id AS requested_item, r.item_used, r.quantity_requested, 
    //     r.item_returned, r.item_remaining, r.return_status,
    //     iv.variation_value, iv.variation_type
    // FROM 
    //     request r 
    // LEFT JOIN 
    //     items_master im ON r.item_id = im.item_id
    // LEFT JOIN 
    //     items_variations iv ON im.variation_id = iv.variation_id
    // ORDER BY 
    //     r.request_id DESC";
//     $result = mysqli_query($conn, $query);
// Check if the supervisor user ID is available in the session

if (isset($_SESSION['user_id'])) {
    
    $supervisorUserId = $_SESSION['user_id'];

    $query = "SELECT r.request_id, r.remark, r.request_for, im.item_id, im.item_name, im.variation_id, im.quantity_in_stock, r.supervisor_user_id,
    r.request_id, r.request_status, r.shed, r.item_id AS requested_item, r.item_used, r.quantity_requested, r.item_returned, r.item_remaining, r.return_status,
    iv.variation_value, iv.variation_type
    FROM request r 
    JOIN items_master im ON r.item_id = im.item_id
    JOIN items_variations iv ON im.variation_id = iv.variation_id
    -- WHERE r.supervisor_user_id = ? 
    ORDER BY r.supervisor_user_id DESC";

    // $query = "SELECT r.request_id, r.request_for, im.item_id, im.item_name, im.variation_id, im.quantity_in_stock,r.supervisor_user_id,
    // iv.variation_id, iv.item_id, iv.variation_type,iv.variation_value, r.request_id, r.request_status, r.variation_id, r.shed, r.item_id AS requested_item, r.item_used, r.quantity_requested, r.item_returned, r.item_remaining, r.request_date, r.return_status
    // FROM request r 
    // JOIN items_master im ON r.item_id = im.item_id
    // JOIN items_variations iv ON r.variation_id = iv.variation_id
    // WHERE r.supervisor_user_id = ?";


    $stmt = $conn->prepare($query);
    // $stmt->bind_param("i", $supervisorUserId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are any rows fetched
    if ($result->num_rows > 0) {
        // Loop through each row and add it to the $results array
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
    }

    // Close the prepared statement
    $stmt->close();
}


// if (isset($_SESSION['user_id'])) {
//     $userId = $_SESSION['user_id'];

//     // First get user_type of logged in user
//     $query = "SELECT user_type FROM users WHERE user_id = ?";
//     $stmt = $conn->prepare($query);
//     $stmt->bind_param("i", $userId);
//     $stmt->execute();
//     $stmt->bind_result($userType);
//     $stmt->fetch();
//     $stmt->close();

//     // Now build main query
//     $sql = "SELECT r.request_id, r.remark, r.request_for, im.item_id, im.item_name, im.variation_id, im.quantity_in_stock,
//                    r.supervisor_user_id, r.request_status, r.shed, r.item_id AS requested_item, 
//                    r.item_used, r.quantity_requested, r.item_returned, r.item_remaining, r.return_status,
//                    iv.variation_value, iv.variation_type
//             FROM request r
//             JOIN items_master im ON r.item_id = im.item_id
//             JOIN items_variations iv ON im.variation_id = iv.variation_id";

//     if ($userType == 'supervisor') {
//         // Restrict only supervisor’s own records
//         $sql .= " WHERE r.supervisor_user_id = ?";
//         $stmt = $conn->prepare($sql);
//         $stmt->bind_param("i", $userId);
//     } else {
//         // Admin (or any other role) → show all records
//         $sql .= " ORDER BY r.request_id DESC";
//         $stmt = $conn->prepare($sql);
//     }

//     $stmt->execute();
//     $result = $stmt->get_result();

//     $results = [];
//     while ($row = $result->fetch_assoc()) {
//         $results[] = $row;
//     }

//     $stmt->close();
// }

else {
    // If the supervisor user ID is not available in the session, display an error message or handle it accordingly
    echo "Supervisor user ID not found in the session.";
}


?>

<style>
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: transparent !important;
        border-color: #8f9499 !important;
        color: #8f9499 !important;
    }

    .hidden-label {
        visibility: hidden;
    }

    /* .special_effect {
        width: 100px;
        height: 100px;
        background-color: red;
        color : white;
        animation-name: example;
        animation-duration: 4s;
    }

    @keyframes example {
        from {
            background-color: red;
        }

        to {
            background-color: yellow;
        }
    } */
    .badge-success-custom {
    background-color: #a8cf45;
    color: #fff;
}
#remark_text {
    display: inline-block;
    width: 180px;
    white-space: nowrap;
    overflow: hidden !important;
    text-overflow: ellipsis;
}


</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Requested Material Stock</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Requested Material Stock</li>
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

                                </div>
                                <div class="col-md-1">
                                    <button type="button" data-toggle="modal" data-target="#request_material_modal" data-placement="top" title="Add New Order" class="btn btn-md add-button add-project-btn curve-card"><i class="fa fa-plus" aria-hidden="true"></i>
                                        Add New</button>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table class="table table-hover nowrap" id="example1">

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Request For</th>
                                        <th>Shed</th>
                                        <th>Variety Name</th>
                                        <th>Unit</th>
                                        <th>Qty Requested</th>
                                        <th>Qty Used</th>
                                        <th>Qty Remaining</th>
                                        <th>Qty Returned</th>
                                        <th>Request Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Check if there are any records fetched
                                    if (!empty($results)) {
                                        // Loop through each record and display it in the table
                                        foreach ($results as $key => $row) {
                                    ?>
                                            <tr>
                                                <td><?php echo $row['request_id']; ?></td>
                                                <td>
                                                    <?php
                                                    $request_for = $row['request_for'];
                                                    $badge_class = '';
                                                    switch ($request_for) {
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
                                                    <span class="badge <?php echo $badge_class; ?>"><?php echo $request_for; ?></span>
                                                </td>
                                                <td><?php echo $row['shed']; ?></td>
                                                <td><?php echo $row['item_name']; ?></td>
                                                <td><?php echo $row['variation_value'] . ' ' . $row['variation_type'];; ?></td>
                                                <td><span id="quantity_requested_in_effect" class="special_effect"><strong><?php echo $row['quantity_requested'] ?></strong></span></td>
                                                <td><span id="item_used_in_effect" class="special_effect"><strong><?php echo $row['item_used'] ?></strong></span></td>
                                                <td><span id="item_remaining_in_effect" class="special_effect"><strong><?php echo $row['item_remaining'] ?></strong></span></td>
                                                <td><span id="item_returned_in_effect" class="special_effect"><strong><?php echo $row['item_returned'] ?></strong></span></td>

                                                <td>
                                                    <?php
                                                    $status = $row['request_status'];
                                                    $badge_class = '';
                                                    switch ($status) {
                                                        case 'Demand Pending':
                                                            $badge_class = 'badge-secondary';
                                                            break;
                                                        case 'Demand Approved':
                                                            $badge_class = 'badge-success-custom';
                                                            break;
                                                        case 'Rejected':
                                                            $badge_class = 'badge-danger';
                                                            break;
                                                        case 'Return Pending':
                                                            $badge_class = 'badge-warning';
                                                            break;
                                                        case 'Return Approved':
                                                            $badge_class = 'badge-success-custom';
                                                            break;
                                                        default:
                                                            $badge_class = 'badge-secondary'; // Default to secondary if status is not recognized
                                                            break;
                                                    }
                                                    ?>
                                                    <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span><br>
                                                    <span id='remark_text' title='<?php echo $row['remark']; ?>'><b><?php echo $row['remark']; ?></b></span>
                                                </td>
                                                <td class="text-left">
                                                    <!-- Add your action buttons here -->
                                                    <?php if ($status == 'Demand Pending') { ?>
                                                        <a class="btn btn-primary btn-sm rounded-pill disabled">
                                                            <i class="fa fa-eye fs-18"></i>
                                                        </a>
                                                    <?php } else { ?>
                                                        <a class="btn btn-primary btn-sm rounded-pill viewRequestMaterial" data-toggle="modal" data-target="#MaterialDetailModal" data-request-id-for-detail="<?php echo $row['request_id']; ?>" href="#" data-toggle="tooltip" data-placement="top" title="Show">
                                                            <i class="fa fa-eye fs-18"></i>
                                                        </a>
                                                    <?php } ?>
                                                    <?php if ($status == 'Demand Pending' || $status == 'Return Pending' || $status == 'Return Approved') { ?>
                                                        <a class="btn btn-info btn-sm rounded-pill disabled" data-request-id-for-use="<?php echo $row['request_id']; ?>" data-shed="<?php echo $row['shed']; ?>" data-toggle="modal" data-target="#ManageMaterialModal" title="Manage Material">
                                                            <i class="fa fa-pencil fs-18"></i>
                                                        </a>
                                                    <?php } else { ?>
                                                        <a class="btn btn-info btn-sm rounded-pill" data-request-id-for-use="<?php echo $row['request_id']; ?>" data-shed="<?php echo $row['shed']; ?>" data-toggle="modal" data-target="#ManageMaterialModal" title="Manage Material">
                                                            <i class="fa fa-pencil fs-18"></i>
                                                        </a>
                                                    <?php } ?>
                                                    <!-- <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#" data-id="<?php echo $row['request_id']; ?>" data-toggle="tooltip" data-placement="top" title="Delete">
                                                        <i class="fa fa-trash fs-18"></i>
                                                    </a> -->
                                                </td>


                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        // If no records found, display a message or handle it accordingly
                                        echo "<tr><td colspan='12' class='text-center'>No Record Found</td></tr>";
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
    </section>
</div>

<!-- Modal Raise Reqest For Material Started -->

<?php require('models/supervisor_gcs/request_material/request_material_modal.php') ?>

<!-- Modal Raise Reqest For Material Ended -->

<!-- Manage Material Modal Started  -->

<?php require('models/supervisor_gcs/request_material/manage_material_modal.php') ?>

<!-- Manage Material Modal Ended  -->

<!-- Modal For Material Detail Display Started -->

<?php require('models/supervisor_gcs/request_material/material_detail_modal.php') ?>

<!-- Modal For Material Detail Display Ended -->

<?php require('includes/footer.php'); ?>

<script src="ajax/supervisor_gcs/material_return_and_used.js"></script>

<!-- /.content-wrapper -->
<script>
    $(document).ready(function() {
        // Append the buttons inside the example1_wrapper div
        //     $('#example1_wrapper').find('.col-md-6:first-child').append(`
        //         <div class="" role="group" aria-label="Basic example">
        //             <button ty  pe="button" id="filterDemand" value="Demand" class="btn btn-sm btn-info">Demand</button>
        //             <button type="button" id="filterReturn" value="Return" class="btn btn-sm btn-danger">Return</button>
        //             <button type="button" id="filterAll" value="All" class="btn btn-sm btn-secondary">All</button>
        //         </div>
        //    `);
    });
</script>
<!-- Script For Displaying Dependent Dropdowns in the Raise Material Request Form Started  -->
<script>
    $(document).ready(function() {
        // Initialize Select2 for Category dropdown
        $('#lot_number').select2({

            placeholder: "Select Lot Numbers",
            allowClear: true, // optional
            tags: true // optional, allows adding new tags

        });

        $('#parent_category_id').select2({
            placeholder: "Select Product Category",
        });

        $('#select_request_type').select2({
            placeholder: "Select Request Type",
        });

        $('#shed').select2({
            placeholder: "Select Shed",
        });

        // Initialize Select2 for Material dropdown
        $('#category_name_select').select2({
            placeholder: "Select Product Name",
        });



    
        // Initialize Select2 within the modal
             $('#product_variation').select2({
                  placeholder: "Select Product Variation",
                 dropdownParent: $('#request_material_modal')
             });

        $('#parent_category_id').change(function() {

            var parentCategoryId = $(this).val(); // Get the selected parent category ID
            $('#product_variation').empty();
            $('#quantity_in_stock').val('');
            console.log('parentCategoryId', parentCategoryId);
            // Send an AJAX request to fetch the child categories based on the selected parent category
            $.ajax({
                url: 'actions/supervisor_gcs/request_material/fetch_child_category_action.php', // Replace 'fetch_child_categories.php' with the actual URL to your PHP script
                type: 'POST',
                data: {
                    parentCategoryId: parentCategoryId
                },
                dataType: 'json',
                success: function(response) {
                    console.log('response', response);
                    // Clear existing options in the child category select
                    $('#category_name_select').prop('disabled', false);
                    $('#category_name_select').empty();
                    $('#category_name_select').append('<option disabled selected>Select Material</option>');

                    // Append fetched child categories to the select element
                    $.each(response, function(index, category) {
                        $('#category_name_select').append('<option value="' + category.category_id + '">' + category.category_name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });

        $('#category_name_select').change(function() {
            var categoryId = $(this).val(); // Get the selected category ID
            console.log('categoryId', categoryId);


            // Send an AJAX request to fetch the records associated with the selected category
            $.ajax({
                url: 'actions/supervisor_gcs/request_material/fetch_item_name_action.php', // Replace 'fetch_associated_records.php' with the actual URL to your PHP script
                type: 'POST',
                data: {
                    categoryId: categoryId
                },
                dataType: 'json',
                success: function(response) {
                    console.log('Associated records:', response);
                    // Update the UI with the fetched records
                    console.log('response.quantity_in_stock', response.quantity_in_stock);
                    $('#quantity_in_stock').val(response.quantity_in_stock);
                    var variationSelect = $('#product_variation');
                    variationSelect.empty(); // Clear existing options
                    variationSelect.append('<option disabled selected>Select Variation</option>'); // Add default option
                    // Append fetched variations to the select element
                    $.each(response, function(index, item) {
                        variationSelect.append('<option value="' + item.item_id + '" >' + item.item_name + ' - ' + item.variation_value + ' ' + item.variation_type + '</option>');

                    });
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
        $(document).ready(function() {  
            // When the product variation selection changes
            $('#product_variation').change(function() {
                var itemId = $(this).val(); // Get the selected product variation ID
                // Send an AJAX request to fetch the quantity_in_stock based on the selected product variation
                $.ajax({
                    url: 'actions/supervisor_gcs/request_material/fetch_quantity_in_stock.php', // Replace with the actual URL to your PHP script
                    type: 'POST',
                    data: {
                        itemId: itemId
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log('Qty', response.quantity_in_stock);
                        $('#quantity_in_stock').val(response.quantity_in_stock);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });


    });
</script>
<!-- Script For Displaying Dependent Dropdowns in the Raise Material Request Form Ended  -->


<!-- Script Data Fetch For Material Management Display data on Manage Material Modal  Started-->
<script>
    $(document).ready(function() {


        $('body').on('show.bs.modal', '#ManageMaterialModal', function(event) {

            var button = $(event.relatedTarget);
            // Button that triggered the modal
            var reqId = button.data('request-id-for-use'); // Extract request ID from data-request-id attribute
            // Send AJAX request to fetch data based on request ID
            $.ajax({
                url: 'actions/supervisor_gcs/request_material/manage_material_action.php',
                type: 'POST',
                data: {
                    id: reqId
                },
                dataType: 'json',
                success: function(response) {
                    // Check if response is not empty
                    if (response.length > 0) {
                        console.log(response[0]);
                        // Append fetched data to the desired elements
                        $('.request_id').val(response[0].request_id);
                        $('.product_name').val(response[0].item_name);
                        $('.product_packet_size').val(response[0].variation_value);
                        $('.product_variation').val(response[0].variation_type);
                        $('.quantity_requested').val(response[0].quantity_requested);
                        $('.shed_for_display').val(response[0].shed);
                        $('.shed_for_fetching_lot_no').val(response[0].shed);

                        $('.item_remaining').val(response[0].item_remaining);
                    } else {
                        // Handle empty response or error
                        console.log('No data found for the request ID: ' + reqId);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>
<!-- Script Data Fetch For Material Management Display data on Manage Material Modal  Ended-->

<!-- Script Raise Request For Material Save Into request Table Started  -->
<script>
    $(document).ready(function() {
        // When the "Raise Request" button is clicked
        $('.raise-request-btn').click(function() {
            // Disable the button to prevent multiple submissions
            if ($('#shed').val() === null || $('#parent_category_id').val() === null || $('#category_name_select').val() === null || $('#product_variation').val() === null || $('#quantity_requested').val() === null) {
                // Display a message indicating the required field
                Swal.fire({
                    title: 'Warning!',
                    text: 'All Fields Are Required.',
                    icon: 'warning',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                return; // Stop further execution
            }

            // Validate quantity_requested input field
            var quantityRequested = parseInt($('#quantity_requested').val());
            var quantityInStock = parseInt($('#quantity_in_stock').val());
            console.log('quantityInStock', quantityInStock);


            if (isNaN(quantityRequested) || quantityRequested <= 0) {
                // Display an error message for invalid quantity
                Swal.fire({
                    title: 'Warning..!',
                    text: 'Quantity requested must be a valid positive number.',
                    icon: 'warning',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                return; // Stop further execution
            }

            if (quantityRequested > quantityInStock) {
                // Display an error message if quantity requested is greater than quantity in stock
                Swal.fire({
                    title: 'Warning..!',
                    text: 'Quantity requested exceeds the available stock.',
                    icon: 'warning',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                return; // Stop further execution
            }


            $(this).prop('disabled', true);

            // Create a FormData object from the form
            var formData = new FormData($('#RaiseRequestForMaterial')[0]);

            // Send an AJAX request to store the data in the request table
            $.ajax({
                url: 'actions/supervisor_gcs/request_material/raise_request.php',
                type: 'POST',
                data: formData,
                processData: false, // Prevent jQuery from automatically processing the data
                contentType: false, // Prevent jQuery from setting the content type
                dataType: 'json',
                success: function(response) {
                    // Handle the response from the server
                    $('.raise-request-btn').prop('disabled', false);
                    console.log('response', response);

                    if (response.success) {
                        // Display a success message using Swal
                        // Reset the form
                        $('#RaiseRequestForMaterial')[0].reset();
                        // Optionally, you can close the modal or redirect the user
                        // For example, close modal:
                        $('#request_material_modal').modal('hide');
                        Swal.fire({
                            title: 'Success!',
                            text: 'Request For Material is Raised Successfully',
                            icon: 'success',
                            showConfirmButton: false, // Remove the confirm button
                            timer: 1500
                        })
                        // Reload the current page after a delay
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        // Display an error message or handle any errors
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to raise request. Please try again.',
                            icon: 'error',
                            showConfirmButton: false,
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    // Display an error message or handle any errors
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to raise request. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
    });
</script>
<!-- Script Raise Request For Material Save Into request Table Ended  -->
<!-- Script Fetch Lot Number Based on Shed Name Started  -->

<script>
    $(document).ready(function() {
        // On change event for shed select
        $('#shed').change(function() {
            var shed = $(this).val();
            console.log('shed', shed);
            // AJAX call to fetch lot numbers based on selected shed
            $.ajax({
                url: 'actions/supervisor_gcs/request_material/fetch_lot_numbers.php',
                type: 'POST',
                data: {
                    shed: shed
                },
                dataType: 'json',
                success: function(response) {
                    $('#lot_number').empty(); // Clear existing options
                    console.log('response', response);

                    // Append fetched lot numbers to lot number select
                    $.each(response, function(index, lot_number) {
                        console.log('lot_number', lot_number);
                        $('#lot_number').append('<option value="' + lot_number.lot_no + '">' + lot_number.lot_no + ' (' + lot_number.item_name +')' +  '</option>');
                        
                    });

                    // Trigger select2 to update UI
                    $('#lot_number').select2();
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
        $('#lot_number').change(function() {
            $('#parent_category_id').prop('disabled', false)
        });
    });
</script>

<!-- Script Fetch Lot Number Based on Shed Name Ended  -->
<!-- Script Fetch Requested Material Detail On Modal Started  -->
<script>
    $(document).ready(function() {
        $('body').on('click', '.viewRequestMaterial', function(e) {
            e.preventDefault();
            var requestId = $(this).data('request-id-for-detail');
            console.log('requestId', requestId);
            // Make AJAX request to fetch data
            $.ajax({
                url: 'actions/supervisor_gcs/request_material/manage_material_action.php',
                type: 'POST',
                data: {
                    id: requestId
                },
                dataType: 'json',
                success: function(response) {
                    console.log('response', response);
                    // Populate modal with fetched data
                    $('.created_at').text(response[0].created_at);
                    $('.shed').text(response[0].shed);
                    if (response[0].request_for == 'Demand') {
                        $('.request_for').text(response[0].request_for).addClass('badge badge-info');
                    } else {
                        $('.request_for').text(response[0].request_for).addClass('badge badge-danger');;
                    }
                    $('.item_name').text(response[0].item_name);
                    $('.variation').text(response[0].variation_value + ' ' + response[0].variation_type);
                    $('.quantity_requested').text(response[0].quantity_requested);
                    $('.item_used').text(response[0].item_used);
                    $('.item_remaining').text(response[0].item_remaining);
                    $('.item_returned').text(response[0].item_returned);

                    // Extract lot numbers from response
                    var lotNumbers = response[0].lot_numbers;
                    console.log('lotNumbers', lotNumbers);
                    var lotNumbersString = '';

                    // Format lot numbers as a string
                    if (lotNumbers && lotNumbers.length > 0) {
                        lotNumbersString = lotNumbers.map(function(lotNumber) {
                            console.log('lotNumbers 000', lotNumber.lot_no);
                            return lotNumber.lot_no;
                        }).join(', '); // Join lot numbers with a comma
                    } else {
                        lotNumbersString = 'Not Updated';
                    }


                    // Display lot numbers in the item_used_for class
                    $('#item_used_for').text(lotNumbersString);

                    var requestStatus = response[0].request_status;

                    // Select the badge element
                    var badge = $('#request_status');

                    // Remove existing classes
                    badge.removeClass();

                    // Set the class and text of the badge based on the request status
                    switch (requestStatus) {
                        case 'Demand Pending':
                            badge.addClass('badge badge-secondary');
                            badge.text('Demand Pending');
                            break;
                        case 'Demand Approved':
                            badge.addClass('badge badge-success-custom');
                            badge.text('Demand Approved');
                            break;
                        case 'Return Pending':
                            badge.addClass('badge badge-warning');
                            badge.text('Return Pending');
                            break;
                        case 'Return Approved':
                            badge.addClass('badge badge-success-custom');
                            badge.text('Return Approved');
                            break;
                         case 'Rejected':
                            badge.addClass('badge badge-danger');
                            badge.text('Rejected');
                            break;
                        default:
                            // Handle other cases if needed
                            break;
                    }

                    // Open the modal
                    $('#MaterialDetailModal').modal('show');
                },

                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>

<!-- Script Fetch Requested Material Detail On Modal Ended  -->
<script>
    $(document).ready(function() {
        var table = $('#example1').DataTable();

        // Apply the custom filter when "Filter Pending" button is clicked
        $('#filterDemand').on('click', function() {
            var Demand = $(this).val();
            table.column(1).search(Demand).draw();
        });

        $('#filterReturn').on('click', function() {
            var Return = $(this).val();
            table.column(1).search(Return).draw();
        });

        // Apply the custom filter when "Filter All" button is clicked
        $('#filterAll').on('click', function() {
            table.search('').columns().search('').draw();
        });
    });
</script>
