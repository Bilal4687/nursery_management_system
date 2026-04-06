<?php
$current_page = "Supervisor SG Request";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');

$sid = $_SESSION['user_id'];
// Initialize an empty array to store results
$results = [];

// Query to retrieve data from your database
$sql = "SELECT 
rq.request_id, rq.request_for, rq.lot_sg_id, rq.item_id, rq.quantity_requested, rq.item_used, rq.item_remaining, rq.item_returned, rq.request_status, rq.supervisor_user_id, rq.created_at, rq.lot_no, rq.tray_item_id, rq.tray_quantity_requested, rq.return_status, rq.remark,
im.item_name, im.category_id, im2.item_name as tray_name, iv.variation_id, im.quantity_in_stock,
iv.variation_type, iv.variation_value,
ic.category_name AS seed_category_name, ic.parent_category_id AS parent_id,
ic2.category_name AS parent_category_name
FROM 
request rq 
JOIN 
items_master im ON rq.item_id = im.item_id
JOIN 
items_master im2 ON rq.tray_item_id = im2.item_id
JOIN 
items_variations iv ON iv.variation_id = im.variation_id
JOIN 
items_categories ic ON im.category_id = ic.category_id
LEFT JOIN 
items_categories ic2 ON ic.parent_category_id = ic2.category_id
ORDER BY rq.request_id DESC";

// Execute the query
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if ($result) {
    // Fetch associative array of each row and add it to the $results array
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
} else {
    // If the query failed, handle the error (e.g., display an error message)
    echo "Error: " . mysqli_error($conn);
}

function get_badge_class($status)
{
    switch ($status) {
        case 'Demand Pending':
            return 'badge-warning';
        case 'Demand Approved':
            return 'badge-success-custom';
        case 'Rejected':
            return 'badge-danger';
        case 'Return Pending':
            return 'badge-secondary';
        case 'Return Approved':
            return 'badge-dark';
        default:
            return 'badge-light';
    }
}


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
                    <h1 class="m-0">Request</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Request</li>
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
                            <div class="col-md-6">
                    
                </div>
                                <div class="col-md-1">
                                    <button type="button" data-toggle="tooltip" data-placement="top" title="Add New Order" class="btn btn-md add-button  add-project-btn curve-card"><i class="fa fa-plus" aria-hidden="true"></i>
                                        Add New</button>
                                </div>
                            </div>
                        </div> -->
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table" id="example1">
                                <thead>
                                    <tr>
                                        <th>R.Id</th>
                                        <th>Request Date</th>
                                        <th>Request For</th>
                                        <th>Lot No</th>
                                        <th>Variety Name</th>
                                        <!-- <th>Seed Variety</th> -->
                                        <th>Packets Size</th>
                                        <th>Packets Qty</th>
                                        <!-- <th>Production Qty</th> -->
                                        <th>Tray Size</th>
                                        <th>Tray Qty</th>
                                        <!-- <th>Sowing Date</th> -->
                                        <th>Request Status</th>
                                        <!-- <th>Lot Status</th> -->

                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Assume $posts is an array of posts retrieved from the database
                                    // Each post should have a 'created_at' field indicating the time it was inserted
                                    // foreach ($posts as $post) {
                                    //     $timeElapsed = timeElapsed($post['created_at']);
                                    //     echo $post['content'] . ' - ' . $timeElapsed . '<br>';
                                    // }
                                    ?>
                                    <?php
                                    // $sr_no = 1;

                                    // Assuming you have fetched data from the database and stored it in $results array
                                    foreach ($results as $row) {
                                    ?>
                                        <tr>
                                            <td><?php echo "<span class=''>" . $row["request_id"] . "</span> " ?></td>
                                            <td><?php echo date('d-M-Y', strtotime($row["created_at"])) ?></td>
                                            <td><strong class="font-weight-light"><span class="badge <?php echo $row["request_for"] === "Demand" ? 'badge-warning' : 'badge-dark'; ?>"><?php echo $row["request_for"]; ?></span></strong></td>
                                            <td><strong class="badge badge-dark"><?php echo $row["lot_no"]; ?></strong></td>
                                            <td><strong>
                                                    <?php
                                                    $category_id = $row["category_id"];
                                                    $seedquery = "SELECT category_name FROM `items_categories` WHERE category_id = $category_id";
                                                    $seedresult = mysqli_query($conn, $seedquery); // Execute the query
                                                    // Check if the query was successful and fetch the category name
                                                    if ($seedresult && $seedrow = mysqli_fetch_assoc($seedresult)) {
                                                        echo $seedrow['category_name']; // Display the category name
                                                    } else {
                                                        echo "Error fetching category name"; // Display an error message if the query fails
                                                    }
                                                    ?>
                                                </strong>
                                                <strong>
                                                    <?php
                                                    $item_id = $row["item_id"];
                                                    $itemquery = "SELECT item_name FROM `items_master` WHERE item_id = $item_id";
                                                    $itemresult = mysqli_query($conn, $itemquery); // Execute the query
                                                    // Check if the query was successful and fetch the category name
                                                    if ($itemresult && $itemrow = mysqli_fetch_assoc($itemresult)) {
                                                        echo $itemrow['item_name']; // Display the category name
                                                    } else {
                                                        echo "Error fetching category name"; // Display an error message if the query fails
                                                    }
                                                    ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?php
                                                    $variation_id  = $row["variation_id"];
                                                    $itemquery = "SELECT variation_value, variation_type FROM `items_variations` WHERE variation_id  = $variation_id ";
                                                    $itemresult = mysqli_query($conn, $itemquery); // Execute the query
                                                    // Check if the query was successful and fetch the category name
                                                    if ($itemresult && $itemrow = mysqli_fetch_assoc($itemresult)) {
                                                        echo $itemrow['variation_value'] . '' . $itemrow['variation_type']; // Display the category name
                                                    } else {
                                                        echo "Error fetching Packet Size"; // Display an error message if the query fails
                                                    }
                                                    ?>
                                                </strong>
                                            </td>
                                            <td><?php echo $row["quantity_requested"]; ?></td>
                                            <td><?php echo $row["tray_name"]; ?></td>
                                            <td><?php echo $row["tray_quantity_requested"]; ?></td>
                                            <!-- <td><?php echo $row["delivery_date"]; ?></td> -->
                                            <!-- <td><?php echo $row["sowing_date"]; ?></td> -->
                                            <!-- <td><?php echo $row["total_production"]; ?></td> -->

                                            <td><strong><span class="badge <?php echo get_badge_class($row["request_status"]); ?>"><?php echo $row["request_status"]; ?></span></strong>
                                                <p><b><?php echo $row["remark"]; ?></b></p>
                                            </td>
                                            <td>
                                                <!-- This condition now checks:

                                            If either:
                                            $row["request_status"] is "Demand Approved" AND $row["return_status"] is "1", OR
                                            $row["request_status"] is "Return Approved"
                                            AND $row["lot_sg_id"] is NULL. -->
                                                <?php
                                                //                                              if (
                                                //     (($row["request_status"] === "Demand Approved" && $row["return_status"] === "0") ||
                                                //     $row["request_status"] === "Return Approved" ||
                                                //     ($row["request_status"] === "Rejected" && $row["return_status"] === "1" && $row["lot_sg_id"] !== NULL))
                                                // ) : 
                                                ?>
                                                <?php if (($row["request_status"] === "Demand Approved" && $row["return_status"] === "0") && ($row["lot_sg_id"] === NULL)) : ?>
                                                    <a class="btn btn-demand btn-sm rounded-pill" href="demand_to_sowing.php?id=<?php echo $row['request_id']; ?>" data-id="<?php echo $row['request_id']; ?>" data-toggle="tooltip" data-placement="top" title="Update Status">
                                                        <i class="fa-solid fa-arrow-right fs-18"></i>
                                                    </a>
                                                <?php endif; ?>



                                                <!-- <?php if ($row["request_status"] === "Demand Pending" && $row["return_status"] === "0") : ?>
                                                    <a class="btn btn-dark btn-sm rounded-pill" href="edit_request.php?id=<?php echo $row['request_id']; ?>" data-toggle="tooltip" data-placement="top" title="return">
                                                        <i class="fa fa-arrow-rotate-left fs-18"></i>
                                                    </a>
                                                <?php endif; ?> -->

                                                <!-- <a class="btn btn-info btn-sm rounded-pill" href="#" data-toggle="modal" data-target="#locationAssignModal" data-requestid="<?= $row['request_id'] ?>" title="Add Location">
                                                    <i class="fa-solid fa-location-dot"></i>
                                                </a> -->
                                                <a class="btn btn-primary btn-sm rounded-pill" href="#" data-toggle="modal" data-target="#requestModal" data-requestid="<?= $row['request_id'] ?>" title="View">
                                                    <i class="fa fa-eye fs-18"></i>
                                                </a>


                                            </td>
                                        </tr>
                                    <?php
                                        // $sr_no++;
                                    }  ?>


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

<div class="modal fade" id="locationAssignModal" tabindex="-1" role="dialog" aria-labelledby="locationAssignModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="locationAssignModalLabel">Add Location</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-row">
                        <div class="form-group col-4">
                            <label for="8001" class="col-form-label">Lot Number 1:</label>
                            <input type="text" class="form-control" id="8001" value="8001" readonly>
                        </div>
                        <div class="form-group col-4">
                            <label for="from-select" class="col-form-label">From:</label>
                            <select class="form-control" id="from-select">
                                <option value="">Select Lot</option>

                                <!-- Static BL01 - BL10 options -->
                                <optgroup label="BL Carets">
                                    <option value="BL01">BL01</option>
                                    <option value="BL02">BL02</option>
                                    <option value="BL03">BL03</option>
                                    <option value="BL04">BL04</option>
                                    <option value="BL05">BL05</option>
                                    <option value="BL06">BL06</option>
                                    <option value="BL07">BL07</option>
                                    <option value="BL08">BL08</option>
                                    <option value="BL09">BL09</option>
                                    <option value="BL10">BL10</option>


                                    <!-- Static GL01 - GL10 options -->

                                    <option value="GL01">GL01</option>
                                    <option value="GL02">GL02</option>
                                    <option value="GL03">GL03</option>
                                    <option value="GL04">GL04</option>
                                    <option value="GL05">GL05</option>
                                    <option value="GL06">GL06</option>
                                    <option value="GL07">GL07</option>
                                    <option value="GL08">GL08</option>
                                    <option value="GL09">GL09</option>
                                    <option value="GL10">GL10</option>

                            </select>

                        </div>
                        <div class="form-group col-4">
                            <label for="to-select" class="col-form-label">To:</label>
                            <select class="form-control" id="from-select">
                                <option value="">Select BL Lot</option>
                            </select>


                        </div>

                    </div>

                    <div class="form-row">
                        <div class="form-group col-4">
                            <label for="6001" class="col-form-label">Lot Number 2:</label>
                            <input type="text" class="form-control" id="6001" value="6001" readonly>
                        </div>
                        <div class="form-group col-4">
                            <label for="from-select" class="col-form-label">From:</label>
                            <select class="form-control" id="from-select">
                                <option value="">Select Lot</option>

                                <!-- Static BL01 - BL10 options -->
                                <option value="BL01">BL01</option>
                                <option value="BL02">BL02</option>
                                <option value="BL03">BL03</option>
                                <option value="BL04">BL04</option>
                                <option value="BL05">BL05</option>
                                <option value="BL06">BL06</option>
                                <option value="BL07">BL07</option>
                                <option value="BL08">BL08</option>
                                <option value="BL09">BL09</option>
                                <option value="BL10">BL10</option>


                                <!-- Static GL01 - GL10 options -->

                                <option value="GL01">GL01</option>
                                <option value="GL02">GL02</option>
                                <option value="GL03">GL03</option>
                                <option value="GL04">GL04</option>
                                <option value="GL05">GL05</option>
                                <option value="GL06">GL06</option>
                                <option value="GL07">GL07</option>
                                <option value="GL08">GL08</option>
                                <option value="GL09">GL09</option>
                                <option value="GL10">GL10</option>

                            </select>
                        </div>
                        <div class="form-group col-4">
                            <label for="to-select" class="col-form-label">To:</label>
                            <select class="form-control" id="from-select">
                                <option value="">Select Lot</option>

                                <!-- Static BL01 - BL10 options -->

                                <option value="BL01">BL01</option>
                                <option value="BL02">BL02</option>
                                <option value="BL03">BL03</option>
                                <option value="BL04">BL04</option>
                                <option value="BL05">BL05</option>
                                <option value="BL06">BL06</option>
                                <option value="BL07">BL07</option>
                                <option value="BL08">BL08</option>
                                <option value="BL09">BL09</option>
                                <option value="BL10">BL10</option>



                                <!-- Static GL01 - GL10 options -->

                                <option value="GL01">GL01</option>
                                <option value="GL02">GL02</option>
                                <option value="GL03">GL03</option>
                                <option value="GL04">GL04</option>
                                <option value="GL05">GL05</option>
                                <option value="GL06">GL06</option>
                                <option value="GL07">GL07</option>
                                <option value="GL08">GL08</option>
                                <option value="GL09">GL09</option>
                                <option value="GL10">GL10</option>

                            </select>
                        </div>

                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="form-group col-4 d-flex align-items-end">
                    <button type="button" class="btn btn-primary" id="add-location-btn">Add Location</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require('includes/footer.php'); ?>
<script src="ajax/supervisor_sg/update_status.js"></script>
<!-- /.content-wrapper -->
<?php require('supervisor_sg_add_request_modal.php');  ?>
<?php require_once('supervisor_sg_request_details_model.php');  ?>
<script src="ajax/supervisor_sg/manage_job.js"></script>
<script src="ajax/supervisor_sg/fetch_category.js"></script>
<script src="ajax/supervisor_sg/fetch_seed_items.js"></script>
<script src="ajax/supervisor_sg/fetch_seed_packet_sizes.js"></script>
<script src="ajax/supervisor_sg/fetch_trays.js"></script>
<script src="ajax/supervisor_sg/fetch_coco.js"></script>



<script src="ajax/delete_job.js"></script>

<script>
    // Check if the session variable for status is set
    <?php
    if (isset($_SESSION['status'])) {
    ?>

        // Display the appropriate alert message based on the status
        <?php
        if ($_SESSION['status_code'] == 'success') {
        ?>
            toastr.success("<?php echo $_SESSION['status']; ?>");
        <?php
        } else if ($_SESSION['status_code'] == 'error') {
        ?>
            toastr.error("Error: <?php echo $_SESSION['status']; ?>");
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

    // Close the database connection
    mysqli_close($conn);
    ?>
</script>

<script>
    $(document).on('change', '.confirn_status', function(e) {
        // Get the record ID from the data-id attribute
        const recordId = $(this).data('id');

        // Check if the checkbox is checked
        if ($(this).prop('checked')) {
            // Show a SweetAlert confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: "To Move Selected Bath/Lot to Next Level!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, confirm it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // User confirmed, perform the action
                    confirmRecord(recordId);
                } else {
                    // Uncheck the checkbox if the user cancels
                    $(this).prop('checked', false);
                }
            });
        }
    });

    // Function to handle the confirmation action
    function confirmRecord(recordId) {
        // Perform the action here
        // For example, update the status in the database
        console.log('Record confirmed with ID:', recordId);
    }

    // Event handler for when the modal is shown
    $('#requestModal').on('show.bs.modal', function(event) {
        // Extract the request_id from the button that triggered the modal
        var button = $(event.relatedTarget);
        var request_id = button.data('requestid');

        // AJAX request to fetch request details dynamically
        $.ajax({
            url: 'actions/supervisor_sg/get_request_details.php', // PHP script to fetch request details
            type: 'GET',
            data: {
                request_id: request_id
            }, // Send request_id as data
            success: function(response) {
                // Display the request details inside the modal body
                $('#requestModal .modal-body').html(response);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });


    //     $(document).ready(function () {
    //     // Event listener for tray_item change event
    //     $('#TreyQty').change(function () {
    //         console.log("click this for capable tray")
    //         let itemId = $(this).val(); // Get the selected tray item ID
    //         let capacity = $('#capacity').val();

    //         let production = capacity * itemId;



    //         // AJAX request
    //         $('#production').val(production);
    //         $('#spqty').html(production);
    //         // $('#TrayQtyStock').val(quantityInStock);

    //     });
    // });
    $(document).ready(function() {

        // Initialize Select2 for #coco_item_id
        $('#coco_item_id').select2();
        const trayRatios = {
            78: 20, // Tray Big - 126
            80: 24, // Tray Small - 126
            85: 30, // Tray Cup - 70
            86: 12, // Tray Cup - 60 Square
            88: 30, // Tray Cup - 40
            89: 38, // Tray Cup - 104 (Small)
            91: 30, // Tray Cup - 102
            92: 30, // Tray Cup - 150
            93: 30, // Tray Cup - 100
            232: 19 // Tray Cup - 104 (Big)
        };

        // Initialize Select2 for #tray_item_id and #coco_item_id
        $('#tray_item_id, #coco_item_id').select2();

        // Disable options with ratio 30 on page load for #tray_item_id
        $('#tray_item_id option').each(function() {
            let itemId = parseInt($(this).val());
            if (trayRatios[itemId] === 30) {
                $(this).prop('disabled', true);
            }
        });

        function updateCocoQuantity() {
            // Select option where value is 122 in #coco_item_id and trigger change event
            $('#coco_item_id').val('122').trigger('change.select2').trigger('change');

            let selectedItemId = parseInt($('#tray_item_id').val());
            let trayQty = parseInt($('#TreyQty').val());
            let ratio = trayRatios[selectedItemId] || 30; // Use default ratio of 30 if not specified

            if (ratio === 30) {
                $('#tray_item_id').prop('disabled', true).trigger('change.select2'); // Disable Select2 and trigger change event
            } else {
                $('#tray_item_id').prop('disabled', false).trigger('change.select2'); // Enable Select2 and trigger change event
            }

            if (trayQty) {
                let cocoQuantity = trayQty / ratio;
                cocoQuantity = Math.ceil(cocoQuantity); // Round up to the next whole number
                $('#coco_quantity_requested').val(cocoQuantity);
            } else {
                $('#coco_quantity_requested').val('');
            }
        }

        $('#TreyQty').change(function() {
            let itemId = $(this).val(); // Get the selected tray item ID
            let capacity = $('#capacity').val();
            let production = capacity * itemId;
            $('#production').val(production);
            $('#spqty').html(production);
            updateCocoQuantity();
        });

        $('#tray_item_id').change(function() {
            updateCocoQuantity();
        });

        $('#coco_item_id').on('change', function() {
            console.log("coco_item_id changed");
            var cocoitemId = $(this).val(); // Get the selected tray item ID
            $('#coco_quantity_requested').val(0);

            // AJAX request
            $.ajax({
                url: 'actions/supervisor_sg/get_coco.php', // PHP script to handle the request
                type: 'POST',
                data: {
                    cocoitemId: cocoitemId
                }, // Send selected tray item ID as data
                success: function(response) {
                    // Populate cocoQtyStock select element with fetched data
                    console.log(response);
                    // Parse the JSON response into a JavaScript object
                    var data = JSON.parse(response);

                    // Populate cocoQtyStock select element with fetched options
                    // $('#cocoQtyStock').html(data.options);

                    // // Get the selected variation_id
                    // var selectedVariationId = $('#cocoQtyStock').val();

                    // Retrieve and display quantity in stock for the selected variation
                    var quantityInStock = data.quantity_in_stock[0];
                    var cococapacity = data.cococapacity[0];
                    console.log("coco" + quantityInStock + cococapacity);
                    $('#cocoQtyStock').val(quantityInStock);
                    $('#cococapacity').val(cococapacity);
                    // Set the maximum value for the input field based on the quantity in stock
                    $('#coco_quantity_requested').attr('max', quantityInStock);

                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>
<script>
  const fromSelect = document.getElementById('from-select');
  const lotGroup = document.createElement('optgroup');
  lotGroup.label = 'BL Lots';

  // Generate BL01 to BL700
  for (let i = 1; i <= 700; i++) {
    const option = document.createElement('option');
    option.value = `BL${i.toString().padStart(2, '0')}`;  // Add leading zero for BL01 to BL09
    option.textContent = `BL${i.toString().padStart(2, '0')}`;
    lotGroup.appendChild(option);
  }

  fromSelect.appendChild(lotGroup);
</script>