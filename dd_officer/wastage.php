<?php
$current_page = "Wastage";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');

$sid = $_SESSION['user_id'];

$results = [];
$sql = "SELECT 
    ls.sorting_id,
    gcs.lot_no, 
    gcs.lot_sg_id,
    gcs.lot_gcs_id,
    SUM(ls.wastage) as total_wastage,
    ls.tray_size, 
    MAX(ls.updated_at) as updated_at,
    im.item_name,
    im2.item_name as tray_name,
    im2.variation_id,
    sg.tray_item_id,
    iv.variation_value,
    ls.lot_status
FROM 
    lot_sorting ls
LEFT JOIN 
    lot_gcs gcs ON ls.lot_gcs_id = gcs.lot_gcs_id
LEFT JOIN 
    lot_sg  sg ON gcs.lot_sg_id = sg.lot_sg_id
LEFT JOIN 
    items_master im2 ON sg.tray_item_id = im2.item_id 
LEFT JOIN 
    items_master im ON gcs.item_id = im.item_id
LEFT JOIN 
    items_variations iv ON im2.variation_id = iv.variation_id
LEFT JOIN 
    users u ON ls.supervisor_gcs_id = u.user_id
WHERE 
    ls.lot_status = 'Ready To Dispatch' 
    AND ls.avail = 'Yes' 
    AND ls.wastage > 0
GROUP BY
    gcs.lot_no, 
    gcs.lot_sg_id,
    
    ls.tray_size, 
    im.item_name,
    im2.item_name,
    im2.variation_id,
    sg.tray_item_id,
    iv.variation_value,
    ls.lot_status;";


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
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Wastage</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Wastage</li>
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
                            <div class="row justify-content-start">
                                <div class="col-sm-12 col-lg-3">
                                    <label>Crop</label>
                                    <div class="input-group">
                                        <select id="seed_category" name="seed_category" class="select2 form-control" required>
                                            <option disabled selected>Select Crop</option>
                                            <?php
                                            // Your PHP code to fetch seed categories from the database
                                            // SQL query to fetch seed categories
                                            // $cropsql = "SELECT * FROM `items_categories` WHERE `parent_category_id`= 1"; // Assuming the top-level category for seeds is 1

                                            // $cropresult = mysqli_query($conn, $cropsql);

                                            // // Check if any rows were returned
                                            // if (mysqli_num_rows($cropresult) > 0) {
                                            //     // Loop through categories to generate options
                                            //     while ($croprow = mysqli_fetch_assoc($cropresult)) {
                                            //         echo "<option value=" . $croprow['category_id'] . ">{$croprow['category_name']}</option>";
                                            //     }
                                            // } else {
                                            //     echo "<option disabled>No seed categories found</option>";
                                            // }
                                            // ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-lg-3">
                                    <label> Variety</label>
                                    <div class="input-group">
                                        <select id="seed_variety" name="seed_variety" class="select2 form-control" required>
                                            <option disabled selected>Select Variety</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-lg-3">
                                    <label>&nbsp;</label>
                                    <div class="input-group">
                                        <button id="reset_filter" class="btn btn-secondary">All</button>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table id="stockTable" class="table">
                            <!-- <table id="stockTable" class="table table-sm table-bordered table-hover table-striped"> -->
                                <thead>
                                    <tr>
                                        <th style="display:none;">tray qty</th>
                                        <th style="display:none;">Category ID</th>
                                        <th style="display:none;">Item ID</th>
                                        <th>SR No</th>
                                        <th>Lot No</th>
                                        <!-- <th>Unit</th> -->
                                        <th>Item Name</th>
                                        <th>Total Wastage - Trays (Plants Approx.)</th>
                                        <!-- <th>Ready to Sorting Date</th> -->
                                        <!-- <th>Lot Status</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr_no = 1;
                                    if ($result) {
                                        foreach ($results as $row) {
                                            $ready_to_sorting_date = date('d-M-Y', strtotime($row['updated_at']));
                                            $row['sowing_date'] = $ready_to_sorting_date;
                                    ?>
                                            <tr>
                                                <td style="display:none;"><?php echo $row["total_wastage"] ?></td>
                                                <td style="display:none;"><?php echo $row["category_id"]; ?></td>
                                                <td style="display:none;"><?php echo $row["item_id"]; ?></td>
                                                <td><?php echo $sr_no ?></td>
                                                <td><?php echo $row['lot_no'] ?></td>
                                                <!-- <td><?php echo $row['unit'] ?></td> -->
                                                <td><?php echo $row["item_name"] . ' (' . $row["tray_name"] . ')'; ?></td>
                                                <td><b><?php echo $row["total_wastage"]; ?> - Trays (<?php echo $row["total_wastage"] * $row['variation_value'] . " Plants approx."; ?>)</b></td>
                                                <!-- <td><?php echo $ready_to_sorting_date ?></td> -->
                                                <!-- <td><strong><span class="badge <?php echo get_badge_class($row["lot_status"]); ?>"><?php echo $row["lot_status"]; ?></span></strong></td> -->
                                            </tr>
                                    <?php
                                            $sr_no++;
                                        }
                                    } else {
                                        echo '<tr><td colspan="8">No Data Available</td></tr>';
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


<?php require('includes/footer.php'); ?>
<script>
    $(document).ready(function() {
    var table = $('#stockTable').DataTable({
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

            // Calculate the total for the current page
            var total = api
                .column(0, { page: 'current' })
                .data()
                .reduce(function(a, b) {
                    return a + parseFloat(b) || 0;
                }, 0);

            // Update the footer
            $('#totalTrays').html('<strong>' + total + '</strong>');
        }
    });

    // Trigger footerCallback on initial load
    table.draw();
});
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2();

        // Fetch seed varieties when seed category changes
        $('#seed_category').change(function() {
            var category_id = $(this).val();

            if (category_id) {
                $.ajax({
                    url: 'actions/stock/fetch_varieties.php',
                    type: 'POST',
                    data: {
                        category_id: category_id
                    },
                    success: function(response) {
                        console.log('response', response);
                        $('#seed_variety').html(response);
                    },
                    error: function() {
                        alert('An error occurred while fetching seed varieties.');
                    }
                });
            } else {
                $('#seed_variety').html('<option disabled selected>Select Variety</option>');
            }
        });
        // Filter table based on selected variety
        $('#seed_variety').change(function() {
            var selectedItemId = $(this).val();
            console.log('selectedItemId', selectedItemId);
            filterTableByItemId(selectedItemId);
        });

        function filterTableByItemId(itemId) {
            var found = false;

            $('#example1 tbody tr').each(function() {
                var rowItemId = $(this).find('td').eq(1).text();
                if (rowItemId == itemId) {
                    $(this).show();
                    found = true;
                } else {
                    $(this).hide();
                }
            });

            if (!found) {
                // If no rows were found matching itemId, display a message row
                $('#example1 tbody').html('<tr><td colspan="6">No Data Available</td></tr>');
            }
        }




        function formatDate(dateString) {
            const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

            const date = new Date(dateString);
            const day = ("0" + date.getDate()).slice(-2);
            const month = months[date.getMonth()];
            const year = date.getFullYear();

            return `${day} - ${month} - ${year}`;
        }

        $('.viewLots').click(function(e) {
            console.log('demo');
            e.preventDefault();
            var item_id = $(this).data('item_id');

            // Make AJAX request to fetch the data
            $.ajax({
                url: 'actions/stock/fetch_lots_detail_latest.php', // Replace with the path to your PHP script
                type: 'POST',
                data: {
                    item_id: item_id
                },
                success: function(response) {
                    // Parse the response and append it to the modal body
                    var data = JSON.parse(response);
                    console.log('data', data);

                    var tableBody = $('#viewLotsModal .modal-body table tbody');
                    tableBody.empty(); // Clear any existing content

                    if (data.length > 0) {
                        data.forEach(function(row) {
                            var tableRow = `
                    <tr>
                    <td>${row.unit}</td>
                    <td>${row.lot_no}</td>
                        <td>${row.item_name}</td>
                        <td>${row.tray_size}</td>
                        <td>${row.total_wastage} - Trays (${row.total_wastage * row.variation_value} Plants approx.)</td>
                        <td>${formatDate(row.updated_at)}</td>
                    </tr>
                    `;
                            tableBody.append(tableRow);
                        });
                        console.log('chk');
                    } else {
                        tableBody.append('<tr><td colspan="4">No data available.</td></tr>');
                    }
                },
                error: function() {
                    alert('An error occurred while fetching the data.');
                }
            });
        });
        // Reset filter
        $('#reset_filter').on('click', function() {
            location.reload()
        });
    });
</script>