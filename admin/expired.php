<?php
$current_page = "Expired";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');

$sid = $_SESSION['user_id'];

$results = [];



$sql = "SELECT el.id, el.status, el.sorting_id as sorting_id, el.expired_qty, el.expired_date, el.expired_qty, ls.lot_gcs_id, ls.date_sorted AS `Ready_To_Dispatched_Date`, im2.item_name AS `Variety_Name`, 
		ls.tray_size, lsg.tray_item_id, 
        im.variation_id, iv.variation_value as variation_value , lg.lot_stored_in_shed , im.category_id, 
        ic.category_name as Category_Name, ls.updated_at, ls.disposal_note, ls.disposal_status, lsg.sowing_date
FROM `expired_lots` el 
LEFT JOIN lot_sorting ls ON el.sorting_id = ls.sorting_id
        JOIN lot_gcs lg ON ls.lot_gcs_id = lg.lot_gcs_id
        JOIN lot_sg lsg ON lg.lot_sg_id = lsg.lot_sg_id
        JOIN items_master im ON lsg.tray_item_id = im.item_id 
        JOIN items_variations iv ON im.variation_id = iv.variation_id
        JOIN items_master im2 ON lg.item_id = im2.item_id 
        JOIN items_categories ic ON im2.category_id = ic.category_id";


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
    @keyframes blink {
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
        animation: blink 2s infinite; */
    /* Blinking animation */
    /* text-align: center;
    } */
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Expired</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Expired</li>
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
                            <table id="example1" class="table">
                                <!-- <table id="stockTable" class="table table-sm table-bordered table-hover table-striped"> -->
                                <thead>
                                    <tr>
                                        <th>Sr no</th>
                                        <!-- <th>ID</th> -->
                                        <th>Variety Name</th>

                                        <th>Sowing Date</th>
                                        <th>Expiry Date</th>
                                        <th>Expiry Qty</th>
                                        <!-- <th>Total Quality A - Trays (Plants Approx.)</th> -->
                                        <th>Status</th>
                                        <!-- <th>Expired Since</th> -->
                                        <!-- <th>Action</th> -->
                                        <th>Variety Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr_no = 1;
                                    $current_date = date('Y-m-d');

                                    if ($results) {
                                        foreach ($results as $row) {
                                            $variety_name = $row['Variety_Name'];
                                            $ready_to_sorting_date = date('d-M-Y', strtotime($row['Ready_To_Dispatched_Date']));
                                            $updated_at = date('Y-m-d', strtotime($row['expired_date']));

                                            // Calculate "Expired Since" days
                                            $expired_since = (strtotime($current_date) - strtotime($updated_at)) / (60 * 60 * 24);

                                            // // If the status is 'Disposed', keep the count fixed
                                            // if ($row['disposal_status'] == 'Disposed') {
                                            //     // Use the disposal note date to determine days since expired
                                            //     $disposal_date = date('Y-m-d', strtotime($row['disposal_note']));
                                            //     $expired_since = (strtotime($disposal_date) - strtotime($updated_at)) / (60 * 60 * 24);
                                            // }


                                            // Determine badge class and message based on the number of expired days
                                            if ($expired_since == 0) {
                                                $badge_class = 'badge-success';
                                                $expired_text = 'Expired Today';
                                            } elseif ($expired_since >= 1 && $expired_since <= 5) {
                                                $badge_class = 'badge-primary';
                                                $expired_text = "Expired since $expired_since day";
                                            } elseif ($expired_since >= 6 && $expired_since <= 8) {
                                                $badge_class = 'badge-warning';
                                                $expired_text = "Expired since $expired_since day";
                                            } elseif ($expired_since > 9) {
                                                $badge_class = 'badge-danger';
                                                $expired_text = "Expired since $expired_since day";
                                            }
                                    ?>
                                            <tr>
                                                <td><?php echo $sr_no; ?></td>
                                                <!-- <td><?php echo $row['lot_gcs_id']; ?></td> -->
                                                <td><?php echo $variety_name; ?></td>
                                                <!-- <td><?php echo $row['lot_stored_in_shed']; ?></td> -->

                                                <td>
                                                    <?php
                                                    // Convert the sowing_date to a DateTime object
                                                    $sowingDate = new DateTime($row['sowing_date']);
                                                    // Format the date as desired
                                                    echo $sowingDate->format('M-d-Y'); // Outputs like 'Sep-10-2024'
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    // Convert the sowing_date to a DateTime object
                                                    $expiredDate = new DateTime($row['expired_date']);
                                                    // Format the date as desired
                                                    echo $expiredDate->format('M-d-Y'); // Outputs like 'Sep-10-2024'
                                                    ?>
                                                </td>
                                                <td><?php echo $row['expired_qty']; ?></td>
                                                <td><strong><span class="badge badge-danger"><?php echo $row["status"]; ?></span></strong></td>
                                                <!-- <td>
                                                    <span class=""><?php echo $expired_text; ?></span>
                                                    

                                                </td> -->
                                                <!-- <td>
                                                    <select class="form-control form-control-sm action-dropdown w-75" data-initial-status="<?= $row['disposal_status'] ?>" data-lot-gcs-id="<?php echo $row['lot_gcs_id']; ?>" data-date_sorted="<?php echo $row['Ready_To_Dispatched_Date']; ?>">
                                                        <option value="Pending"
                                                            <?php
                                                            echo isset($row['disposal_status']) && $row['disposal_status'] == 'Disposed' ? 'disabled' : (isset($row['disposal_status']) && $row['disposal_status'] == 'Pending' ? 'selected' : '');
                                                            ?>>
                                                            Pending
                                                        </option>
                                                        <option value="Disposed"
                                                            <?php echo isset($row['disposal_status']) && $row['disposal_status'] == 'Disposed' ? 'selected' : ''; ?>>
                                                            Disposed
                                                        </option>
                                                    </select>
                                                </td> -->
                                                <td>
                                                    <button class="order_details btn btn-sm btn-primary rounded-pill" data-toggle="modal" data-target="#varietyModal" data-stock-id="<?php echo $row['id']; ?>"><i class="fa fa-eye fs-18"></i></button>
                                                </td>


                                            </tr>
                                    <?php
                                            $sr_no++;
                                        }
                                    } else {
                                        echo '<tr><td colspan="5">No Data Available</td></tr>';
                                    }
                                    ?>
                                </tbody>
                                <!-- <tfoot>
                                    <tr>
                                        <td colspan="3"><strong>Total Trays</strong></td>
                                        <td colspan="5" id="totalTrays"><strong></strong></td>
                                    </tr>
                                </tfoot> -->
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
<!-- Bootstrap Modal for Disposal Note -->
<!-- Bootstrap Modal -->
<div class="modal fade" id="disposalModal" tabindex="-1" aria-labelledby="disposalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="disposalModalLabel">Disposal Note</h5>
                <button type="button" class="close" data-dismiss="modal" onclick="resetDropdown()" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="disposalForm">
                    <input type="hidden" id="lotGcsId" name="lot_gcs_id">
                    <input type="hidden" id="dateSorted" name="date_sorted">
                    <div class="mb-3">
                        <label for="disposalNote" class="form-label">Disposal Note</label>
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

<!-- Bootstrap Modal -->
<div class="modal fade bd-example-modal-lg variety_details_modal" id="varietyModal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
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
                        <a href="expired.php" class="btn btn-secondary curve-card">Close</a>
                        <!-- <a href="#" rel="noopener" target="_blank" class=" curve-card btn btn-default generate_invoice"><i class="fas fa-print"></i> Print</a> -->

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>





<?php require('includes/footer.php'); ?>

<script>
    $(document).ready(function() {
        // Handle dropdown change
        var currentDropdown; // To track the current dropdown that opened the modal

        // Handle dropdown change

        $('body').on('change', '.action-dropdown', function(e) {

            var action = $(this).val();
            console.log('action', action);

            var initialStatusValue = $(this).data('initial-status'); // Store the initial value
            console.log('Initial Status', initialStatusValue);

            var lot_gcs_id = $(this).data('lot-gcs-id');
            console.log('lot_gcs_id', lot_gcs_id);

            var date_sorted = $(this).data('date_sorted');

            if (action == 'Disposed') {
                currentDropdown = $(this); // Store the current dropdown

                // Show modal
                $('#disposalModal').modal('show');

                // Set form data
                $('#lotGcsId').val(lot_gcs_id);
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
                }
            },
            messages: {
                disposal_note: {
                    required: "Please provide a disposal note."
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

                // AJAX request to save Disposal Note
                $.ajax({
                    url: 'actions/dd_officer/expired/save_disposal_note.php',
                    type: 'POST',
                    data: {
                        lot_gcs_id: lot_gcs_id,
                        dateSorted: dateSorted,
                        disposalNote: disposalNote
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

        // Event handler for when the modal is shown
        $('#varietyModal').on('show.bs.modal', function(event) {
            // Extract the order_id from the button that triggered the modal
            var button = $(event.relatedTarget);
            var sorting_id = button.data('stock-id');

            // AJAX request to fetch order details dynamically
            $.ajax({
                url: 'actions/dd_officer/expired/get_stock_details.php', // PHP script to fetch order details
                type: 'GET',
                data: {
                    sorting_id: sorting_id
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
    });
</script>