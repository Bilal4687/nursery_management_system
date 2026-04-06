<?php

$current_page = "Sorting";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<style>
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


    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: transparent !important;
        border-color: #8f9499 !important;
        color: #8f9499 !important;
    }
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <!-- <h1 class="m-0">Sorting & Stocking</h1> -->
                    <h1 class="m-0">Sorting Detail</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <!-- <li class="breadcrumb-item active">Sorting & Stocking</li> -->
                        <li class="breadcrumb-item active">Sorting</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <!-- curve-card -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">

                <!-- Waiting For Sorting Table Started  -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">
                                    <h5>Waiting For Sorting List</h5>
                                </div>

                            </div>
                        </div>
                        <div class="card-body table-responsive">

                            <table class="table nowrap" id="tableForSortingWaiting">

                                <thead>
                                    <tr>
                                        <th>Sr no</th>
                                        <th>Sowing Date</th>
                                        <th>Lot No</th>
                                        <!-- <th>Seed</th> -->
                                        <th>Variety Name</th>
                                        <th>Tray Size</th>
                                        <th style="display: none;">Status</th>
                                        <th>Moved Date</th>
                                        <th>Location</th>
                                        <th>Qty</th>
                                        <th>Lot Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php


                                    $lot_sg_id = isset($_GET['id']) ? $_GET['id'] : null;
                                    $supervisor_gcs_id = $_SESSION['user_id'];
                                    $user_unit = $_SESSION['unit']; // Assuming you have the unit stored in the session

                                    // New query to replace the existing one
                                    $query = "SELECT 
                                                    gcsm.id, gcsm.unit, gcsm.qty, gcsm.temp_qty, gcsm.lot_gcs_mapping_status, gcsm.is_sorting,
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
                                                    gcsm.lot_gcs_mapping_status = 'Growing Done' 
                                                    -- AND gcsm.unit = ? 
                                                    AND gcsm.temp_qty != 0";

                                    $stmt = $conn->prepare($query);
                                    // $stmt->bind_param("s", $user_unit);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $stmt->close();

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
                                                    $bedname .= $row_getBedNames['bed_no'] . ' - ' . $row_getBedNames['qty'] . ', '; // Concatenate bed numbers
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


                                                <td><?= $row['temp_qty'] ?></td>
                                                <td>
                                                    <?php
                                                    $status = $row['lot_gcs_mapping_status'];
                                                    $badge_class = '';
                                                    switch ($status) {
                                                        case 'Growing In Progress':
                                                            $badge_class = 'badge-success';
                                                            break;
                                                        case 'Growing Done':
                                                            $badge_class = 'badge-warning';
                                                            break;
                                                        default:
                                                            $badge_class = 'badge-warning'; // Default to secondary if status is not recognized
                                                            break;
                                                    }
                                                    if ($status === 'Growing Done') {
                                                        $status = 'Ready For Sorting';
                                                    }
                                                    ?>

                                                    <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span><br>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <a class="btn btn-primary btn-sm rounded-pill growing_details" data-toggle="modal" data-target="#growing_details_model" data-lot-id-for-view="<?= $row['lot_gcs_id'] ?>">
                                                            <i class="fa fa-eye fs-18"></i>
                                                        </a>
                                                        <!-- <select class="form-control lot-status-select ml-2" data-initial-status="<?= $row['lot_gcs_mapping_status'] ?>" data-lot_gcs_id="<?= $row['lot_gcs_id'] ?>">
                                                            <option value="Growing In Progress" <?= ($row['lot_gcs_mapping_status'] === 'Growing In Progress') ? 'selected' : '' ?>>Growing In Progress</option>
                                                            <option value="Growing Done" <?= ($row['lot_gcs_mapping_status'] === 'Growing Done') ? 'selected' : '' ?>>Growing Done</option> -->
                                                        <!-- <option value="Done" <?= ($row['lot_gcs_mapping_status'] === 'Done') ? 'selected' : '' ?>>Done</option> -->
                                                        <!-- </select> -->
                                                        <a class="btn btn-info btn-sm rounded-pill ml-2 TakeForSorting <?php echo $row['is_sorting'] == 1 ? 'disabled' : '' ?>" data-toggle="modal" data-target="#sorting_modal" title="Take For Sorting" data-lot-id="<?= $row['lot_gcs_id'] ?>">
                                                            <i class="fa-solid fa-arrow-right fs-18"></i>
                                                        </a>
                                                    </div>


                                                    <!-- <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#" data-id="<?= $row['lot_gcs_id'] ?>" data-toggle="tooltip" data-placement="top" title="Delete">
                                                        <i class="fa fa-trash fs-18"></i>
                                                    </a> -->
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        // If no records found, display a message
                                        echo "<tr><td colspan='12' class='text-center'>No Record Found</td></tr>";
                                    }
                                    ?>
                                </tbody>

                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <!-- Waiting For Sorting Table Ended  -->
                <!-- Sorting Table Started  -->


                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">
                                    <h5>Sorting List</h5>
                                </div>

                            </div>
                        </div>
                        <div class="card-body table-responsive">



                            <table class="table nowrap" id="tableForSortingList">

                                <thead>
                                    <tr>
                                        <th>Sr no</th>
                                        <th>Sorting Date</th>
                                        <th>Lot No</th>
                                        <th>Seed Variety</th>
                                        <th>Location</th>
                                        <th>Tray Size </th>
                                        <th>Tray Qty </th>
                                        <!-- <th>Tray Taken </th> -->
                                        <th style="display: none;">:Lot Status</th>
                                        <th> Grade-A </th>
                                        <th> Wastage</th>
                                        <th> Without Sorting</th>
                                        <th>Dispatch Count</th>
                                        <th>Lot Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $userId = $_SESSION['user_id'];

                                    $query = "SELECT 
                                            ic.category_id, 
                                            ic.category_name, 
                                            im.item_name, 
                                            im.category_id, 
                                            im.variation_id, 
                                            gcs.tray_qty,
                                            gcs.tray_qty_temp,
                                            gcs.lot_gcs_id, 
                                            gcs.item_id, 
                                            gcs.lot_no,
                                            gcs.transfered_to_shed,
                                            gcs.lot_stored_in_shed,
                                            ls.sorting_id,
                                            ls.tray_taken,
                                            ls.bed_no,
                                            ls.date_sorted,
                                            ls.quality_a, 
                                            ls.quality_b,
                                            ls.wastage,
                                            ls.lot_status,
                                            ls.tray_size
                                            FROM lot_sorting ls
                                            LEFT JOIN lot_gcs gcs ON ls.lot_gcs_id = gcs.lot_gcs_id
                                            LEFT JOIN items_master im ON gcs.item_id = im.item_id
                                            LEFT JOIN items_categories ic ON im.category_id = ic.category_id
                                            where ls.lot_status = 'Sorting In Progress' 
                                            -- AND ls.supervisor_gcs_id = $userId
                                            ORDER BY ls.sorting_id DESC;";

                                    $stmt = $conn->prepare($query);
                                    $stmt->execute();
                                    $result = $stmt->get_result();


                                    if ($result->num_rows > 0) {
                                        // Loop through each record and display it in the table
                                        while ($row = $result->fetch_assoc()) {

                                            $formatted_sowing_date = date('d-M-Y', strtotime($row['date_sorted']));
                                            $row['date_sorted'] = $formatted_sowing_date;

                                            $row['sorting_id'];
                                            $getBedNames = "SELECT * FROM `lot_gcs__beds` WHERE `lot_gcs_id` = {$row['lot_gcs_id']}";
                                            $result_getBedNames = mysqli_query($conn, $getBedNames);
                                            $bedname = ''; // Initialize bedname variable

                                            if ($result_getBedNames) {
                                                while ($row_getBedNames = $result_getBedNames->fetch_assoc()) {
                                                    $bedname .= $row_getBedNames['bed_no'] . ' - ' . $row_getBedNames['qty'] . ', '; // Concatenate bed numbers
                                                }
                                                // Remove the last comma and space from the bedname string
                                                $bedname = rtrim($bedname, ', ');
                                            }
                                    ?>
                                            <tr>
                                                <td><?= $row['sorting_id'] ?></td>
                                                <td><?= $row['date_sorted'] ?></td>
                                                <td><span class="badge badge-secondary"><?= $row['lot_no'] ?></span></td>
                                                <td><?= $row['item_name'] ?></td>
                                                <td class="custom-tooltip" data-tooltip="<?= $bedname ? $bedname : 'Bed Number is not available' ?>"><?= $row['lot_stored_in_shed'] ?></td>

                                                <td><?= $row['tray_size'] ?></td>
                                                <td><?= $row['tray_taken'] ?></td>
                                                <!-- <td><?= $row['tray_taken'] ?></td> -->
                                                <td style="display: none;"><?= $row['lot_gcs_mapping_status'] ?></td>
                                                <td>
                                                    <?php
                                                    if (isset($row['quality_a'])) {
                                                        echo $row['quality_a'] !== '0' ? '<span>' . $row['quality_a'] . '</span>' : '<span class="badge badge-danger">' . $row['quality_a'] . '</span>';
                                                    } else {
                                                        echo '<span class="badge badge-danger RFS">Not Updated</span>';
                                                    }
                                                    ?>
                                                </td>

                                                <td>
                                                    <?php
                                                    if (isset($row['wastage'])) {
                                                        echo $row['wastage'] !== '0' ? '<span class="badge badge-danger">' . $row['wastage'] . '</span>' : '<span class="badge badge-danger">' . $row['wastage'] . '</span>';
                                                    } else {
                                                        echo '<span class="badge badge-danger RFS">Not Updated</span>';
                                                    }
                                                    ?>
                                                </td>

                                                <td>
                                                    <?php
                                                    if (isset($row['quality_b'])) {
                                                        echo $row['quality_b'] !== '0' ? '<span>' . $row['quality_b'] . '</span>' : '<span class="badge badge-danger">' . $row['quality_b'] . '</span>';
                                                    } else {
                                                        echo '<span class="badge badge-danger RFS">Not Updated</span>';
                                                    }
                                                    ?>
                                                </td>

                                                <!-- <td><span class="badge" style="background-color : #a8cf45; color : #fff"> <?= $row['quality_a'] + $row['quality_b'] ?></span></td> -->
                                                <td><span class="badge" style="background-color : #a8cf45; color : #fff"> <?= $row['quality_a'] ? $row['quality_a'] : 0 ?></span></td>
                                                <td>

                                                    <select class="form-control sorting-status-select" data-sorting_id="<?= $row['sorting_id'] ?>" data-init-value="<?= $row['lot_status'] ?>">
                                                        <option value="" selected disabled> Select</option>
                                                        <option value="Sorting In Progress" <?php echo ($row['lot_status'] == 'Sorting In Progress') ? 'selected' : ''; ?>>Sorting In Progress</option>
                                                        <option value="Ready To Dispatch" <?php echo ($row['lot_status'] == 'Ready To Dispatch') ? 'selected' : ''; ?>>Ready To Dispatch</option>
                                                    </select>
                                                </td>


                                                <td>
                                                    <a class="btn btn-primary btn-sm rounded-pill sorting_details" id="sorting_details" href="#" data-lot-sorting-id-for-view="<?= $row['sorting_id'] ?>" data-toggle="modal" data-target="#sorting_details_model" data-placement="top" title="Show">
                                                        <i class="fa fa-eye fs-18"></i>
                                                    </a>

                                                    <?php
                                                    if ($row['quality_a'] === null) {
                                                        // echo 'if =>' .$row['quality_a'];
                                                        echo '<a class="btn btn-info btn-sm rounded-pill sorting_quality_modal" data-id-for-sorting-edit="' . $row["sorting_id"] . '" data-lot-gcs-id="' . $row["lot_gcs_id"] . '" data-toggle="modal" data-target="#sorting_quality_modal">
                                                        <i class="fa fa-pencil fs-18"></i>
                                                        </a>';
                                                    } else {
                                                        // echo 'else =>' .$row['quality_a'];
                                                        echo '<a class="btn btn-info btn-sm rounded-pill disabled">
                                                        <i class="fa fa-pencil fs-18"></i>
                                                        </a>';
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        // If no records found, display a message
                                        echo "<tr><td colspan='12' class='text-center'>No Record Found</td></tr>";
                                    }
                                    ?>

                                </tbody>

                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
                <!-- Sorting Table Ended  -->
            </div>
        </div>
    </section>
</div>



<?php require('models/supervisor_gcs/sorting/sorting_modal.php'); ?>
<?php require('models/supervisor_gcs/sorting/sorting_quality_modal.php'); ?>
<?php require_once('models/supervisor_gcs/sorting/sorting_details_model.php')  ?>
<?php require('models/supervisor_gcs/growing/edit_worker_modal.php') ?>
<!--Modal For Growing Detail Started -->

<?php require('models/supervisor_gcs/growing/growing_details_model.php') ?>

<!--Modal For Growing Detail Ended -->
<?php require('includes/footer.php'); ?>

<!-- /.content-wrapper -->



<!-- Display Select2 Dropdown Started  -->
<script>
    $(document).ready(function() {
        $('#bed').select2({
            placeholder: "Select Shed",
        });
    });
    $(document).ready(function() {
        $('#worker_name').select2({
            placeholder: "Select Worker",
            dropdownParent: $('.sorting_modal'), // Ensure dropdown appears inside modal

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
                var statusColor = 'badge-warning';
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
                $('#lot_status > .badge').text('Ready For Sorting').addClass(statusColor);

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
</script>


<!-- Display Select2 Dropdown Ended  -->


<!-- Add worker in the table for Sorting Started For Sorting Initialization-->

<script>
    var workers = []; // Global array to store worker details [{name: "", hours: ""}, ...]

    function addRow() {
        document.getElementById('worker_table').style.display = 'block';
        // Get the input values
        var workerName = document.getElementById('worker_name').value.trim();
        var workingHr = document.getElementById('working_hr').value.trim();

        // Ensure the input is not empty
        if (workerName !== "") {
            // Add worker details to the array
            workers.push({
                name: workerName,
                hours: workingHr
            });

            console.log(workers); // Console log the array

            updateWorkerTable(); // Update the worker table
            // Clear the input fields
            document.getElementById('worker_name').value = "";
            document.getElementById('working_hr').value = "Full Day"; // Reset working hours dropdown
        } else {
            alert("Please enter a Worker's Name.");
        }
    }

    function updateWorkerTable() {
        var tbody = document.getElementById('tableBody');
        tbody.innerHTML = ''; // Clear existing table rows

        // Populate table with worker details from the array
        workers.forEach(function(worker, index) {
            var newRow = document.createElement('tr');
            newRow.innerHTML = `
            <td>${index + 1}.</td>
            <td>${worker.name}</td>
            <td>${worker.hours}</td>
            <td><button class="btn btn-danger btn-sm float-right" onclick="removeRow(${index})">Remove</button></td>
        `;
            tbody.appendChild(newRow);
        });
    }

    function removeRow(index) {
        workers.splice(index, 1); // Remove worker details from the array
        updateWorkerTable(); // Update the worker table
    }
</script>
<!-- Add worker in the table for Sorting Ended  For Sorting Initialization-->
<!-- Add worker in the table for Sorting Started For Quality Sort-->



<!-- Add worker in the table for Sorting Ended  For Quality Sort-->

<!-- Script Fetch Lot Number Based on Shed Name Ended  -->

<!-- Script For Storing Sorting detail in the db table started  -->
<script>
    $(document).ready(function() {

        $('body').on('click', '#StartSortingProcessBtn', function(e) {
            // Function to collect form data and send it via AJAX
            e.preventDefault();
            var formData = new FormData($('#sortingForm')[0]);

            formData.append('workers', JSON.stringify(workers));
            console.log('workers', JSON.stringify(workers));


            // AJAX call to handle form submission
            $.ajax({
                url: 'actions/supervisor_gcs/sorting/save_sorting.php', // URL to the PHP script that handles form submission
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    console.log('response', response);

                    // Handle success response
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Sorting Initiated,,!',
                        showConfirmButton: false,
                        timer: 1000
                    }).then(() => {
                        location.reload();
                        // Optionally, you can redirect the user to another page or perform other actions
                    });
                    // Optionally, you can redirect the user to another page or perform other actions
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    console.error(xhr.responseText);
                    alert('Error occurred while saving sorting data. Please try again.');
                }
            });
        });

    });
</script>
<!-- Script For Storing Sorting detail in the db table Ended -->

<!-- script for fetching data based on the bed no Started  -->


<!-- script for fetching data based on the bed no Ended -->

<!-- Sorting Based On Quality Started    -->
<script>
    $(document).ready(function() {
        // Function to calculate wastage
        function calculateQualityB() {
            var qualityB = 0;
            var trayTaken = parseInt($('#tray_taken').val());
            var qualityA = parseInt($('#quality_a').val());
            var wastage = parseInt($('#wastage').val());

            // Calculate wastage
            var totalProduced = qualityA + wastage;
            var qualityB = trayTaken - totalProduced;

            // Ensure qualityB is not negative
            if (qualityB < 0) {
                qualityB = 0;
            }
            if (qualityB) {
                $('#quality_b').val(qualityB);
                $('#quality_b_for_display').val(qualityB);
            } else {
                $('#quality_b').val(0);
                $('#quality_b_for_display').val(0);
            }
            // Update wastage input field
        }

        // Click event for the edit button
        $('body').on('click', '.sorting_quality_modal', function(e) {
            e.preventDefault();

            // Retrieve the sorting ID from the data attribute
            var sortingId = $(this).data('id-for-sorting-edit');
            var lotGcsId = $(this).data('lot-gcs-id');
            console.log('lotGcsId', lotGcsId);

            // AJAX call to fetch data associated with the sorting ID
            $.ajax({
                url: 'actions/supervisor_gcs/sorting/fetch_detail_for_sorting_quality.php', // URL to the PHP script that handles data fetching
                type: 'POST',
                data: {
                    sortingId: sortingId,
                    lotGcsId: lotGcsId
                },

                success: function(response) {
                    // Handle success response
                    // Populate modal or perform other actions based on the response
                    console.log(response);
                    $('#lot_no_to_display1').val(response.lot_no);
                    $('#lot_no1').val(response.lot_no);
                    $('#tray_taken1').val(response.tray_taken);
                    $('#tray_taken').val(response.tray_taken);
                    $('#sorting_id').val(response.sorting_id);
                    $('#quality_a').val(response.quality_a);
                    $('#quality_b').val(response.quality_b);
                    $('#wastage').val(response.wastage);

                    // Populate the select dropdown with fetched worker hours
                    $('#editWorkingHours').empty();
                    $.each(response.workers, function(index, worker) {
                        $('#editWorkingHours').append('<option value="' + worker.working_hours + '">' + worker.working_hours + '</option>');
                    });

                    // Update worker table body
                    $('.worker-table-body').html('');
                    $.each(response.workers, function(index, worker) {
                        $('.worker-table-body').append('<tr><td>' + (index + 1) + '</td><td>' + worker.worker_name + '</td><td>' + worker.working_hours + '</td></tr>');
                    });
                    //Code with worker edit button
                    // $.each(response.workers, function(index, worker) {
                    //     $('.worker-table-body').append('<tr><td>' + (index + 1) + '</td><td>' + worker.worker_name + '</td><td>' + worker.working_hours + '</td><td><i class="fas fa-edit edit-worker mr-3 btn btn-sm rounded-pill btn-info" data-worker-id="' + worker.worker_id + '" data-sorting-id="' + sortingId + '"></i></td></tr>');
                    // });

                    // Call calculateQualityB() after populating modal data
                    calculateQualityB();
                },

                error: function(xhr, status, error) {
                    // Handle error response
                    console.error(xhr.responseText);
                    alert('Error occurred while fetching data. Please try again.');
                }
            });
        });

        // Bind onchange event to quality_a and quality_b inputs to recalculate wastage whenever their values change
        $('#quality_a, #wastage').on('input', function() {
            calculateQualityB();
        });
    });
</script>
<!-- Sorting Based On Quality Ended  -->

<!-- Script For Soritng Quality Wise Started  -->
<script>
    $(document).ready(function() {
        // Click event for the Update button
        $('body').on('click', '#SortQualityWiseBtn', function(e) {
            // Get the values from the input fields
            var qualityA = parseInt($('#quality_a').val()) || 0;
            var qualityB = parseInt($('#quality_b').val()) || 0;
            var wastage = parseInt($('#wastage').val()) || 0;
            var trayTaken = parseInt($('#tray_taken1').val()) || 0;

            if (qualityA <= 0 || isNaN(qualityA)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Grade A must be a positive number.',
                });
                return; // Stop further execution
            }

            if (qualityB < 0 || isNaN(qualityB)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Without Sorting must be a positive number.',
                });
                return; // Stop further execution
            }

            if (wastage === null || wastage < 0 || isNaN(wastage)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Wastage must be a non-negative number.',
                });
                return; // Stop further execution
            }


            // Calculate the sum of quality_a, quality_b, and wastage
            var sum = qualityA + qualityB + wastage;

            // Check if the sum exceeds trayTaken
            if (sum > trayTaken) {
                // Display Swal alert indicating the limit exists
                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: 'The sum of Grade A, Grade B, and wastage cannot exceed tray taken value.',
                });
                return; // Stop further execution
            }

            // Get the values from the input fields
            var formData = new FormData($('#UpdateSortingQualityWise')[0]);

            // AJAX call to update the lot_sorting table
            $.ajax({
                url: 'actions/supervisor_gcs/sorting/update_sorting_quality_wise.php', // URL to the PHP script that handles the update operation
                type: 'POST',
                data: formData,
                dataType: 'json',
                contentType: false, // Ensure this is set to false when using FormData
                processData: false,
                success: function(response) {
                    // Handle success response
                    console.log('Response:', response);

                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Sorting Completed..!',
                        showConfirmButton: false,
                        timer: 1000
                    }).then(() => {
                        location.reload();
                        // Optionally, you can redirect the user to another page or perform other actions
                    });
                    // Optionally, you can display a success message or perform other actions
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    console.error(xhr.responseText);
                    alert('Error occurred while updating sorting data. Please try again.');
                }
            });
        });
    });
</script>
<!-- Script For Soritng Quality Wise Ended  -->

<!-- script For Updating Sorting Status Started  -->
<script>
    $(document).ready(function() {
        // Store the initial value of the status dropdown when the page loads

        $('body').on('change', '.sorting-status-select', function(e) {

            var sorting_id = $(this).data('sorting_id');
            var initVal = $(this).data('init-value');
            var new_status = $(this).val();

            // Display confirmation dialog using SweetAlert2
            Swal.fire({
                title: 'Are you sure?',
                text: 'You Want to Make This Lot Ready To Deliver',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, confirm it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // User confirmed, update the lot status
                    updateLotStatus(sorting_id, new_status);
                } else {
                    $(this).val(initVal); // Trigger change event to update any associated logic
                }
            });
        });

        // Function to update lot status via AJAX
        function updateLotStatus(sorting_id, new_status) {


            $.ajax({
                url: 'actions/supervisor_gcs/sorting/update_sorting_final_status.php',
                type: 'POST',
                data: {
                    sorting_id: sorting_id,
                    new_status: new_status
                },
                success: function(response) {
                    if (response == 'false') {
                        toastr.error('Cannot Change status as it is not sorted yet..!');
                        setTimeout(() => {
                            location.reload(); // Reload the page after updating status
                        }, 1500);
                    } else {
                        toastr.info('Record updated!');
                        setTimeout(() => {
                            location.reload(); // Reload the page after updating status
                        }, 500);
                    }
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    console.error('Error updating status:', error);
                    toastr.error('Failed to update record!');
                }
            });
        }
    });
</script>
<!-- script For Updating Sorting Status Ended  -->

<!-- script for displaying sorting detail Started -->
<script>
    $(document).ready(function() {
        // Get the unit value from the PHP session
        var shed = <?php echo json_encode($_SESSION['unit']); ?>;
        $('body').on('click', '#sorting_details', function(e) {

            e.preventDefault(); // Prevent default link behavior

            var lotSortingId = $(this).data('lot-sorting-id-for-view'); // Extract lot ID from data attribute

            // Send AJAX request to fetch sorting details based on lot ID
            $.ajax({
                url: 'actions/supervisor_gcs/sorting/fetch_sorting_details.php',
                type: 'POST',
                data: {
                    lot_sorting_id: lotSortingId
                },
                dataType: 'json', // Expect HTML response
                success: function(response) {

                    console.log('response', response);

                    // return false;
                    // $('#lot_gcs_id').val(response.lot_gcs_id);
                    $('.date_sorted').html(response.date_sorted);
                    // Assuming bedData is the array containing bed numbers and quantities
                    response.beds.forEach(function(bed) {
                        console.log('response', bed);
                        // Find the element with the corresponding bed number
                        var bedElement = $('.bed_no:contains("' + bed.bed_no + '")');

                        // Append the quantity to the bed element
                        bedElement.append(' (Qty: ' + bed.qty + ')');
                    });

                    $('.lot_no').html(response.lot_no);
                    $('.category_name').html(response.category_name);
                    $('.item_name').html(response.item_name);
                    $('.transfered_to_shed').html(shed);
                    $('.tray_taken').html(response.tray_taken);
                    $('.tray_size').html(response.tray_size);
                    $('.tray_qty').html(response.tray_qty);
                    $('.quality_a').html(response.quality_a !== null ? '<span class="">' + response.quality_a + '</span>' : '<span class="text-danger">Not Updated</span>');
                    $('.quality_b').html(response.quality_b !== null ? '<span class="">' + response.quality_b + '</span>' : '<span class="text-danger">Not Updated</span>');
                    $('.wastage').html(response.wastage !== null ? '<span class="badge badge-danger">' + response.wastage + '</span>' : '<span class="text-danger">Not Updated</span>');
                    $('.dispatch_qty').html(response.quality_a)
                    // $('.dispatch_qty').html(response.quality_a + response.quality_b) This is first requirement 
                    // Set class based on lot status
                    var lotStatus = response.lot_status;

                    console.log('lotStatus', lotStatus);

                    if (lotStatus === 'Sorting In Progress') {
                        $('.lot_status').addClass('badge badge-primary').text(lotStatus);
                    } else if (lotStatus === 'Ready To Deliver') {
                        $('.lot_status').addClass('badge badge-success').text(lotStatus);
                    }

                    // $('.lot_status > .badge').text(response.lot_status).addClass('badge-' + response.lot_status.toLowerCase());

                    var workersHtml = '';

                    $.each(response.workers, function(index, worker) {

                        workersHtml += '<tr><td>' + (index + 1) + '</td><td>' + worker.worker_name + '</td><td>' + worker.working_hours + '</td></tr>';
                    });
                    $('.worker-table-body').html(workersHtml);




                },
                error: function(xhr, status, error) {
                    // Handle error
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>
<!-- script for displaying sorting detail Ended -->
<script>
    $(document).ready(function() {
        var table = $('#tableForSortingList').DataTable();

        // Apply the custom filter when "Filter Sorting" button is clicked
        $('#filterSorting').on('click', function() {
            var sorting = $(this).val();
            table.column(7).search(sorting).draw();
        });

        // Apply the custom filter when "Filter Ready To Deliver" button is clicked
        $('#filterRD').on('click', function() {
            var status = 'Ready To Dispatch';
            table.column(7).search(status).draw();
        });

        // Apply the custom filter when "Filter All" button is clicked
        $('#filterAll').on('click', function() {
            table.search('').columns().search('').draw();
        });
    });
</script>

<!-- New Scripts After Meating  -->
<script>
    $('body').on('show.bs.modal', '#sorting_modal', function(event) {
        var button = $(event.relatedTarget);
        var lotId = button.data('lot-id');

        $.ajax({
            url: 'actions/supervisor_gcs/sorting/get_lot_detail_for_sorting.php',
            type: 'POST',
            data: {
                id: lotId
            },
            dataType: 'json',
            success: function(response) {
                console.log('response', response);

                // Set values of input fields with fetched data
                $('#lot_gcs_id').val(response.lot_gcs_id);
                $('#shed').val(response.unit);
                $('#shed_to_store').val(response.transfered_to_shed); // Set hidden input value
                $('#lot_no_to_display').val(response.lot_no);
                $('#lot_no').val(response.lot_no); // Set hidden input value
                $('#category').val(response.category_name);
                $('#item_name').val(response.item_name);
                $('#total_tray').val(response.qty);
                $('#total_tray_for_display').val(response.temp_qty); // Set hidden input value
                $('#tray_size_for_display').val(response.tray_size);
                $('#tray_qty_temp').val(response.temp_qty);
                $('#tray_qty_temp_for_display').val(response.temp_qty);
                $('#tray_size').val(response.tray_size); // Set hidden input value

                // Populate select box with bed options
                var bedOptions = '';
                $.each(response.beds, function(index, bed) {
                    bedOptions += '<option value="' + bed.bed_id + '" selected disabled style="background : black">' + bed.bed_no + '</option>';
                });
                $('#bed').html(bedOptions);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
</script>

<!-- Editg Worker Script Started  -->
<script>
    // Edit worker event handler
    $(document).on('click', '.edit-worker', function() {
        var workerId = $(this).data('worker-id');
        var sorting_Id = $(this).data('sorting-id');
        console.log('sorting_Id', sorting_Id);
        var workerName = $(this).closest('tr').find('td:eq(1)').text();
        $('#editWorkerId').val(workerId);
        $('#editSortingId').val(sorting_Id);
        $('#editWorkerName').val(workerName);
        $('#editWorkerModal').modal('show');
    });

    // Edit worker button click handler


    $('body').on('click', '.editWorkerBtn', function(e) {
        e.preventDefault();
        var formData = $('#editWorkerForm').serialize();
        console.log('chk', $('#editSortingId').val());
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
                reloadWorkerTable($('#editSortingId').val());
            },
            error: function(xhr, status, error) {
                console.error('Error updating worker details:', xhr.responseText);
            }
        });
    });

    // Function to reload the worker table
    function reloadWorkerTable(lotId) {
        $.ajax({
            url: 'actions/supervisor_gcs/growing/worker/fetch_worker_list.php',
            type: 'GET',
            data: {
                editSortingId: lotId
            },
            dataType: 'json',
            success: function(response) {
                var workersHtml = '';
                $.each(response, function(index, worker) {
                    workersHtml += '<tr>';
                    workersHtml += '<td>' + (index + 1) + '</td>';
                    workersHtml += '<td>' + worker.worker_name + '</td>';
                    workersHtml += '<td>' + worker.working_hours + '</td>';
                    workersHtml += '<td><i class="fas fa-edit edit-worker mr-3 btn btn-sm rounded-pill btn-info" data-worker-id="' + worker.worker_id + '" data-sorting-id="' + lotId + '"></i>';
                    // workersHtml += '<i class="fas fa-trash-alt delete-worker btn btn-sm rounded-pill btn-danger" data-worker-id-for-delete="' + worker.worker_id + '"></i></td>';
                    workersHtml += '</tr>';
                });
                $('.worker-table-body').html(workersHtml);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching worker list:', xhr.responseText);
            }
        });
    }
</script>
<!-- Editg Worker Script Ended  -->