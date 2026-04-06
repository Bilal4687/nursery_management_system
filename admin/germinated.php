<?php
$current_page = "Supervisor GCS Germinated";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');



?>
<style>
    .btn-demand {
        background: #ffaa08;
    }

    .btn-demand:hover {
        background: #d0f969;
    }
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Germinated List</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Germinated</li>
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
                        <!-- <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">

                                </div>
                                <div class="col-md-1">
                                    <button type="button" data-toggle="tooltip" data-placement="top" title="Add New Order" class="btn btn-md add-button  add-project-btn curve-card"><i class="fa fa-plus" aria-hidden="true"></i>
                                        Add New</button>
                                </div>
                            </div>
                        </div> -->
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table table-hover nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Sowing Date</th>
                                        <th>Lot No</th>
                                        <!-- <th>Category</th> -->
                                        <th>Variety Name</th>
                                        <th>Unit</th>
                                        <th>Tray Size</th>
                                        <th>Tray Qty</th>
                                        <th>Total Production </th>
                                        <th>Lot Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    // Fetch data from the lot_sg table
                                    $query = "SELECT sg.lot_sg_id, sg.sowing_date, sg.lot_no, sg.tray_item_id, sg.tray_quantity_requested, sg.lot_status, sg.total_production,
                                                im.item_name, im.category_id, im.variation_id, 
                                                ic.category_name,
                                                im2.item_name as tray_name,
                                                iv.variation_type, iv.variation_value
                                        FROM lot_sg sg
                                        JOIN items_master im ON sg.item_id = im.item_id
                                        JOIN items_categories ic ON im.category_id = ic.category_id
                                        JOIN items_variations iv ON im.variation_id = iv.variation_id
                                        JOIN items_master im2 ON sg.tray_item_id = im2.item_id 
                                        LEFT JOIN lot_gcs lg ON sg.lot_sg_id = lg.lot_sg_id
                                        WHERE sg.lot_status = 'Germinated' AND lg.lot_sg_id IS NULL";

                                    // $query = "SELECT sg.lot_sg_id, sg.sowing_date, sg.order_id, sg.item_id, sg.lot_no, sg.tray_item_id, sg.tray_quantity_requested, sg.lot_status, sg.total_production,
                                    //                 im.item_id, im.item_name, im.category_id, im.variation_id, 
                                    //                 ic.category_name,
                                    //                 im2.item_name as tray_name,
                                    //                 iv.variation_type, iv.variation_value
                                    //         FROM lot_sg sg
                                    //         JOIN items_master im ON sg.item_id = im.item_id
                                    //         JOIN items_categories ic ON im.category_id = ic.category_id
                                    //         JOIN items_variations iv ON im.variation_id = iv.variation_id
                                    //         JOIN items_master im2 ON sg.tray_item_id = im2.item_id 
                                    //         WHERE sg.lot_status = 'Germinated'";

                                    $result = mysqli_query($conn, $query);




                                    if (mysqli_num_rows($result) > 0) {
                                        $count = 1; // Counter for row numbers

                                        // Output data of each row
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $formatted_sowing_date = date('d-M-Y', strtotime($row['sowing_date']));
                                            $row['sowing_date'] = $formatted_sowing_date;

                                            echo "<tr>";
                                            echo "<td>" . $row["lot_sg_id"] . "</td>";
                                            echo "<td>" . $row["sowing_date"] . "</td>";
                                            echo "<td><span class='badge badge-secondary'>" . $row["lot_no"] . "</span></td>";
                                            // echo "<td>" . $row["category_name"] . "</td>";
                                            echo "<td>" . $row["item_name"] . "</td>";
                                            echo "<td>" . $row["variation_value"] . ' ' . $row["variation_type"] . "</td>";
                                            echo "<td>" . $row["tray_name"] . "</td>";
                                            echo "<td><strong>" . $row["tray_quantity_requested"] . "</strong></td>";
                                            echo "<td><strong>" . $row["total_production"] . "</strong></td>";
                                            echo "<td><span class='badge' style='background-color : #a8cf45; color : #fff'>" . $row["lot_status"] . "</strong></span></td>";

                                            echo "<td>";
                                            // Check if lot_sg_id exists in lot_gcs table
                                            $lot_sg_id = $row["lot_sg_id"];

                                            $check_query = "SELECT * FROM lot_gcs WHERE lot_sg_id = $lot_sg_id";
                                            $check_result = mysqli_query($conn, $check_query);
                                            if (mysqli_num_rows($check_result) > 0) {
                                                // If lot_sg_id exists in lot_gcs table, disable pencil icon
                                                echo "<a class='btn btn-info btn-sm rounded-pill move-for-growing' 
                                                data-toggle='modal' 
                                                data-target='#infoModal' 
                                                title='This lot is already moved for growing and caring'>
                                                    <i class='fa-solid fa-arrow-right fs-18'></i>
                                              </a>";
                                            } else {
                                                // If lot_sg_id doesn't exist in lot_gcs table, enable pencil icon
                                                echo "<a class='btn btn-demand btn-sm rounded-pill move-for-growing' title='Take For Growing' data-toggle='modal' data-target='#move_for_growing' data-id-for-moving='" . $row['lot_sg_id'] . "' data-toggle='tooltip' data-placement='top'>
                                                        <i class='fa-solid fa-arrow-right fs-18'></i>
                                                    </a>";
                                            }
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td class='text-center' colspan='10'>No Record found</td></tr>";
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

<?php require('models/supervisor_gcs/germinated/move_for_growing_modal.php') ?>
<?php require('models/supervisor_gcs/germinated/info_modal.php') ?>

<?php require('includes/footer.php'); ?>
<!-- <script src="ajax/update_status.js"></script> -->
<script src="ajax/supervisor_gcs/save_lot_gcs.js"></script>
<!-- /.content-wrapper -->


<!-- fetch Lot Detail For Moving to growing Purpose Started  -->
<!-- Script to format the date before form submission -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Get the input element for sowing_date
        var sowingDateInput = document.getElementById('sowing_date');

        // Add event listener to the form submission
        document.querySelector('form').addEventListener('submit', function() {
            // Get the value of sowing_date
            var sowingDateValue = sowingDateInput.value;

            // Check if the sowing date value is not empty
            if (sowingDateValue) {
                // Split the date value by '-' to extract year, month, and day
                var parts = sowingDateValue.split('-');

                // Rearrange the parts to form YYYYMMDD format
                var formattedDate = parts[0] + parts[1] + parts[2];

                // Set the formatted date to the hidden input field
                document.getElementById('formatted_sowing_date').value = formattedDate;
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Click event for the move for growing button

        $('body').on('click', '.move-for-growing', function(e) {
            console.log('move-for-growing');
            // Get the data-id-for-moving attribute value
            var lotSgId = $(this).data('id-for-moving');
            console.log('lotSgId', lotSgId);
            // Make AJAX call to 1fetch data based on lot_sg_id
            $.ajax({
                url: 'actions/supervisor_gcs/germinated/fetch_lot_sg_data.php', // URL to your PHP script for fetching data
                type: 'POST',
                data: {
                    lot_sg_id: lotSgId
                },
                dataType: 'json',
                success: function(response) {
                    // Handle success response and populate modal or perform other actions
                    console.log(response);
                    // Example: Populate modal fields with fetched data
                    $('#tray_size').val(response.tray_name);
                    $('#tray_qty').val(response.tray_quantity_requested);
                    $('#tray_size_for_display').val(response.tray_name);
                    $('#tray_qty_for_display').val(response.tray_quantity_requested);
                    $('#sowing_date').val(response.sowing_date);
                    $('#item_id').val(response.item_id);
                    $('#lot_sg_id').val(response.lot_sg_id);
                    $('#lot_no_for_display').val(response.lot_no);
                    $('#lot_no').val(response.lot_no);
                    $('#item_name').val(response.item_name);
                    $('#item_name_for_display').val(response.item_name);
                    $('#order_id').val(response.order_id);
                    // etc.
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
<!-- fetch Lot Detail For Moving to growing Purpose Ended  -->

<!-- Display Select2 Dropdown Started  -->
<script>
    $(document).ready(function() {
        $('#transfered_to_shed').select2({
            placeholder: "Select Unit",
        });
        $('#lot_status').select2({
            placeholder: "Select status",
        });
        $('#bed').select2({
            placeholder: "Select Section",
        });
        $('#worker_name').select2({
            placeholder: "Select Section",
            allowClear: true, // Optional: to allow clearing the selection
            dropdownParent: $('#move_for_growing'), // Ensure dropdown appears inside modal
        });
        $('#bed_no').select2({
            placeholder: "Select Bed No",
            // width: '100%',
            // dropdownAutoWidth: true,
            // minimumInputLength: 1 // Set minimumInputLength to enable search input
        });
    });
</script>
<!-- Display Select2 Dropdown Ended  -->
<!-- Display Bed Number Depend On Shade Number Started  -->
<script>
    $(document).ready(function() {

        $('#bed').prop('disabled', true);
        $('#bed_no').prop('disabled', true);
        // Define bed numbers for all units
        var bedSectionsOfAllUnits = {
            "Unit 1": ["A"], //["A", "B", "C", "D"],
            "Unit 2": ["B"], //["E", "F", "Open Bed"],
            "Unit 3": ["C"] //["G", "H", "I", "J", "K", "L", "M"]
        };
        var bedNumbersOfAllSections = {
            "A": ["A1", "A2", "A3", "A4", "A5", "A6", "A7", "A8", "A9", "A10",
                "A11", "A12", "A13", "A14", "A15", "A16", "A17", "A18", "A19", "A20",
                "A21", "A22", "A23", "A24", "A25", "A26", "A27", "A28", "A29", "A30",
                "A31", "A32", "A33", "A34", "A35", "A36", "A37", "A38", "A39", "A40",
                "A41", "A42", "A43", "A44", "A45", "A46", "A47", "A48", "A49", "A50",
                "A51", "A52", "A53", "A54", "A55", "A56", "A57", "A58", "A59", "A60",
                "A61", "A62", "A63", "A64", "A65", "A66", "A67", "A68", "A69", "A70",
                "A71", "A72", "A73", "A74", "A75", "A76", "A77", "A78", "A79", "A80",
                "A81", "A82", "A83", "A84", "A85", "A86", "A87", "A88", "A89"
            ],
            "B": ["B1", "B2", "B3", "B4", "B5", "B6", "B7", "B8", "B9", "B10",
                "B11", "B12", "B13", "B14", "B15", "B16", "B17", "B18", "B19", "B20",
                "B21", "B22", "B23", "B24", "B25", "B26", "B27", "B28", "B29", "B30",
                "B31", "B32", "B33", "B34", "B35", "B36", "B37", "B38", "B39"
            ],
            "C": ["C1", "C2", "C3", "C4", "C5", "C6", "C7", "C8", "C9", "C10",
                "C11", "C12", "C13", "C14", "C15", "C16", "C17", "C18", "C19", "C20",
                "C21", "C22", "C23", "C24", "C25", "C26", "C27", "C28", "C29", "C30",
                "C31", "C32", "C33", "C34", "C35", "C36", "C37", "C38", "C39", "C40",
                "C41", "C42", "C43", "C44", "C45", "C46", "C47", "C48", "C49", "C50",
                "C51", "C52", "C53", "C54", "C55", "C56", "C57", "C58", "C59", "C60",
                "C61", "C62", "C63", "C64", "C65", "C66", "C67", "C68", "C69", "C70",
                "C71", "C72", "C73", "C74", "C75", "C76", "C77", "C78", "C79", "C80",
                "C81", "C82", "C83", "C84", "C85", "C86", "C87", "C88", "C89", "C90"
            ],
        };

        // Function to populate bed select options based on selected unit
        function populateSectionOptions(unit) {
            $('#bed').prop('disabled', false);
            $('#bed_no').empty();
            var bedOptions = bedSectionsOfAllUnits[unit];

            var bedSelect = $('#bed').append($('<option>Select Section</option>'));
            bedSelect.empty(); // Clear existing options
            $('#bed').append('<option>', true);
            // Add new bed options
            $.each(bedOptions, function(index, bed) {
                bedSelect.append($('<option></option>').attr('value', bed).text(bed));
            });
        }

        // Event listener for change in transfered_to_shed select
        $('#transfered_to_shed').change(function() {
            var selectedUnit = $(this).val();
            console.log('selectedUnit', selectedUnit);
            if (selectedUnit) {
                populateSectionOptions(selectedUnit);
            } else {
                // If no unit selected, clear bed options
                $('#bed').prop('disabled', true);
                $('#bed').empty();
            }
        });

        $('#bed').change(function() {
            var selectedSection = $(this).val();
            if (selectedSection) {
                populateBedOptions(selectedSection);
            } else {
                // If no unit selected, clear bed options
                $('#bed_no').empty();
            }
        });

        // Function to populate bed select options based on selected unit
        function populateBedOptions(section) {
            $('#bed_no').prop('disabled', false);

            var bedNumberOptions = bedNumbersOfAllSections[section];

            var bedSelect = $('#bed_no').append($('<option>Select Bed Number</option>'));
            bedSelect.empty(); // Clear existing options
            $('#bed_no').append('<option>', true);
            // Add new bed options
            $.each(bedNumberOptions, function(index, bed) {
                bedSelect.append($('<option></option>').attr('value', bed).text(bed));
            });
        }

    });
</script>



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
<script>
    var bedDetails = []; // Global array to store bed details (unit, bed name, and quantity moved)

    function addRowForBed() {
        // Get the selected bed value
        document.getElementById('bed_table').style.visibility = 'visible';
        var bedSelect = document.getElementById('bed_no');
        var selectedBed = bedSelect.options[bedSelect.selectedIndex].text;
        var unitSelect = document.getElementById('transfered_to_shed');
        var selectedUnit = unitSelect.options[unitSelect.selectedIndex].text;

        // Get the input value for quantity moved on bed
        var qtyMovedOnBed = document.getElementById('qty_moved_on_bed').value.trim();

        // Reset the bed_no input field
        // Disable the bed select input field
        // Ensure both bed and quantity moved on bed are not empty
        if (selectedBed !== "" && qtyMovedOnBed !== "") {

            // Calculate total quantity moved on beds
            var totalQtyOnBeds = bedDetails.reduce((total, bed) => total + parseInt(bed.qtyMoved), 0) + parseInt(qtyMovedOnBed);

            // Get the tray_qty
            var trayQty = parseInt(document.getElementById('tray_qty').value);

            // Check if adding the current quantity exceeds tray_qty
            if (totalQtyOnBeds > trayQty) {
                // Display SweetAlert alert
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning!',
                    text: 'Total quantity moved on beds exceeds tray quantity.'
                });
                return;
            }

            // Add bed details to the array
            bedDetails.push({
                unitName: selectedUnit,
                bedName: selectedBed,
                qtyMoved: qtyMovedOnBed
            });

            console.log('bedDetails', bedDetails); // Console log the array
            updateBedTable(); // Update the bed table

            // Clear the input fields
            document.getElementById('qty_moved_on_bed').value = "";

        } else {
            // Display SweetAlert alert
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Please select a bed and enter the quantity moved on bed.'
            });
        }
    }

    function updateBedTable() {
        var tbody = document.getElementById('bedtableBody');
        tbody.innerHTML = ''; // Clear existing table rows

        // Populate table with bed details from the array
        bedDetails.forEach(function(bed, index) {
            var newRow = document.createElement('tr');
            newRow.innerHTML = `
            <td>${index + 1}.</td>
            <td>${bed.unitName}</td>
            <td>${bed.bedName}</td>
            <td>${bed.qtyMoved}</td>
            <td><button class="btn btn-danger btn-sm float-right" onclick="removeRowForBedTable(${index})">Remove</button></td>
        `;
            tbody.appendChild(newRow);
        });

        // Calculate the total quantity and update the tfoot
        var totalQuantity = bedDetails.reduce((total, bed) => total + parseInt(bed.qtyMoved), 0);
        document.getElementById('totalQuantity').textContent = totalQuantity;
    }

    function removeRowForBedTable(index) {
        bedDetails.splice(index, 1); // Remove bed detail from the array
        updateBedTable(); // Update the bed table
    }
</script>

<!-- Add Qty On Bed Functionality HEre Ended  -->