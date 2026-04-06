<?php

$current_page = "Sorting";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <!-- <h1 class="m-0">Sorting & Stocking</h1> -->
                    <h1 class="m-0">Sorting</h1>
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
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">

                                </div>
                                <div class="col-md-1">
                                    <button type="button" data-toggle="modal" data-target="#sorting_modal" data-placement="top" title="Add New Order" class="btn btn-md add-button add-project-btn curve-card"><i class="fa fa-plus" aria-hidden="true"></i>
                                        Add New
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body table-responsive">

                            <table class="table nowrap" id="example1">

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Sorting Date</th>
                                        <th>Seed Variety</th>
                                        <th>Lot No</th>
                                        <th>Bed No</th>
                                        <th>Tray Size </th>
                                        <th>Tray Qty </th>
                                        <th>Tray Taken </th>
                                        <th style="display: none;">Batch Status</th>
                                        <th> Quanlity-A </th>
                                        <th> Quanlity-B</th>
                                        <th> Wastage</th>
                                        <th>Batch Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php


                                    $query = "SELECT 
                                            ic.category_id, 
                                            ic.category_name, 
                                            im.item_name, 
                                            im.category_id, 
                                            im.variation_id, 
                                            gcs.tray_qty,
                                            gcs.lot_gcs_id, 
                                            gcs.item_id, 
                                            gcs.lot_no,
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
                                            ORDER BY ls.sorting_id DESC;";

                                    $stmt = $conn->prepare($query);
                                    $stmt->execute();
                                    $result = $stmt->get_result();





                                    if ($result->num_rows > 0) {
                                        // Loop through each record and display it in the table
                                        while ($row = $result->fetch_assoc()) {

                                    ?>
                                            <tr>
                                                <td><?= $row['sorting_id'] ?></td>
                                                <td><?= $row['date_sorted'] ?></td>
                                                <td><?= $row['item_name'] ?></td>
                                                <td><span class="badge badge-secondary"><?= $row['lot_no'] ?></span></td>
                                                <td><?= $row['bed_no'] ?></td>
                                                <td><?= $row['tray_size'] ?></td>
                                                <td><?= $row['tray_qty'] ?></td>
                                                <td><?= $row['tray_taken'] ?></td>
                                                <td style="display: none;"><?= $row['lot_status'] ?></td>
                                                <td>
                                                    <?php
                                                    if (isset($row['quality_a'])) {
                                                        echo $row['quality_a'] !== '0' ? '<span class="badge badge-success">' . $row['quality_a'] . '</span>' : '<span class="badge badge-danger">' . $row['quality_a'] . '</span>';
                                                    } else {
                                                        echo '<span class="badge badge-danger RFS">Not Updated</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    if (isset($row['quality_b'])) {
                                                        echo $row['quality_b'] !== '0' ? '<span class="badge badge-primary">' . $row['quality_b'] . '</span>' : '<span class="badge badge-danger">' . $row['quality_b'] . '</span>';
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

                                                    <select class="form-control sorting-status-select" data-sorting_id="<?= $row['sorting_id'] ?>" data-init-value="<?= $row['lot_status'] ?>">
                                                        <option value="" selected disabled> Select</option>
                                                        <option value="Sorting" <?php echo ($row['lot_status'] == 'Sorting') ? 'selected' : ''; ?>>Sorting</option>
                                                        <option value="Ready To Deliver" <?php echo ($row['lot_status'] == 'Ready To Deliver') ? 'selected' : ''; ?>>Ready To Deliver</option>
                                                    </select>
                                                </td>


                                                <td>
                                                    <a class="btn btn-primary btn-sm rounded-pill sorting_details" href="#" data-lot-sorting-id-for-view="<?= $row['sorting_id'] ?>" data-toggle="modal" data-target="#sorting_details_model" data-placement="top" title="Show">
                                                        <i class="fa fa-eye fs-18"></i>
                                                    </a>
                                                    <a class="btn btn-info btn-sm rounded-pill sorting_quality_modal" data-id-for-sorting-edit="<?= $row['sorting_id'] ?>" data-toggle="modal" data-target="#sorting_quality_modal">
                                                        <i class="fa fa-pencil fs-18"></i>
                                                    </a>
                                                    <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#" data-id="1" data-toggle="tooltip" data-placement="top" title="Delete">
                                                        <i class="fa fa-trash fs-18"></i>
                                                    </a>

                                                </td>

                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        // If no records found, display a message
                                        echo "<tr><td colspan='12'>No records found.</td></tr>";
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



<?php require('modal/sorting/sorting_modal.php'); ?>
<?php require('modal/sorting/sorting_quality_modal.php'); ?>
<?php require_once('modal/sorting/sorting_details_model.php')  ?>
<?php require('includes/footer.php'); ?>

<!-- /.content-wrapper -->



<!-- Display Select2 Dropdown Started  -->
<script>
    $(document).ready(function() {
        $('#shed').select2({
            placeholder: "Select Shed",
        });
        $('#bed').select2({
            placeholder: "Select Shed",
        });
    });
</script>
<!-- Display Select2 Dropdown Ended  -->


<!-- Add worker in the table for Sorting Started For Sorting Initialization-->

<script>
    var workerNames = []; // Global array to store worker names

    function addRow() {
        document.getElementById('worker_table').style.display = 'block';
        // Get the input value
        var workerName = document.getElementById('worker_name').value.trim();

        // Ensure the input is not empty
        if (workerName !== "") {
            workerNames.push(workerName); // Add worker name to the array
            console.log(workerNames); // Console log the array
            updateWorkerTable(); // Update the worker table
            // Clear the input field
            document.getElementById('worker_name').value = "";
        } else {
            alert("Please enter a Worker's Name.");
        }
    }


    function updateWorkerTable() {
        var tbody = document.getElementById('tableBody');
        tbody.innerHTML = ''; // Clear existing table rows

        // Populate table with worker names from the array
        workerNames.forEach(function(name, index) {
            var newRow = document.createElement('tr');
            newRow.innerHTML = `
            <td>${index + 1}.</td>
            <td>${name}</td>
            <td><button class="btn btn-danger btn-sm float-right" onclick="removeRow(${index})">Remove</button></td>
        `;
            tbody.appendChild(newRow);
        });
    }

    function removeRow(index) {
        workerNames.splice(index, 1); // Remove worker name from the array
        updateWorkerTable(); // Update the worker table
    }
</script>
<!-- Add worker in the table for Sorting Ended  For Sorting Initialization-->
<!-- Add worker in the table for Sorting Started For Quality Sort-->

<script>
    var workerNames = []; // Global array to store worker names

    function addRow1() {
        document.getElementById('worker_table1').style.display = 'block';
        // Get the input value
        var workerName = document.getElementById('worker_name1').value.trim();

        // Ensure the input is not empty
        if (workerName !== "") {
            workerNames.push(workerName); // Add worker name to the array
            console.log(workerNames); // Console log the array
            updateWorkerTable1(); // Update the worker table
            // Clear the input field
            document.getElementById('worker_name1').value = "";
        } else {
            alert("Please enter a Worker's Name.");
        }
    }


    function updateWorkerTable1() {
        var tbody = document.getElementById('tableBody1');
        tbody.innerHTML = ''; // Clear existing table rows

        // Populate table with worker names from the array
        workerNames.forEach(function(name, index) {
            var newRow = document.createElement('tr');
            newRow.innerHTML = `
            <td>${index + 1}.</td>
            <td>${name}</td>
            <td><button class="btn btn-danger btn-sm float-right" onclick="removeRow1(${index})">Remove</button></td>
        `;
            tbody.appendChild(newRow);
        });
    }

    function removeRow1(index) {
        workerNames.splice(index, 1); // Remove worker name from the array
        updateWorkerTable1(); // Update the worker table
    }
</script>
<!-- Add worker in the table for Sorting Ended  For Quality Sort-->
<!-- Script Fetch Lot Number Based on Shed Name Started  -->
<!-- <script>
    $(document).ready(function() {
        // On change event for shed select
        $('#shed').change(function() {
            var shed = $(this).val();
            var fetchOnlyDoneLot = 1;
            console.log('shed', shed);

            // AJAX call to fetch lot numbers based on selected shed
            $.ajax({
                url: 'actions/request_material/fetch_lot_numbers.php',
                type: 'POST',
                data: {
                    shed: shed,
                    fetchOnlyDoneLot: fetchOnlyDoneLot
                },
                dataType: 'json',
                success: function(response) {

                    $('#bed').empty();

                    if ($.isEmptyObject(response)) {
                        // Display Swal alert indicating that the shed is empty
                        Swal.fire({
                            icon: 'warning',
                            title: 'Shed Empty',
                            text: 'No lot numbers available in this shed.',
                            onClose: function() {
                                // Reset shed and bed number Select2 dropdowns
                                $('#shed').val(null).trigger('change');
                                $('#bed').val(null).trigger('change');
                            }
                        });
                    } else {

                        $('#bed').append('<option disabled selected>Select Bed No</option>');
                        $.each(response, function(index, lot) {
                            // Split bed numbers if multiple beds exist
                            var beds = lot.bed_no.split(',');
                            $.each(beds, function(index, bed) {
                                // Append bed number options to the bed select dropdown
                                $('#bed').append('<option value="' + bed + '" data-id-for-bed="' + lot.lot_gcs_id + '">' + bed + '</option>');
                            });
                        });
                        // Enable the bed_no dropdown
                        $('#bed').prop('disabled', false);
                    }
                },
                error: function(xhr, status, error) {

                    console.error(xhr.responseText);
                }
            });
        });



    });
</script> -->
<script>
    $(document).ready(function() {
        // On change event for shed select
        $('#shed').change(function() {
            var shed = $(this).val();

            // var fetchOnlyDoneLot = 1;
            console.log('shed', shed);

            // AJAX call to fetch lot numbers based on selected shed
            $.ajax({
                url: 'actions/sorting/fetch_data_for_sorting.php',
                type: 'POST',
                data: {
                    shed: shed
                    // fetchOnlyDoneLot: fetchOnlyDoneLot
                },
                dataType: 'json',
                success: function(response) {
                    console.log('response', response);

                    $('#bed').empty();

                    if ($.isEmptyObject(response)) {
                        // Display Swal alert indicating that the shed is empty
                        Swal.fire({
                            icon: 'warning',
                            title: 'Shed Empty',
                            text: 'The lot has not yet completed the Growing & Caring phase...',
                            onClose: function() {
                                // Reset shed and bed number Select2 dropdowns
                                $('#shed').val(null).trigger('change');
                                $('#bed').val(null).trigger('change');
                            }
                        });
                    } else {
                        $('#bed').append('<option disabled selected>Select Bed No</option>');
                        $.each(response, function(index, lot) {
                            // Split bed numbers if multiple beds exist
                            var beds = lot.bed_no.split(',');

                            $.each(beds, function(index, bed) {
                                console.log('bed', lot);
                                $('#bed').append('<option value="' + bed + '" data-id-for-bed="' + lot.lot_gcs_id + '">' + bed + ' (' + lot.item_name + ')' + '</option>');
                            });
                        });
                        // Enable the bed_no dropdown
                        $('#bed').prop('disabled', false);
                    }
                },
                error: function(xhr, status, error) {

                    console.error(xhr.responseText);
                }
            });
        });



    });
</script>
<!-- Script Fetch Lot Number Based on Shed Name Ended  -->

<!-- Script For Storing Sorting detail in the db table started  -->
<script>
    $(document).ready(function() {
        // Function to collect form data and send it via AJAX
        $('#StartSortingProcessBtn').click(function(e) {
            e.preventDefault();

            // Get the total tray quantity
            var totalQuantity = parseInt($('#total_tray_for_display').val());
            console.log('totalQuantity', totalQuantity);
            // Get the quantity taken by the user
            var quantityTaken = parseInt($('#tray_taken').val());

            // Check if the quantity taken is greater than the total quantity
            if (quantityTaken > totalQuantity) {
                // Display Swal alert indicating that tray_taken is greater than total tray qty
                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: 'The tray taken quantity is greater than the total tray quantity.',
                });
                return; // Stop further execution
            }

            // Serialize the form data
            var formData = new FormData($('#sortingForm')[0]);

            formData.append('workerNames', JSON.stringify(workerNames));
            console.log('workerNames', JSON.stringify(workerNames));

            // AJAX call to handle form submission
            $.ajax({
                url: 'actions/sorting/save_sorting.php', // URL to the PHP script that handles form submission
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
<script>
    $(document).ready(function() {
        // Handle onchange event for bed select dropdown
        $('#bed').change(function() {
            var lot_gcs_id = $(this).find(':selected').data('id-for-bed');
            var bed = $('#bed').val();
            console.log('lot_gcs_id', lot_gcs_id);
            console.log('bed', bed);

            // var lot_gcs_id = $('#lot_gcs_id').val(); // Get the selected lot number
            // AJAX call to fetch data based on selected bed and lot_gcs_id
            $.ajax({
                url: 'actions/sorting/fetch_data_based_on_bed.php',
                type: 'POST',
                data: {
                    lot_gcs_id: lot_gcs_id,
                    bed: bed
                },
                success: function(response) {

                    console.log('response', response);
                    // return false;

                    if (response.temp_qty == 0) {
                        // Display Swal alert
                        Swal.fire({
                            icon: 'warning',
                            title: 'Tray Already Taken',
                            text: 'This Bed is Empty '
                        }).then((result) => {
                            console.log('Form element:', $('#sortingForm')); // Check if the form element is correctly selected
                            if (result.isConfirmed) {
                                console.log('Form reset requested.');
                                $('#sortingForm')[0].reset(); // Try to reset the form
                            }
                        });
                    } else {
                        // Update UI with fetched data
                        updateUI(response);
                    }
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    console.error('Error:', error);
                }
            });
        });

        // Function to update UI with fetched data
        function updateUI(response) {

            // Update UI elements with fetched data
            $('#category').val(response.category_name);
            $('#lot_gcs_id').val(response.lot_gcs_id);
            $('#item_name').val(response.item_name);
            $('#tray_size').val(response.tray_size);
            $('#tray_size_to_display').val(response.tray_size);
            $('#lot_no_to_display').val(response.lot_no);
            $('#lot_no').val(response.lot_no);
            $('#total_tray').val(response.temp_qty);
            $('#total_tray_for_display').val(response.temp_qty);
        }
    });
</script>
<!-- script for fetching data based on the bed no Ended -->

<!-- Sorting Based On Quality Started    -->
<script>
    $(document).ready(function() {
        // Click event for the edit button

        $('body').on('click', '.sorting_quality_modal', function(e) {
            e.preventDefault();

            // Retrieve the sorting ID from the data attribute
            var sortingId = $(this).data('id-for-sorting-edit');


            // AJAX call to fetch data associated with the sorting ID
            $.ajax({
                url: 'actions/sorting/fetch_detail_for_sorting_quality.php', // URL to the PHP script that handles data fetching
                type: 'POST',
                data: {
                    sortingId: sortingId
                },

                success: function(response) {
                    // Handle success response
                    // Populate modal or perform other actions based on the response
                    console.log(response);
                    $('#lot_no_to_display1').val(response.lot_no);
                    $('#lot_no1').val(response.lot_no);
                    $('#tray_taken1').val(response.tray_taken);
                    $('#sorting_id').val(response.sorting_id);
                    $('#quality_a').val(response.quality_a);
                    $('#quality_b').val(response.quality_b);
                    $('#wastage').val(response.wastage);
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    console.error(xhr.responseText);
                    alert('Error occurred while fetching data. Please try again.');
                }
            });
        });
    });
</script>
<!-- Sorting Based On Quality Ended  -->

<!-- Script For Soritng Quality Wise Started  -->
<script>
    $(document).ready(function() {
        // Click event for the Update button
        $('#SortQualityWiseBtn').click(function() {
            // Get the values from the input fields
            var qualityA = parseInt($('#quality_a').val()) || 0;
            var qualityB = parseInt($('#quality_b').val()) || 0;
            var wastage = parseInt($('#wastage').val()) || 0;
            var trayTaken = parseInt($('#tray_taken1').val()) || 0;

            // Calculate the sum of quality_a, quality_b, and wastage
            var sum = qualityA + qualityB + wastage;

            // Check if the sum exceeds trayTaken
            if (sum > trayTaken) {
                // Display Swal alert indicating the limit exists
                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: 'The sum of quality A, quality B, and wastage cannot exceed tray taken value.',
                });
                return; // Stop further execution
            }

            // Get the values from the input fields
            var formData = new FormData($('#UpdateSortingQualityWise')[0]);

            // AJAX call to update the lot_sorting table
            $.ajax({
                url: 'actions/sorting/update_sorting_quality_wise.php', // URL to the PHP script that handles the update operation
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

        $(document).on('change', '.sorting-status-select', function() {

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
                url: 'actions/sorting/update_sorting_final_status.php',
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

        $('body').on('click', '.sorting_details', function(e) {

            e.preventDefault(); // Prevent default link behavior

            var lotSortingId = $(this).data('lot-sorting-id-for-view'); // Extract lot ID from data attribute

            // Send AJAX request to fetch sorting details based on lot ID
            $.ajax({
                url: 'actions/sorting/fetch_sorting_details.php',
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
                    $('.bed_no').html(response.bed_no);
                    $('.lot_no').html(response.lot_no);
                    $('.category_name').html(response.category_name);
                    $('.item_name').html(response.item_name);
                    $('.transfered_to_shed').html(response.transfered_to_shed);
                    $('.tray_taken').html(response.tray_taken);
                    $('.tray_size').html(response.tray_size);
                    $('.tray_qty').html(response.tray_qty);
                    $('.quality_a').html(response.quality_a !== null ? '<span class="badge badge-success">' + response.quality_a + '</span>' : '<span class="text-danger">Not Updated</span>');
                    $('.quality_b').html(response.quality_b !== null ? '<span class="badge badge-primary">' + response.quality_b + '</span>' : '<span class="text-danger">Not Updated</span>');
                    $('.wastage').html(response.wastage !== null ? '<span class="badge badge-danger">' + response.wastage + '</span>' : '<span class="text-danger">Not Updated</span>');

                    // Set class based on lot status
                    var lotStatus = response.lot_status;

                    console.log('lotStatus', lotStatus);

                    if (lotStatus === 'Sorting') {
                        $('.lot_status').addClass('badge badge-primary').text(lotStatus);
                    } else if (lotStatus === 'Ready To Deliver') {
                        $('.lot_status').addClass('badge badge-success').text(lotStatus);
                    }




                    // $('.lot_status > .badge').text(response.lot_status).addClass('badge-' + response.lot_status.toLowerCase());

                    var workersHtml = '';

                    $.each(response.workers, function(index, worker) {

                        workersHtml += '<tr><td>' + (index + 1) + '</td><td>' + worker.worker_name + '</td><td>' + worker.phase + '</td></tr>';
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
        // Append the buttons inside the example1_wrapper div
        $('#example1_wrapper').find('.col-md-6:first-child').append(`
            <div class="btn-group" role="group" aria-label="Basic example">
                <button type="button" id="filterSorting" value="Sorting" class="btn btn-sm btn-success">Sorting</button>
                <button type="button" id="filterRD" value="Ready To Deliver" class="btn btn-sm btn-info">Ready To Deliver</button>
                <button type="button" id="filterAll" value="All" class="btn btn-sm btn-secondary">All</button>
            </div>
        `);
      

    });

    $(document).ready(function() {




        var table = $('#example1').DataTable();

        // Apply the custom filter when "Filter Sorting" button is clicked
        $('#filterSorting').on('click', function() {
            var sorting = $(this).val();
            table.column(8).search(sorting).draw();
        });

        // Apply the custom filter when "Filter Ready To Deliver" button is clicked
        $('#filterRD').on('click', function() {
            var status = 'Ready To Deliver';
            table.column(8).search(status).draw();
        });

        // Apply the custom filter when "Filter All" button is clicked
        $('#filterAll').on('click', function() {
            table.search('').columns().search('').draw();
        });
    });
</script>