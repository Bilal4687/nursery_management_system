<?php
$current_page = "Supervisor GCS Growing & Caring";
require('includes/header.php');

require('includes/navbar.php');
require('includes/sidebar.php');
$lot_sg_id = isset($_GET['id']) ? $_GET['id'] : null;
$supervisor_gcs_id = $_SESSION['user_id'];
$user_unit = $_SESSION['unit']; // Assuming you have the unit stored in the session
$user_type = $_SESSION['user_type']; // Assuming you have the user type stored in the session
// Base query
$query = "
    SELECT 
        gcsm.id, gcsm.unit, gcsm.qty, gcsm.temp_qty, gcsm.lot_gcs_mapping_status, 
        gcs.lot_gcs_id, gcs.lot_no, gcs.item_id, gcs.sowing_date, gcs.tray_size, gcs.qty_moved_on_bed, gcs.date_of_movement_crop, gcs.lot_stored_in_shed,
        im.item_name, im.category_id, ic.category_name
    FROM 
        lot_gcs__mapping gcsm 
    LEFT JOIN 
        lot_gcs gcs ON gcsm.lot_gcs_id = gcs.lot_gcs_id
    LEFT JOIN 
        items_master im ON gcs.item_id = im.item_id
    LEFT JOIN 
        items_categories ic ON im.category_id = ic.category_id
    WHERE 
        gcsm.lot_gcs_mapping_status = 'Growing In Progress'
";

// Add unit filter only for non-admin users
if ($user_type !== 'Admin' && $user_type !== 'SuperAdmin') {
    $query .= " AND gcsm.unit = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $user_unit);
} else {
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>
<!-- // Fetch data from the database based on the new query
$query = "SELECT 
        gcsm.id, gcsm.unit, gcsm.qty, gcsm.temp_qty, gcsm.lot_gcs_mapping_status, 
        gcs.lot_gcs_id, gcs.lot_no, gcs.item_id, gcs.sowing_date, gcs.tray_size, gcs.qty_moved_on_bed, gcs.date_of_movement_crop, gcs.lot_stored_in_shed,
        im.item_name, im.category_id, ic.category_name
    FROM 
        lot_gcs__mapping gcsm 
    LEFT JOIN 
        lot_gcs gcs ON gcsm.lot_gcs_id = gcs.lot_gcs_id
    LEFT JOIN 
        items_master im ON gcs.item_id = im.item_id
    LEFT JOIN 
        items_categories ic ON im.category_id = ic.category_id
    WHERE 
        gcsm.lot_gcs_mapping_status = 'Growing In Progress' 
        AND gcsm.unit = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $user_unit);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?> -->
<style>
    .modal {
        overflow-y: auto;
        /* Ensure scrollbar appears when needed */
    }

    .badge-success-custom {
        background-color: #a8cf45;
        color: #fff;
    }
    .custom-tooltip {
        position: relative;
        cursor: pointer;
        /* Optional: Change cursor to indicate interactivity */
    }

    .custom-tooltip::after {
        content: attr(data-tooltip);
        position: absolute;
        top: 55%;
        left: 60%;
        transform: translateX(-50%);
        padding: 2px;
        background-color: rgb(168 207 69);
        color: #fff;
        border-radius: 5px;
        white-space: nowrap;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .custom-tooltip:hover::after {
        opacity: 1;
    }
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0" title="These Are Not Sorted Records">Growing & Caring </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Growing & Caring</li>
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
                        <!-- /.card-header -->
                        <div class="card-header">
                            <h5>Growing & Caring Detail</h5>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-hover nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Sowing Date</th>
                                        <th>Lot No</th>
                                        <!-- <th>Seed</th> -->
                                        <th>Variety Name</th>
                                        <th>Tray Size</th>
                                        <th style="display: none;">Status</th>
                                        <th>Date Of Movement Crop</th>
                                        <th>Location</th>
                                        <th>Qty.moved on Bed</th>
                                        <th>Lot Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Check if there are any records fetched
                                    if ($result->num_rows > 0) {
                                        // Loop through each record and display it in the table
                                        while ($row = $result->fetch_assoc()) {
                                            $formatted_sowing_date = date('d-M-Y', strtotime($row['sowing_date']));
                                            $row['sowing_date'] = $formatted_sowing_date;

                                            $getBedNames = "SELECT * FROM `lot_gcs__beds` WHERE `lot_gcs_id` = {$row['lot_gcs_id']}";
                                            $result_getBedNames = mysqli_query($conn, $getBedNames);
                                            $bedname = ''; // Initialize bedname variable

                                            if ($result_getBedNames) {
                                                while ($row_getBedNames = $result_getBedNames->fetch_assoc()) {
                                                    $bedname .= $row_getBedNames['bed_no'] . ' - ' . $row_getBedNames['qty'] . ", "; // Concatenate bed numbers with newlines
                                                }
                                                // Remove the last comma and space from the bedname string
                                                $bedname = rtrim($bedname, ', ');
                                            }

                                    ?>
                                            <tr>
                                                <td><?= $row['lot_gcs_id'] ?></td>
                                                <td><?= $row['sowing_date'] ?></td>
                                                <td><span class="badge badge-secondary"><?= $row['lot_no'] ?></span></td>
                                                <!-- <td><?= $row['category_name'] ?></td> -->
                                                <td><?= $row['item_name'] ?></td>
                                                <td><?= $row['tray_size'] ?></td>
                                                <td style="display: none;"><?= $row['lot_gcs_mapping_status'] ?></td>
                                                <td><?= MyDateFormat($row['date_of_movement_crop']) ?></td>
                                                <td class="custom-tooltip" data-tooltip="<?= $bedname  ?>"><?= $row['lot_stored_in_shed'] ?></td>
                                                <td><?= $row['qty'] ?></td>
                                                <td>
                                                    <?php
                                                    $status = $row['lot_gcs_mapping_status'];
                                                    $badge_class = '';
                                                    switch ($status) {
                                                        case 'Growing In Progress':
                                                            $badge_class = 'badge-success-custom';
                                                            break;
                                                        case 'Growing Done':
                                                            $badge_class = 'badge-primary';
                                                            break;
                                                        default:
                                                            $badge_class = 'badge-warning'; // Default to secondary if status is not recognized
                                                            break;
                                                    }
                                                    ?>
                                                    <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span><br>

                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a class="btn btn-primary btn-sm rounded-pill growing_details" data-toggle="modal" data-target="#growing_details_model" data-lot-id-for-view="<?= $row['lot_gcs_id'] ?>">
                                                            <i class="fa fa-eye fs-18"></i>
                                                        </a>
                                                        <select class="form-control form-control-sm lot-status-select ml-2" data-initial-status="<?= $row['lot_gcs_mapping_status'] ?>" data-lot_gcs_id="<?= $row['lot_gcs_id'] ?>">
                                                            <option value="Growing In Progress" <?= ($row['lot_gcs_mapping_status'] === 'Growing In Progress') ? 'selected' : '' ?>>Growing In Progress</option>
                                                            <option value="Growing Done" <?= ($row['lot_gcs_mapping_status'] === 'Growing Done') ? 'selected' : '' ?>>Growing Done</option>
                                                            <!-- <option value="Done" <?= ($row['lot_gcs_mapping_status'] === 'Done') ? 'selected' : '' ?>>Done</option> -->
                                                        </select>
                                                    </div>
                                                    
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        // If no records found, display a message
                                        echo "<tr><td colspan='12' class='text-center'>No Records Found</td></tr>";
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

<!-- Growing Caring Edit Modal Started  -->

<?php require('models/supervisor_gcs/growing/edit_move_for_modal.php') ?>

<!-- Growing Caring Edit Modal Ended  -->

<!--Modal For Growing Detail Started -->

<?php require('models/supervisor_gcs/growing/growing_details_model.php') ?>

<!--Modal For Growing Detail Ended -->

<!-- EDIT WORKER MODAL Started -->

<?php require('models/supervisor_gcs/growing/edit_worker_modal.php') ?>

<!-- EDIT WORKER MODAL Ended -->

<div>
    <?php require('includes/footer.php'); ?>
</div>

<!-- /.content-wrapper -->

<script>
    // $(document).ready(function() {
    //     // Append the buttons inside the example1_wrapper div
    //     $('#example1_wrapper').find('.col-md-6:first-child').append(`
    //     <div class="" role="group" aria-label="Basic example">
    //                                 <button type="button" id="filterGrowing" value="Growing In Progress" class="btn btn-sm btn-info">Growing In Progress</button>
                                   
    //                                 <button type="button" id="filterAll" value="All" class="btn btn-sm btn-secondary">All</button>
    //                             </div>
    //     `);
    //     // <button type="button" id="filterCaring" value="Growing Done" class="btn btn-sm btn-primary">Growing Done</button>

    // });
</script>

<!-- Edit Script for Growing & Caring Started And Edit Delete WOrker Detail-->
<script>
    $(document).ready(function() {
        $('#transfered_to_shed').select2({
            placeholder: "Select Shed",
        });
        $('#lot_status').select2({
            placeholder: "Select status",
        });
        $('#bed_no').select2({
            placeholder: "Select Shed",
        });
    });
    $(document).ready(function() {
        // Function to reload the worker table
        function reloadWorkerTable(lotId) {
            $.ajax({
                url: 'actions/supervisor_gcs/growing/worker/fetch_worker_list.php',
                type: 'GET',
                data: {
                    lot_gcs_id: lotId
                },
                dataType: 'json',
                success: function(response) {
                    var workersHtml = '';
                    $.each(response, function(index, worker) {
                        workersHtml += '<tr>';
                        workersHtml += '<td>' + (index + 1) + '</td>';
                        workersHtml += '<td>' + worker.worker_name + '</td>';
                        workersHtml += '<td><i class="fas fa-edit edit-worker mr-3 btn btn-sm rounded-pill btn-info" data-worker-id="' + worker.worker_id + '"></i>';
                        workersHtml += '<i class="fas fa-trash-alt delete-worker btn btn-sm rounded-pill btn-danger" data-worker-id-for-delete="' + worker.worker_id + '"></i></td>';
                        workersHtml += '</tr>';
                    });
                    $('.worker-table-body').html(workersHtml);
                    $('.edit-worker').click(editWorkerHandler);
                    $('.delete-worker').click(deleteWorkerHandler);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching worker list:', xhr.responseText);
                }
            });
        }

        // Edit worker event handler
        function editWorkerHandler() {
            var workerId = $(this).data('worker-id');
            var workerName = $(this).closest('tr').find('td:eq(1)').text();
            $('#editWorkerId').val(workerId);
            $('#editWorkerName').val(workerName);
            $('#editWorkerModal').modal('show');
        }

        // Delete worker event handler
        function deleteWorkerHandler() {
            var workerId = $(this).data('worker-id-for-delete');
            var lotGcsId = $('#lot_gcs_id').val();

            // Ask for confirmation using Swal alert
            Swal.fire({
                title: 'Are you sure?',
                text: 'You are about to delete this worker.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // User confirmed, proceed with deletion
                    $.ajax({
                        url: 'actions/supervisor_gcs/growing/worker/delete_worker.php',
                        type: 'POST',
                        data: {
                            worker_id: workerId,
                            lot_gcs_id: lotGcsId
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Worker deleted successfully.',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            reloadWorkerTable(lotGcsId);
                        },
                        error: function(xhr, status, error) {
                            console.error('Error deleting worker:', xhr.responseText);
                        }
                    });
                }
            });
        }

        // Show edit modal for lot movement
        $('#edit_move_for_modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var lotId = button.data('lot-id');
            $.ajax({
                url: 'actions/supervisor_gcs/growing/fetch_growing_details_on_modal.php',
                type: 'POST',
                data: {
                    id: lotId
                },
                dataType: 'json',
                success: function(response) {

                    $('#lot_no_for_display').val(response.lot_no);
                    $('#lot_gcs_id').val(response.lot_gcs_id);
                    $('#date_of_movement_crop').val(response.date_of_movement_crop);
                    $('#tray_size').val(response.tray_size);
                    $('#tray_qty').val(response.tray_qty);
                    $('#qty_moved_on_bed').val(response.qty_moved_on_bed);
                    $('.lotbadge').html('#' + response.lot_no);

                    var selectedStatus = $('#lot_status');

                    selectedStatus.empty();

                    var staticStatus = ['Growing', 'Caring', 'Done'];

                    var dynamicStatus = response.lot_status;

                    // Load shed options

                    if (dynamicStatus && !selectedStatus.find('option[value="' + dynamicStatus + '"]').length) {

                        selectedStatus.append('<option value="' + dynamicStatus + '">' + dynamicStatus + '</option>');

                        $.each(staticStatus, function(index, staticStatus) {

                            if (!selectedStatus.find('option[value="' + staticStatus + '"]').length && staticStatus !== dynamicStatus) {

                                selectedStatus.append('<option value="' + staticStatus + '">' + staticStatus + '</option>');

                            }
                        });
                    }

                    var shedDropdown = $('#transfered_to_shed');

                    shedDropdown.empty(); // Clear existing options

                    var staticSheds = ['SHED-A', 'SHED-B', 'SHED-C', 'SHED-D', 'SHED-E', 'SHED-F'];

                    var dynamicShed = response.transfered_to_shed;

                    if (dynamicShed && !shedDropdown.find('option[value="' + dynamicShed + '"]').length) {

                        shedDropdown.append('<option value="' + dynamicShed + '">' + dynamicShed + '</option>');

                        $.each(staticSheds, function(index, staticShed) {

                            if (!shedDropdown.find('option[value="' + staticShed + '"]').length && staticShed !== dynamicShed) {

                                shedDropdown.append('<option value="' + staticShed + '">' + staticShed + '</option>');
                            }
                        });
                    }


                    // Function to populate bed dropdown based on selected shed
                    function populateBeds(selectedShed) {
                        var bedDropdown = $('#bed_no');
                        bedDropdown.empty(); // Clear existing options

                        if (selectedShed === "") {
                            bedDropdown.prop('disabled', true);
                            return;
                        }

                        bedDropdown.prop('disabled', false);

                        // Define bedMapping
                        var bedMapping = {
                            "SHED-A": ["A=1", "A=2", "A=3"],
                            "SHED-B": ["B=1", "B=2", "B=3"],
                            "SHED-C": ["C=1", "C=2", "C=3"],
                            "SHED-D": ["D=1", "D=2", "D=3"],
                            "SHED-E": ["E=1", "E=2", "E=3"],
                            "SHED-F": ["F=1", "F=2", "F=3"]
                        };

                        // Get the bed numbers for the selected shed
                        var bedNumbers = bedMapping[selectedShed];

                        // Populate bed dropdown with bed numbers
                        $.each(bedNumbers, function(index, bed) {
                            bedDropdown.append($('<option>', {
                                value: bed,
                                text: bed
                            }));
                        });
                    }

                    // Event listener for shed dropdown change
                    shedDropdown.change(function() {
                        var selectedShed = $(this).val();
                        populateBeds(selectedShed);
                    });

                    // Initialize bed dropdown when the page loads
                    populateBeds(dynamicShed);

                    // var bedDropdown = $('#bed_no');

                    // bedDropdown.empty();

                    // bedDropdown.append('<option value="' + response.bed_no + '">' + response.bed_no + '</option>');


                    $('.worker-table-body').html('');
                    $.each(response.workers, function(index, worker) {
                        $('.worker-table-body').append('<tr><td>' + (index + 1) + '</td><td>' + worker.worker_name + '</td><td><i class="fas fa-edit edit-worker mr-3 btn btn-sm rounded-pill btn-info" data-worker-id="' + worker.worker_id + '"></i><i class="fas fa-trash-alt delete-worker btn btn-sm rounded-pill btn-danger" data-worker-id-for-delete="' + worker.worker_id + '"></i></td></tr>');
                    });
                    $('.edit-worker').click(editWorkerHandler);
                    $('.delete-worker').click(deleteWorkerHandler);
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });

        // Edit worker button click event handler


        $('.editWorkerBtn').click(function(e) {
            e.preventDefault();
            var formData = $('#editWorkerForm').serialize();
            $.ajax({
                url: 'actions/supervisor_gcs/growing/worker/update_worker.php',
                type: 'POST',
                data: formData,
                success: function(response) {

                    $('#editWorkerForm')[0].reset();
                    $('#editWorkerModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Worker details updated successfully.',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    reloadWorkerTable($('#lot_gcs_id').val());
                },
                error: function(xhr, status, error) {
                    console.error('Error updating worker details:', xhr.responseText);
                }
            });
        });



        $('body').on('show.bs.modal', '#growing_details_model', function(event) {

            // var shed = $_SESSION['unit'];
            var shed = '<?php echo $_SESSION['unit'] ?>';

            var button = $(event.relatedTarget);
            var lotId = button.data('lot-id-for-view'); // Extract lot_id from data-lot-id attribute

            // Send AJAX request to fetch data based on lot_id
            $.ajax({
                url: 'actions/supervisor_gcs/growing/fetch_growing_details_on_modal.php', // Update with your endpoint
                type: 'POST',
                data: {
                    id: lotId
                },
                dataType: 'json',
                success: function(response) {
                    console.log('response', response);
                    // Append fetched data to the desired elements
                    $('#lot_gcs_id').val(response.lot_gcs_id);
                    $('.sowing_date').html(response.sowing_date);
                    $('.delivery_date').html(response.delivery_date);
                    $('.lot_no').html(response.lot_no);
                    $('.category_name').html(response.category_name);
                    $('.item_name').html(response.item_name);
                    $('.tray_size').html(response.tray_size);
                    $('.tray_qty').html(response.tray_qty);
                    $('.date_of_movement').html(response.date_of_movement_crop);
                    $('#lot_status > .badge').text(response.lot_status).css({
    'background-color': '#a8cf45',
    'color': 'white'
});

                    // Clear existing bed details
                    $('#bedtableBody').empty();
                    // Loop through each bed in the response and append the details to the HTML
                    // if(response.beds.unit == shed){



                    // Calculate total quantity
                    var totalQuantity = 0;

                    // Loop through each bed in the response and append the details to the HTML
                    $.each(response.beds, function(index, bed) {
                        // if (bed.unit === shed) {
                        totalQuantity += parseInt(bed.qty);
                        // Create a new row element for each bed
                        var bedRow = $('<tr></tr>');
                        bedRow.append('<td>' + (index + 1) + '</td>');
                        bedRow.append('<td>' + bed.unit + '</td>');
                        bedRow.append('<td>' + bed.bed_no + '</td>');
                        bedRow.append('<td>' + bed.qty + '</td>');
                        // bedRow.append('<td><button class="btn btn-primary bed_no">Action</button></td>');
                        // Append the newly created bed row to the table body
                        $('#bedtableBody').append(bedRow);
                        // }
                    });

                    // Update total quantity
                    $('#totalQuantity').text(totalQuantity);

                    // Show the bed table if there are any beds
                    if (totalQuantity > 0) {
                        $('#bed_table').css('visibility', 'visible');
                    }
                    // }
                    var workersHtml = '';

                    $.each(response.workers, function(index, worker) {

                        workersHtml += '<tr><td>' + (index + 1) + '</td><td>' + worker.worker_name + '</td><td>' + worker.working_hours + '</td></tr>';
                    });
                    $('.worker-table-body').html(workersHtml);
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>


<!-- Edit Script for Growing & Caring And Edit Delete WOrker Detail Ended  -->

<!-- Change Status OF Current Lot Started -->



<!-- Change Status OF Current Lot Ended -->

<!-- Script For Add Worker started  -->

<script>
    $(document).ready(function() {
        $('.add_worker').click(function() {
            var workerName = $('#worker_name').val();
            var lotGcsId = $('#lot_gcs_id').val();
            var lot_no = $('#lot_no_for_display').val();

            // Make AJAX request to add worker
            $.ajax({
                url: 'actions/supervisor_gcs/growing/worker/add_worker.php',
                type: 'POST',
                data: {
                    worker_name: workerName,
                    lot_gcs_id: lotGcsId,
                    lot_no: lot_no
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === "success") {
                        // Show success Swal alert
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Worker added successfully.',
                            showConfirmButton: false,
                            timer: 1500 // Close alert after 1.5 seconds
                        });

                        // Clear input field
                        $('#worker_name').val('');

                        // Reload the worker table
                        reloadWorkerTable(lotGcsId);
                    } else {
                        // Show error Swal alert
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Failed to add worker. Please try again.',
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    console.error('Error adding worker:', xhr.responseText);
                    // Show error Swal alert
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Failed to add worker. Please try again.',
                    });
                }
            });
        });

        // Function to reload the worker table

        function reloadWorkerTable(lotGcsId) {
            console.log('lotGcsId', lotGcsId);
            $.ajax({

                url: 'actions/supervisor_gcs/growing/worker/fetch_worker_list.php',
                type: 'GET',
                data: {
                    lot_gcs_id: lotGcsId
                },
                dataType: 'json',
                success: function(response) {
                    var workersHtml = '';
                    $.each(response, function(index, worker) {
                        workersHtml += '<tr>';
                        workersHtml += '<td>' + (index + 1) + '</td>';
                        workersHtml += '<td>' + worker.worker_name + '</td>';
                        workersHtml += '<td><i class="fas fa-edit edit-worker mr-3 btn btn-sm rounded-pill btn-info" data-worker-id="' + worker.worker_id + '"></i>';
                        workersHtml += '<i class="fas fa-trash-alt delete-worker btn btn-sm rounded-pill btn-danger" data-worker-id-for-delete="' + worker.worker_id + '"></i></td>';
                        workersHtml += '</tr>';
                    });
                    $('.worker-table-body').html(workersHtml);

                    // Attach click event handler for edit icon
                    $('.edit-worker').click(function() {
                        var workerId = $(this).data('worker-id');
                        var workerName = $(this).closest('tr').find('td:eq(1)').text();
                        $('#editWorkerId').val(workerId);
                        $('#editWorkerName').val(workerName);
                        $('#editWorkerModal').modal('show');
                    });
                    $('.delete-worker').click(deleteWorkerHandler);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching worker list:', xhr.responseText);
                }
            });
        }

    });
</script>

<!-- Script For Add Worker Ended  -->


<!-- store updated record started  -->
<script>
    $(document).ready(function() {
        // Event handler for the "Edit" button click
        $('#editMoveForGrowingBtn').click(function() {

            // Get the form data
            var formData = $('#edit_move_for_growing_form').serialize();

            // Make AJAX request to update the record
            $.ajax({
                url: 'actions/supervisor_gcs/growing/update_growing_and_caring.php', // Update the URL with your PHP script for updating the record
                type: 'POST',
                data: formData,
                dataType: 'json',
                beforeSend: function() {
                    // Show loader and disable the button
                    $('#editMoveForGrowingText').addClass('d-none');
                    $('#editMoveForGrowingLoader').removeClass('d-none');
                    $('#editMoveForGrowingBtn').prop('disabled', true);
                },
                success: function(response) {
                    console.log('response', response);
                    // Hide loader and enable the button
                    $('#editMoveForGrowingLoader').addClass('d-none');
                    $('#editMoveForGrowingText').removeClass('d-none');
                    $('#editMoveForGrowingBtn').prop('disabled', false);

                    // Parse the response as JSON

                    // Handle the response
                    if (response.status === 'success') {
                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Record updated successfully.',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        location.reload()
                        // Optionally, you can reload the page or perform any other action after successful update
                        // window.location.reload(); // Reload the page
                    } else {
                        // Show error message
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Failed to update record. Please try again.'
                        });
                    }
                },

                error: function(xhr, status, error) {
                    // Hide loader and enable the button
                    $('#editMoveForGrowingLoader').addClass('d-none');
                    $('#editMoveForGrowingText').removeClass('d-none');
                    $('#editMoveForGrowingBtn').prop('disabled', false);

                    // Show error message
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Failed to update record. Please try again.'
                    });
                }
            });
        });
    });
</script>
<!-- store updated record Ended  -->


<!-- Script To Update Lot Status To Caring ANd Done Started -->

<script>
    $(document).ready(function() {
        // Handle change event for status dropdown

        $('body').on('change', '.lot-status-select', function(e) {

            var lot_gcs_id = $(this).data('lot_gcs_id');
            var new_status = $(this).val();

            // Store the initial value of this dropdown when the change event is triggered
            var initialStatusValue = $(this).data('initial-status');

            // Display confirmation dialog using SweetAlert2
            Swal.fire({
                title: 'Are you sure?',
                text: "To move selected batch/lot For Sorting...!",
                // text: "क्रमवारीठी निवडलेल्या ॅच/लॉट लिण्ासाठ...!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, confirm it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // User confirmed, update the lot status
                    updateLotStatus(lot_gcs_id, new_status);
                } else {
                    // User canceled, reset this dropdown to its original value
                    $('[data-lot_gcs_id="' + lot_gcs_id + '"]').val(initialStatusValue);
                }
            });
        });

        // Function to update lot status via AJAX
        function updateLotStatus(lot_gcs_id, new_status) {
            $.ajax({
                url: 'actions/supervisor_gcs/growing/update_lot_status.php', // Replace with the actual endpoint
                type: 'POST',
                data: {
                    lot_gcs_id: lot_gcs_id,
                    new_status: new_status
                },
                success: function(response) {
                    // Handle success response
                    console.log('Status updated successfully:', response);
                    toastr.info("Record updated!");
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    console.error('Error updating status:', error);
                    toastr.error("Failed to update record!");
                }
            });
        }
    });
</script>

<!-- Script To Update Lot Status To Caring ANd Done Ended -->

<script>
    $(document).ready(function() {
        var table = $('#example1').DataTable();

        // Apply the custom filter when "Filter Pending" button is clicked
        $('#filterGrowing').on('click', function() {
            var Growing = $(this).val();
            table.column(6).search(Growing).draw();
        });

        $('#filterCaring').on('click', function() {

            var Caring = $(this).val();
            table.column(6).search(Caring).draw();
        });

        // Apply the custom filter when "Filter All" button is clicked
        $('#filterAll').on('click', function() {
            table.search('').columns().search('').draw();
        });
    });
</script>