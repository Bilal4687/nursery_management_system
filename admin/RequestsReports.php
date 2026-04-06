<?php
$current_page = "Material Requests Report";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Fetch filters from the form
$materialRequestFilters = [
    'from_date' => $_GET['from_date'] ?? '',
    'to_date' => $_GET['to_date'] ?? '',
    'status' => $_GET['status'] ?? '',
];

$filterApplied = isset($_GET['apply_filter']);

// Fetch purchase results based on filters
if ($filterApplied) {
    $from_date = $materialRequestFilters['from_date'];
    $to_date = $materialRequestFilters['to_date'];
    $status = $materialRequestFilters['status'];

    $sql = "SELECT r.request_id, r.request_for, r.lot_sg_id,r.remark, r.lot_gcs_id, r.lot_no, r.shed, r.quantity_requested, r.item_used, r.item_returned, r.item_remaining, r.request_status, r.return_status, r.supervisor_user_id, r.tray_quantity_requested,r.tray_item_id, r.tray_returned, r.created_at, im.item_name, im2.item_name AS tray_name, ic.category_name, iv.variation_type, iv.variation_value FROM request r 
            LEFT JOIN items_master im ON r.item_id = im.item_id LEFT JOIN items_categories ic ON im.category_id = ic.category_id LEFT JOIN items_variations iv ON im.variation_id = iv.variation_id
            LEFT JOIN items_master im2 ON r.tray_item_id = im2.item_id 
        WHERE 1=1";

    if ($from_date) {
        $sql .= " AND r.created_at >= '$from_date'";
    }
    if ($to_date) {
        $sql .= " AND r.created_at <= '$to_date'";
    }
    if ($status && $status != 'All') {
        $sql .= " AND r.request_status = '$status'";
    }

    $sql .= " ORDER BY r.created_at DESC";

    $result = $conn->query($sql);
}
?>

<style>
    @media print {

        #filterForm,
        .action-column,
        .dataTables_length,
        .dataTables_filter,
        .dataTables_paginate,
        .dataTables_info {
            display: none;
        }

        .table-sm {
            font-size: 13px !important;
        }

        /* Ensure the table is centered on the page */
        table {
            margin: 0 auto;
            text-align: center;
        }
    }
</style>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Material Requests Report</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active"> Requests Report</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body table-responsive">
                            <form method="GET" id="filterForm">
                                <div class="row mb-3">
                                    <div class="form-group col-md-3">
                                        <label for="from_date">From Date</label>
                                        <input type="date" class="form-control" id="from_date" name="from_date" value="<?php echo htmlspecialchars($materialRequestFilters['from_date']); ?>">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="to_date">To Date</label>
                                        <input type="date" class="form-control" id="to_date" name="to_date" value="<?php echo htmlspecialchars($materialRequestFilters['to_date']); ?>">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="status">Status</label>
                                        <select name="status" id="status" class="custom-select">
                                            <option value="" selected disabled>Select</option>
                                            <option value="All" <?= ($materialRequestFilters['status'] === 'All') ? 'selected' : ''; ?>>All</option>
                                            <option value="Return Pending" <?= ($materialRequestFilters['status'] === 'Return Pending') ? 'selected' : ''; ?>>Return Pending</option>
                                            <option value="Return Approved" <?= ($materialRequestFilters['status'] === 'Return Approved') ? 'selected' : ''; ?>>Return Approved</option>
                                            <option value="Demand Pending" <?= ($materialRequestFilters['status'] === 'Demand Pending') ? 'selected' : ''; ?>>Demand Pending</option>
                                            <option value="Demand Approved" <?= ($materialRequestFilters['status'] === 'Demand Approved') ? 'selected' : ''; ?>>Demand Approved</option>
                                            <option value="Rejected" <?= ($materialRequestFilters['status'] === 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3 d-flex align-items-end">
                                        <div class="row w-100">
                                            <div class="col-md-4">
                                                <button type="submit" class="btn btn-secondary btn-sm" name="apply_filter" style="width: 100%;">Apply Filter</button>
                                            </div>
                                            <div class="col-md-4">
                                                <button type="button" id="clearButton" class="btn btn-danger btn-sm" style="width: 100%;">Clear</button>
                                            </div>
                                            <div class="col-md-4">
                                                <button id="printButton" class="btn btn-primary btn-sm" style="width: 100%; background-color: #17a2b8 !important;">Print Report</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <!-- Filtered Purchase Card -->
                                <div class="card mb-3">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ankurropvatika.com/app/assets/uploads/logos/AdminLTELogo.png" alt="Logo" style="margin-right: 15px; height: 80px;"> <!-- Adjust height as needed -->
                                            <div class="text-center">
                                                <h3 style="margin: 0;">
                                                    <b>Material Requests Summary</b>
                                                </h3>

                                                <h6 style="margin: 0;">
                                                    <?php
                                                    if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
                                                        echo '(from ' . date('d-M-Y', strtotime($_GET['from_date'])) . ' to ' . date('d-M-Y', strtotime($_GET['to_date'])) . ')';
                                                    } else if (isset($_GET['status']) && !empty($_GET['status']) && $_GET['status'] != 'All') {
                                                        echo '(' . htmlspecialchars($_GET['status']) . ')';
                                                    }
                                                    ?>
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered" style="margin: 0 auto; text-align: center;">
                                                        <thead>
                                                            <tr>
                                                              <th>Total Requests</th>
                                                                <?php
                                                                // Initialize variables
                                                                $statusCounts = [];
                                                                $totalRequests = 0;

                                                                // SQL and parameters for fetching counts based on filters
                                                                $sqlCount = "SELECT request_status, COUNT(*) AS status_count FROM request WHERE 1=1";
                                                                $params = [];

                                                                // Add filter conditions
                                                                if ($from_date) {
                                                                    $sqlCount .= " AND created_at >= ?";
                                                                    $params[] = $from_date;
                                                                }
                                                                if ($to_date) {
                                                                    $sqlCount .= " AND created_at <= ?";
                                                                    $params[] = $to_date;
                                                                }
                                                                if ($status && $status != 'All') {
                                                                    $sqlCount .= " AND request_status = ?";
                                                                    $params[] = $status;
                                                                }

                                                                $sqlCount .= " GROUP BY request_status ORDER BY request_status";

                                                                // Prepare and execute SQL statement
                                                                $stmt = $conn->prepare($sqlCount);
                                                                if ($stmt === false) {
                                                                    die('Prepare failed: ' . htmlspecialchars($conn->error));
                                                                }
                                                                if (!empty($params)) {
                                                                    $types = str_repeat('s', count($params));
                                                                    $stmt->bind_param($types, ...$params);
                                                                }
                                                                $stmt->execute();
                                                                $resultCount = $stmt->get_result();

                                                                // Fetch and display counts
                                                                while ($rowCount = $resultCount->fetch_assoc()) {
                                                                    $statusCounts[$rowCount['request_status']] = $rowCount['status_count'];
                                                                    $totalRequests += $rowCount['status_count'];
                                                                }
                                                                $stmt->close();

                                                                // Define all possible statuses
                                                                $allStatuses = [
                                                                    'Demand Approved',
                                                                    'Demand Pending',
                                                                    'Return Approved',
                                                                    'Return Pending',
                                                                    'Rejected'
                                                                ];

                                                                // Display status counts horizontally
                                                                foreach ($allStatuses as $status) {
                                                                    $count = isset($statusCounts[$status]) ? $statusCounts[$status] : 0;
                                                                    echo "<th>" . htmlspecialchars($status) . "</th>";
                                                                }
                                                                ?>
                                                                
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <?php
                                                                // Display counts for each status
                                                                echo "<td>" . htmlspecialchars($totalRequests) . "</td>";
                                                                foreach ($allStatuses as $status) {
                                                                    $count = isset($statusCounts[$status]) ? $statusCounts[$status] : 0;
                                                                    echo "<td>" . htmlspecialchars($count) . "</td>";
                                                                }
                                                              
                                                                ?>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <h3 style="text-align: center;"><b>Material Requests List</b></h3>

                                    <div>
                                        <?php if ($filterApplied && $result && $result->num_rows > 0) : ?>

                                            <table class="table table-sm nowrap" id="">
                                                <thead>
                                                    <tr>
                                                        <th>Request ID</th>
                                                        <th>Date</th>
                                                        <th>Request For</th>
                                                        <th>Lot No</th>
                                                        <!-- <th>Shed</th> -->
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
                                                                $badge_class = 'badge-warning';
                                                                break;
                                                        }
                                                    ?>
                                                        <tr class="<?= ($row['request_status'] == 'Return Approved' || $row['request_status'] == 'Demand Approved') ? 'bg-success-light' : ($row['request_status'] == 'Rejected' ? 'bg-danger-light' : ''); ?>">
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

                                                            <td><?= $row['request_status'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        <?php else : ?>
                                            <div class="alert alert-info text-center">
                                                No data found for the selected filters.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>

        </div>
</div>
</section>
</div>
<?php require('includes/footer.php'); ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.1.0/daterangepicker.min.js"></script>
<script>
    $(document).ready(function() {


        document.getElementById("printButton").addEventListener("click", function() {
            window.print();
        });

        document.getElementById('clearButton').addEventListener('click', function() {
            document.getElementById('filterForm').reset();
            window.location.href = window.location.pathname;
        });
    });
</script>