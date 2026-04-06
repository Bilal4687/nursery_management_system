<?php
$current_page = "Purchase Report";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Function to fetch categories from the database
function fetchCategories($conn)
{
    $sql = "SELECT category_id, category_name FROM items_categories WHERE parent_category_id = 0";
    return $conn->query($sql);
}

// Function to fetch purchase data based on filters
function fetchPurchaseData($conn, $filters)
{
    $whereClauses = [];
    if (!empty($filters['item_name']) && $filters['item_name'] !== 'All') {
        $whereClauses[] = "ph.item_name LIKE '%" . mysqli_real_escape_string($conn, $filters['item_name']) . "%'";
    }
    if (!empty($filters['category_id']) && $filters['category_id'] !== 'All') {
        $whereClauses[] = "(ic.category_id = " . (int)$filters['category_id'] . " OR ic.parent_category_id = " . (int)$filters['category_id'] . ")";
    }
    if (!empty($filters['from_date'])) {
        $whereClauses[] = "ph.purchase_date >= '" . mysqli_real_escape_string($conn, $filters['from_date']) . "'";
    }
    if (!empty($filters['to_date'])) {
        $whereClauses[] = "ph.purchase_date <= '" . mysqli_real_escape_string($conn, $filters['to_date']) . "'";
    }

    $whereSql = '';
    if (count($whereClauses) > 0) {
        $whereSql = 'WHERE ' . implode(' AND ', $whereClauses);
    }

    $sql = "SELECT 
                ph.purchase_id,
                ph.item_code,
                ph.item_name,
                ph.unit_price,
                ph.quantity_purchased,
                ph.attachment,
                ph.invoice_number,
                 ph.expiry_date,
                  ph.date_of_manufacture,
                ph.purchase_date,
                ic.category_id AS purchase_category_id,
                ic.category_name AS purchase_category_name,
                ic.parent_category_id AS purchase_parent_category_id,
                iv.variation_id,
                iv.variation_type,
                iv.variation_value
            FROM 
                purchase_history ph
            LEFT JOIN 
                items_categories ic ON ph.category_id = ic.category_id
            LEFT JOIN 
                items_variations iv ON ph.variation_id = iv.variation_id
            $whereSql
            ORDER BY 
                ph.purchase_id DESC";

    return $conn->query($sql);
}

// Fetch filter options
$categories = fetchCategories($conn);

// Fetch unique item names for Purchase filter
$sqlPurchaseItemNames = "SELECT DISTINCT item_name FROM purchase_history";
$purchaseItemNames = $conn->query($sqlPurchaseItemNames);

// Fetch filters from the form
$purchaseFilters = [
    'item_name' => $_GET['purchase_item_name'] ?? '',
    'category_id' => $_GET['purchase_category_id'] ?? '',
    'from_date' => $_GET['from_date'] ?? '',
    'to_date' => $_GET['to_date'] ?? '',
];

// Fetch purchase results based on filters
$purchaseResults = isset($_GET['apply_filter']) ? fetchPurchaseData($conn, $purchaseFilters) : null;

// Prepare report title based on applied filters
$reportTitle = '';
if (!empty($_GET['purchase_item_name']) && $_GET['purchase_item_name'] !== 'All') {
    $reportTitle .= ' for Item: ' . htmlspecialchars($_GET['purchase_item_name']);
}
if (!empty($_GET['purchase_category_id']) && $_GET['purchase_category_id'] !== 'All') {
    // Find the selected category name based on category_id
    $selectedCategoryName = '';
    $categories->data_seek(0); // Reset pointer to start
    while ($category = $categories->fetch_assoc()) {
        if ($category['category_id'] == $_GET['purchase_category_id']) {
            $selectedCategoryName = $category['category_name'];
            break;
        }
    }
    $reportTitle .= ' for Category: ' . htmlspecialchars($selectedCategoryName);
}
if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
    $reportTitle .= ' (from ' . date('d-M-Y', strtotime($_GET['from_date'])) . ' to ' . date('d-M-Y', strtotime($_GET['to_date'])) . ')';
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
                    <h1 class="m-0">Purchase Report</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Purchase Report</li>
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
                            <form id="filterForm" method="GET" action="">
                                <div class="row mb-3">
                                    <div class="form-group col-md-3">
                                        <label for="purchase_item_name">Item Name</label>
                                        <input type="text" class="form-control" id="purchase_item_name" name="purchase_item_name" list="itemNamesPurchase" value="<?php echo htmlspecialchars($purchaseFilters['item_name']); ?>">
                                        <datalist id="itemNamesPurchase">
                                            <option value="All">All</option>
                                            <?php while ($row = $purchaseItemNames->fetch_assoc()) : ?>
                                                <option value="<?= htmlspecialchars($row['item_name']) ?>">
                                                <?php endwhile; ?>
                                        </datalist>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="purchase_category_id">Category</label>
                                        <select class="form-control" id="purchase_category_id" name="purchase_category_id">
                                            <option selected disabled value="Select">Select</option>
                                            <option value="All">All</option>
                                            <?php while ($category = $categories->fetch_assoc()) : ?>
                                                <option value="<?php echo $category['category_id']; ?>" <?php if ($category['category_id'] == $purchaseFilters['category_id']) echo 'selected'; ?>>
                                                    <?php echo $category['category_name']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="from_date">From Date</label>
                                        <input type="date" class="form-control" id="from_date" name="from_date" value="<?php echo htmlspecialchars($purchaseFilters['from_date']); ?>">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="to_date">To Date</label>
                                        <input type="date" class="form-control" id="to_date" name="to_date" value="<?php echo htmlspecialchars($purchaseFilters['to_date']); ?>">
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end f">
                                        <div class="row w-100">
                                            <div class="col-md-4">
                                                <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%;" name="apply_filter">Apply Filter</button>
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
                                                    <b>Purchase Report</b>
                                                </h3>
                                              <h6 style="margin: 0;">
                                                <?php echo $reportTitle; ?>
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div>
                                        <?php if ($purchaseResults && $purchaseResults->num_rows > 0) : ?>
                                           <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="">
    <thead>
        <tr>
            <th>Purchase Id</th>
            <th>Product</th>
            <th>Item Name</th>
            <th>Item Code</th>
            <th>Size</th>
            <th>Unit</th>
            <th>Quantity Purchased</th>
            <th>Invoice Number</th>
            <th>Attachment</th>
            <th>Purchase Date</th>
            <th>Expire In</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $purchaseResults->fetch_assoc()) : ?>
            <?php
            // Check if expiry date is set
            $expiryDate = $row['expiry_date'] ? new DateTime($row['expiry_date']) : null;
            $expiredClass = '';
            $hoverText = '';
            $expiryIn = 'N/A'; // Default value for expiry in column

            if ($expiryDate) {
                // Calculate difference between current date and expiry date
                $currentDate = new DateTime();
                $interval = $currentDate->diff($expiryDate);
                $daysLeft = $interval->days;
                $expiryIn = $daysLeft . ' days'; // Set expiry in days

                // Add 'expired' class and hover text if within 30 days of expiry
                if ($daysLeft <= 30 && $currentDate <= $expiryDate) {
                    $expiredClass = 'expired';
                    $hoverText = "This product will expire in $daysLeft days";
                }
            }
            ?>
            <tr class="<?= $expiredClass ?>" title="<?= $hoverText ?>">
                <td><?= $row['purchase_id'] ?></td>
                <td><?= $row['purchase_category_name'] ?></td>
                <td><?= $row['item_name'] ?></td>
                <td><?= $row['item_code'] ?></td>
                <td><?= $row['variation_type'] ?></td>
                <td><?= $row['variation_value'] ?></td>
                <td class="font-weight-bold"><?= $row['quantity_purchased'] ?></td>
                <td><?php echo empty($row['invoice_number']) ? 'NA' : $row['invoice_number']; ?></td>
                <td>
                    <!-- View attachment (link triggers lightbox) -->
                    <?php if (empty($row['attachment'])) : ?>
                        NA
                    <?php elseif (pathinfo($row['attachment'], PATHINFO_EXTENSION) === 'pdf') : ?>
                        <a href="../assets/uploads/<?= $row['attachment'] ?>" class="text-dark" target="_blank">
                            View PDF
                        </a>
                    <?php else : ?>
                        <a href="../assets/uploads/<?= $row['attachment'] ?>" class="text-dark" data-lightbox="attachments" data-title="Attachment">
                            View
                        </a>
                    <?php endif; ?>
                </td>
                <td><?= date('d-M-Y', strtotime($row['purchase_date'])); ?></td>
                <td><?= $expiryIn ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else : ?>
    <div class="alert alert-info text-center" role="alert">
        No data found for the selected filters.
    </div>
<?php endif; ?>

<style>
    .expired {
        background-color: lightcoral;
    }
</style>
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

<script src="ajax/store/update_status.js"></script>
<script src="ajax/store/manage_job.js"></script>
<script src="ajax/store/delete_item_master.js"></script>

<script>
    document.getElementById("printButton").addEventListener("click", function() {
        window.print();
    });

    document.getElementById('clearButton').addEventListener('click', function() {
        // Reset the form
        document.getElementById('filterForm').reset();
        // Remove URL parameters
        window.location.href = window.location.pathname;
    });

    function viewPurchaseDetails(purchaseId) {
        // Example function for viewing detailed purchase information
        // Implement based on your application's requirements
        alert('Viewing details for purchase ID: ' + purchaseId);
    }

    function editPurchase(purchaseId) {
        // Example function for editing purchase information
        // Implement based on your application's requirements
        alert('Editing purchase ID: ' + purchaseId);
    }

    function deletePurchase(purchaseId) {
        // Example function for deleting purchase information
        // Implement based on your application's requirements
        if (confirm('Are you sure you want to delete purchase ID ' + purchaseId + '?')) {
            // Perform delete operation via AJAX or form submission
            alert('Deleting purchase ID: ' + purchaseId);
        }
    }
</script>