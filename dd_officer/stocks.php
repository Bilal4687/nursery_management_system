
<?php
$current_page = "Stocks";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');

$sid = $_SESSION['user_id'];

$results = [];



$sql = "SELECT lsg.sowing_date, lsg.lot_no, ls.sorting_id, ls.expired_date, ls.disposal_status, ls.lot_gcs_id, ls.date_sorted AS `Ready_To_Dispatched_Date`, im2.item_name AS `Variety_Name`,
gcsm.qty as sowed_tray, SUM(ls.quality_a) AS `Total_Quality_A_trays`, ls.lot_status AS `Lot_Status`, ls.tray_size, lsg.tray_item_id, im.variation_id, iv.variation_value as variation_value , lg.lot_stored_in_shed , im.category_id, ic.category_name as Category_Name
FROM lot_sorting ls 
JOIN lot_gcs lg ON ls.lot_gcs_id = lg.lot_gcs_id
JOIN lot_sg lsg ON lg.lot_sg_id = lsg.lot_sg_id
JOIN items_master im ON lsg.tray_item_id = im.item_id 
JOIN items_variations iv ON im.variation_id = iv.variation_id
JOIN items_master im2 ON lg.item_id = im2.item_id 
JOIN items_categories ic ON im2.category_id = ic.category_id
JOIN lot_gcs__mapping gcsm ON lg.lot_gcs_id = gcsm.lot_gcs_id
WHERE ls.lot_status = 'Ready To Dispatch' AND ls.avail = 'Yes' AND ls.quality_a > 0 
GROUP BY ls.lot_gcs_id, ls.date_sorted, lsg.item_name, ls.lot_status ORDER BY ls.date_sorted";


// Execute the query
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if ($result) {
    $results = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
} else {
    echo "Error: " . mysqli_error($conn);
}

function get_badge_class($status)
{
    switch ($status) {
        case 'Demand Pending':
            return 'badge-warning';
        case 'Demand Approved':
            return 'badge-success';
        case 'Rejected':
            return 'badge-danger';
        case 'Return Pending':
            return 'badge-secondary';
        case 'Return Approved':
            return 'badge-dark';
        default:
            return 'badge-ankur-green';
    }
}
?>
<style>
    .badge-ankur-green {
        background-color: #a8cf45;
        color: #fff;
    }

    .btn-demand {
        background: #ffaa08;
    }

    .btn-demand:hover {
        background: #d0f969;
    }

    /* Define the blinking effect */
    /* @keyframes blink {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    /* Apply the blinking effect to the urgent quantity */
    /* .urgent-quantity {
        animation: blink 2s infinite;
        /* Blinking animation */
    /* text-align: center;
    } */

    .tooltip-inner {
        color: #000;
        /* Text color */
    }

    .tooltip-arrow {
        border-top-color: #000;
        /* Arrow color to match the tooltip background */
    }


    /* .custom-tooltip {
        position: relative; */
    /* cursor: pointer; */
    /* Optional: Change cursor to indicate interactivity */
    /* } */

    /* .custom-tooltip::after {
        content: attr(data-tooltip);
        position: absolute;
        top: 40%;
        left: 60%;
        transform: translateX(-50%);
        padding: 2px;
        background-color: rgb(168 207 69);
        color: #fff;
        border-radius: 5px;
        white-space: nowrap;
        opacity: 0;
        transition: opacity 0.3s ease;
    } */

    /* .custom-tooltip:hover::after {
        opacity: 1;
    } */

    /* Custom tooltip styles */
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Stocks</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Stocks</li>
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
                        <div class="card-body table-responsive">
                            <table id="StockTable" class="table">
                                <!-- <table id="stockTable" class="table table-sm table-bordered table-hover table-striped"> -->
                                <thead>
                                    <tr>
                                        <!-- <th>id</th> -->
                                        <th>Sr no</th>
                                        <th>Variety Name</th>
                                        <th>Location</th>
                                        <th>Tray Size</th>
                                        <th style="display: none;">#</th>
                                        <th>Total Tray</th>
                                        <th>Total Quality A - Trays (Plants Approx.)</th>
                                        <th>lot no</th>
                                        <th>Sowing Date</th>
                                        <th>Ready to Dispatch Date</th>
                                        <th>Lot Status</th>
                                        <th>Action</th>
                                        <th>Location</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $variety_expiry_days = [
                                        'Marigold' => 10,
                                        'Chilli' => 15,
                                        'Watermelon' => 10,
                                        'Broccoli' => 10,
                                        'Cabbage' => 10,
                                        'Capsicum' => 10,
                                        'Cucumber' => 10,
                                        'Drum Stick' => 30,
                                        'Muskmelon' => 10,
                                        'Daisy' => 10,
                                        'Tomato' => 10,
                                        'Cauliflower' => 10,
                                        'Brinjal' => 10,
                                        'Bitter Gourd' => 10,
                                        'Papya' => 30
                                    ];

                                    $sr_no = 1;
                                    $total_quality_a = 0; // Initialize total counter
                                    if ($result) {
                                        foreach ($results as $row) {

                                            // Accumulate the total Quality A trays
                                            $total_quality_a += $row["Total_Quality_A_trays"]; // Add current row's Quality A trays to the total
                                            $lot_no = $row['lot_no'];

                                            $ready_to_sorting_date = date('d-M-Y', strtotime($row['Ready_To_Dispatched_Date']));
                                            $sowing_date = date('d-M-Y', strtotime($row['sowing_date']));
                                            $variety_name = $row['Category_Name'];
                                            $variety_name_actuall = $row['Variety_Name'];

                                            // Get the expiration days for the current variety
                                            $expiry_days = $variety_expiry_days[$variety_name] ?? 0;

                                            // Calculate the expiry date based on the ready to dispatch date
                                            $expiry_date = date('Y-m-d', strtotime($row['Ready_To_Dispatched_Date'] . " + $expiry_days days"));

                                            $current_date = date('Y-m-d');
                                            // Calculate the days left for expiration
                                            $days_left = (strtotime($expiry_date) - strtotime($current_date)) / (60 * 60 * 24);

                                            // Badge color logic based on days left
                                            if ($days_left >= 6 && $days_left <= 10) {
                                                $badge_class = 'badge-primary';
                                            } elseif ($days_left >= 3 && $days_left <= 5) {
                                                $badge_class = 'badge-warning';
                                            } elseif ($days_left <= 2) {
                                                $badge_class = 'badge-danger';
                                            } else {
                                                $badge_class = ($days_left <= 0) ? 'badge-danger' : 'badge-default';
                                            }

                                            // Automatically update the status to 'Expired' if days_left is 0 or less
                                            // if ($days_left <= 0 && $row['Lot_Status'] == 'Ready To Dispatch') {
                                            //     $lot_gcs_id = $row['lot_gcs_id'];
                                            //     $date_sorted = $row['Ready_To_Dispatched_Date'];

                                            //     // Update the status in the database to 'Expired'
                                            //     $update_sql = "UPDATE lot_sorting SET lot_status = 'Expired', expired_date = NOW()
                                            //                     WHERE lot_gcs_id = '$lot_gcs_id' 
                                            //                     AND date_sorted = '$date_sorted' 
                                            //                     AND quality_a > 0 
                                            //                     AND lot_status = 'Ready To Dispatch'";
                                            //     mysqli_query($conn, $update_sql);

                                            //     // Set the status to 'Expired' for display purposes
                                            //     $row['Lot_Status'] = 'Expired';
                                            // }

                                            // Display the badge text
                                            // $days_left_badge = ($days_left > 0 && $days_left <= 10) ? "Expire in $days_left days" : "";

                                            $getBedNames = "SELECT * FROM `lot_gcs__beds` WHERE `lot_gcs_id` = {$row['lot_gcs_id']}";
                                            $result_getBedNames = mysqli_query($conn, $getBedNames);
                                            $bedname = []; // Use an array to store bed numbers

                                            if ($result_getBedNames) {
                                                while ($row_getBedNames = $result_getBedNames->fetch_assoc()) {
                                                    $bedname[] = $row_getBedNames['bed_no']; // Add bed numbers to the array
                                                }
                                            }

                                            // Format the bedname string based on the number of records
                                            if (count($bedname) > 1) {
                                                // If more than one record, join with ' - '
                                                $bedname = implode(' - ', $bedname);
                                            } elseif (count($bedname) === 1) {
                                                // If only one record, just get the first element
                                                $bedname = $bedname[0];
                                            } else {
                                                $bedname = ''; // No beds found
                                            }

                                    ?>
                                            <tr>
                                                <!-- <td><?php echo $row["sorting_id"]; ?></td> -->
                                                <td><?php echo $sr_no; ?></td>
                                                <td><?php echo $variety_name_actuall; ?></td>
                                                <td class="custom-tooltip" data-tooltip="<?= $bedname ?>"><?= $row['lot_stored_in_shed'] ?></td>
                                                <td><?php echo $row['tray_size']; ?></td>
                                                <td style="display: none;"><?php echo $row["Total_Quality_A_trays"]; ?></td>
                                                <td><?php echo $row['sowed_tray']; ?></td>
                                                <td>
                                                    <b><?php echo $row["Total_Quality_A_trays"]; ?> - Trays (<?php echo $row["Total_Quality_A_trays"] * $row['variation_value'] . " Plants approx."; ?>)</b>
                                                    <!-- <strong><span class="urgent-quantity badge <?php echo $badge_class; ?>"><?php echo $days_left_badge; ?></span></strong> -->
                                                </td>
                                                <td><?php echo $lot_no; ?></td>
                                                <td><?php echo $sowing_date; ?></td>
                                                <td><?php echo $ready_to_sorting_date; ?></td>
                                                <td><strong><span class="badge <?php echo get_badge_class($row["Lot_Status"]); ?>"><?php echo $row["Lot_Status"]; ?></span></strong></td>
                                                <td>


                                                    <!-- Dropdown for Action -->
                                                    <select class="form-control form-control-sm action-dropdown w-75" data-initial-status="<?= $row['disposal_status']; ?>" data-lot-v-name="<?php echo $row['Variety_Name']; ?>" data-lot-qualitya-tray="<?= $row['Total_Quality_A_trays']; ?>" data-lot-gcs-id="<?php echo $row['lot_gcs_id']; ?>" data-date_sorted="<?php echo $row['Ready_To_Dispatched_Date']; ?>">
                                                        <option value="Pending"
                                                            <?php
                                                            // If disposal_status is 'Disposed', disable the 'Pending' option
                                                            echo isset($row['disposal_status']) && $row['disposal_status'] == 'Disposed' ? 'disabled' : (isset($row['disposal_status']) && $row['disposal_status'] == 'Pending' ? 'selected' : '');
                                                            ?>>
                                                            Pending
                                                        </option>
                                                        <option value="Disposed"
                                                            <?php echo isset($row['disposal_status']) && $row['disposal_status'] == 'Disposed' ? 'selected' : ''; ?>>
                                                            Expired
                                                        </option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <button style="border: none;" title="See Location" class="order_details rounded-pill" data-toggle="modal" data-target="#locationModal" data-gcs-id="<?php echo $row['lot_gcs_id']; ?>">
                                                        <i class="fa fa-location-dot fs-18"></i>
                                                    </button>
                                                </td>

                                            </tr>
                                    <?php
                                            $sr_no++;
                                        }
                                    } else {
                                        echo '<tr><td colspan="8">No Data Available</td></tr>';
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td colspan="2"><strong>Total:</strong></td>
                                        <td id="totalQualityA">0</td>
                                        <td colspan="3"></td>
                                    </tr>
                                </tfoot>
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

<!-- Modal -->
<!-- Modal -->
<!-- <div class="modal fade bd-example-modal-xl" id="viewLotsModal" tabindex="-1" role="dialog" aria-labelledby="viewLotsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewLotsModalLabel">Lots Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Unit</th>
                                            <th>Lot No</th>
                                            <th>Variety</th>
                                            <th>Tray Size</th>
                                            <th>Qty</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                         Data will be appended here -->
<!-- </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div> -->

<div class="modal fade bd-example-modal-lg location_details_modal" id="locationModal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <!-- Modal Close Button -->
                <button type="button" style="visibility: hidden;" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="modal-body">



                    </div>
                    <div class="modal-footer justify-content-center">
                        <a href="stocks.php" class="btn btn-secondary curve-card">Close</a>

                        <!-- <a href="#" rel="noopener" target="_blank" class=" curve-card btn btn-default generate_invoice"><i class="fas fa-print"></i> Print</a> -->

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="disposalModal" tabindex="-1" aria-labelledby="disposalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="disposalModalLabel">Expiry Detail</h5>
                <button type="button" class="close" data-dismiss="modal" onclick="resetDropdown()" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="disposalForm">
                    <input type="hidden" id="lotGcsId" name="lot_gcs_id">
                    <input type="hidden" id="dateSorted" name="date_sorted">
                    <label for="lotVarietyName">Variety Name:</label>
                    <input type="text" id="lotVarietyName" name="lotVarietyName" class="form-control" value="" disabled>
                    <label for="lotQualityAQty">Total Quality A Tray:</label>
                    <input type="number" id="lotQualityAQty" name="lotQualityAQty" class="form-control" value="" disabled>
                    <label for="expiredTrayQty">Enter Expired Tray Qty:</label>
                    <input type="number" id="expiredTrayQty" class="form-control" name="expiredTrayQty" placeholder="Enter expired qty" required>


                    <div class="mb-3">
                        <label for="disposalNote" class="form-label">Expiry Note</label>
                        <textarea class="form-control" id="disposalNote" name="disposal_note" rows="3" required></textarea>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal" onclick="resetDropdown()">Close</button>
                        <button type="submit" class="btn curve-card" style="background-color: #a8cf45;">Save changes</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php require('includes/footer.php'); ?>

<script>
    // Event handler for when the modal is shown
    $('#locationModal').on('show.bs.modal', function(event) {
        // Extract the order_id from the button that triggered the modal
        var button = $(event.relatedTarget);
        var gcs_id = button.data('gcs-id');

        // AJAX request to fetch order details dynamically
        $.ajax({
            url: 'actions/stock/get_location_details.php', // PHP script to fetch order details
            type: 'GET',
            data: {
                gcs_id: gcs_id
            }, // Send order_id as data
            success: function(response) {
                // Display the order details inside the modal body
                $('.modal-body').html(response);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
</script>

<script>
    var table = $('#StockTable').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": false,
        "order": [
            [0, "desc"]
        ],
        "pageLength": 100,
        "footerCallback": function(row, data, start, end, display) {
            var api = this.api();

            // Remove formatting to get integer data for summation
            var intVal = function(i) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '') * 1 :
                    typeof i === 'number' ?
                    i : 0;
            };

            // Calculate total trays for the current page
            var totalTrays = api
                .column(4, {
                    page: 'current'
                }) // Assuming the Quantity column is the 5th column (index 4)
                .data()
                .reduce(function(a, b) {
                    return intVal(a) + intVal(b);
                }, 0);

            // Update the footer and the top "Total Trays" display
            $('#totalQualityA').html('<strong>' + totalTrays + '</strong>');
            // $('#totalTraysTopValue').html(totalTrays);
        }
    });

    // Trigger footerCallback on initial load
    table.draw();
</script>
<script>
    $(document).ready(function() {
        // Handle dropdown change
        var currentDropdown; // To track the current dropdown that opened the modal

        // Handle dropdown change

        $('body').on('change', '.action-dropdown', function(e) {

            var action = $(this).val();
            console.log('action', action);

            var initialStatusValue = $(this).data('initial-status'); // Store the initial value
            var lotVarietyName = $(this).data('lot-v-name'); // Store the initial value
            var lotQualityAQty = $(this).data('lot-qualitya-tray');
            console.log('lotQualityAQty', lotQualityAQty);

            var lot_gcs_id = $(this).data('lot-gcs-id');

            console.log('lot_gcs_id', lot_gcs_id);

            var date_sorted = $(this).data('date_sorted');

            if (action == 'Disposed') {
                currentDropdown = $(this); // Store the current dropdown

                // Show modal
                $('#disposalModal').modal('show');

                // Set form data
                $('#lotGcsId').val(lot_gcs_id);
                $('#lotVarietyName').val(lotVarietyName);
                $('#lotQualityAQty').val(lotQualityAQty);
                $('#dateSorted').val(date_sorted);
            }
        });

        // Function to reset the dropdown to its initial value
        window.resetDropdown = function() {
            console.log('currentDropdown', currentDropdown);

            if (currentDropdown) {
                var initialStatusValue = currentDropdown.data('initial-status'); // Get the initial value from data attribute
                currentDropdown.val(initialStatusValue); // Reset the dropdown to the initial value
            }
        };


        // Initialize jQuery Validation
        $('#disposalForm').validate({
            rules: {
                disposal_note: {
                    required: true
                },
                expiredTrayQty: {
                    required: true
                }
            },
            messages: {
                disposal_note: {
                    required: "Please provide a disposal note."
                },
                expiredTrayQty: {
                    required: "Please provide a expired qty."
                }
            },
            errorClass: "is-invalid",
            validClass: "is-valid",
            errorElement: "div",
            errorPlacement: function(error, element) {
                error.addClass("invalid-feedback").insertAfter(element);
            },
            highlight: function(element) {
                $(element).addClass("is-invalid").removeClass("is-valid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid").addClass("is-valid");
            },
            submitHandler: function(form) {
                // Handle Disposal Note form submission
                var lot_gcs_id = $('#lotGcsId').val();
                var dateSorted = $('#dateSorted').val();
                var disposalNote = $('#disposalNote').val();
                var expiredTrayQty = $('#expiredTrayQty').val();


                // AJAX request to save Disposal Note
                $.ajax({
                    url: 'actions/expired/save_disposal_note.php',
                    type: 'POST',
                    data: {
                        lot_gcs_id: lot_gcs_id,
                        dateSorted: dateSorted,
                        disposalNote: disposalNote,
                        expiredTrayQty: expiredTrayQty
                    },
                    success: function(response) {
                        if (response.includes("success")) {
                            Swal.fire({
                                icon: "success",
                                title: "Success",
                                text: "Disposal note saved successfully!",
                                confirmButtonText: "OK"
                            }).then(() => {
                                $('#disposalModal').modal('hide');
                                location.reload(); // Reload the page to update the table
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: response, // Show error message returned from server
                                confirmButtonText: "OK"
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "An unexpected error occurred. Please try again.",
                            confirmButtonText: "OK"
                        });
                    }
                });
            }
        });


    });
</script>