<?php
$current_page = "Stock Report";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Function to fetch categories from the database
function fetchCategories($conn)
{
    $sql = "SELECT category_id, category_name FROM items_categories WHERE parent_category_id = 0";
    return $conn->query($sql);
}

// Function to fetch inventory data based on filters
function fetchInventoryData($conn, $filters)
{
    $whereClauses = [];
    if (!empty($filters['item_name']) && $filters['item_name'] !== 'All') {
        $whereClauses[] = "i.item_name LIKE '%" . mysqli_real_escape_string($conn, $filters['item_name']) . "%'";
    }
    if (!empty($filters['category_id']) && $filters['category_id'] !== 'All') {
        $whereClauses[] = "(i.category_id = " . (int)$filters['category_id'] . " OR pc.category_id = " . (int)$filters['category_id'] . ")";
    }
    if (!empty($filters['from_date'])) {
        $whereClauses[] = "i.created_date >= '" . mysqli_real_escape_string($conn, $filters['from_date']) . "'";
    }
    if (!empty($filters['to_date'])) {
        $whereClauses[] = "i.created_date <= '" . mysqli_real_escape_string($conn, $filters['to_date']) . "'";
    }

    $whereSql = '';
    if (count($whereClauses) > 0) {
        $whereSql = 'WHERE ' . implode(' AND ', $whereClauses);
    }

    // $sql = "SELECT 
    //             i.item_id,
    //             item_code,
    //             i.item_name, 
    //             c.category_name, 
    //             pc.category_name as parent_category_name, pc.category_id,
    //             v.variation_type, 
    //             v.variation_value, 
    //             i.unit_price, 
    //             i.quantity_in_stock,
    //             i.created_date 
    //         FROM 
    //             items_master i 
    //         LEFT JOIN 
    //             items_categories c ON i.category_id = c.category_id 
    //         LEFT JOIN 
    //             items_variations v ON i.variation_id = v.variation_id 
    //         LEFT JOIN 
    //             items_categories pc ON c.parent_category_id = pc.category_id
    //         $whereSql
    //         ORDER BY 
    //             i.item_id DESC;";

    $sql = "SELECT 
            i.item_id,
            i.item_code,
            i.item_name, 
             i.expiry_date, 
              i.date_of_manufacture, 
            c.category_name, 
            pc.category_name as parent_category_name, 
            pc.category_id,
            v.variation_type, 
            v.variation_value, 
            i.unit_price, 
            i.quantity_in_stock,
            i.created_date,
            SUM(ph.quantity_purchased) AS total_quantity_purchased
        FROM 
            items_master i 
        LEFT JOIN 
            items_categories c ON i.category_id = c.category_id 
        LEFT JOIN 
            items_variations v ON i.variation_id = v.variation_id 
        LEFT JOIN 
            items_categories pc ON c.parent_category_id = pc.category_id
        LEFT JOIN 
            purchase_history ph ON i.item_code = ph.item_code
        $whereSql
        GROUP BY
            i.item_id, i.item_code, i.item_name, c.category_name, 
            parent_category_name, pc.category_id, v.variation_type, 
            v.variation_value, i.unit_price, i.quantity_in_stock, i.created_date
        ORDER BY 
            i.item_id DESC;";
    
    return $conn->query($sql);
}

// Fetch filter options
$categories = fetchCategories($conn);

// Fetch unique item names for Inventory filter
$sqlInventoryItemNames = "SELECT DISTINCT item_name FROM items_master";
$inventoryItemNames = $conn->query($sqlInventoryItemNames);

// Fetch filters from the form
$inventoryFilters = [
    'item_name' => $_GET['inventory_item_name'] ?? '',
    'category_id' => $_GET['inventory_category_id'] ?? '',
    'from_date' => $_GET['from_date'] ?? '',
    'to_date' => $_GET['to_date'] ?? '',
];

// Fetch inventory results based on filters
$inventoryResults = isset($_GET['apply_filter']) ? fetchInventoryData($conn, $inventoryFilters) : null;


// Prepare report title based on applied filters
$reportTitle = '';
if (!empty($_GET['inventory_item_name']) && $_GET['inventory_item_name'] !== 'All') {
    $reportTitle .= ' for Item: ' . htmlspecialchars($_GET['inventory_item_name']);
}
if (!empty($_GET['inventory_category_id']) && $_GET['inventory_category_id'] !== 'All') {
    // Find the selected category name based on category_id
    $selectedCategoryName = '';
    $categories->data_seek(0); // Reset pointer to start
    while ($category = $categories->fetch_assoc()) {
        if ($category['category_id'] == $_GET['inventory_category_id']) {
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
                    <h1 class="m-0">Stock Report</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Stock Report</li>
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
                        <div class="card-body table-responsive">
                            <form id="filterForm" method="GET" action="">
                                <div class="row mb-3">
                                    <div class="form-group col-md-3">
                                        <label for="inventory_item_name">Item Name</label>
                                        <input type="text" class="form-control" id="inventory_item_name" name="inventory_item_name" list="itemNamesInventory" value="<?php echo htmlspecialchars($inventoryFilters['item_name']); ?>">
                                        <datalist id="itemNamesInventory">
                                            <option value="All">All</option>
                                            <?php while ($row = $inventoryItemNames->fetch_assoc()) : ?>
                                                <option value="<?= htmlspecialchars($row['item_name']) ?>">
                                            <?php endwhile; ?>
                                        </datalist>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="inventory_category_id">Category</label>
                                        <select class="form-control" id="inventory_category_id" name="inventory_category_id">
                                        <option selected disabled value="Select">Select</option>

                                            <option value="All">All</option>
                                            <?php while ($category = $categories->fetch_assoc()) : ?>
                                                <option value="<?php echo $category['category_id']; ?>" <?php if ($category['category_id'] == $inventoryFilters['category_id']) echo 'selected'; ?>>
                                                    <?php echo $category['category_name']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="from_date">From Date</label>
                                        <input type="date" class="form-control" id="from_date" name="from_date" value="<?php echo htmlspecialchars($inventoryFilters['from_date']); ?>">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="to_date">To Date</label>
                                        <input type="date" class="form-control" id="to_date" name="to_date" value="<?php echo htmlspecialchars($inventoryFilters['to_date']); ?>">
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
                                <!-- Filtered Orders Card -->
                                <div class="card mb-3">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ankurropvatika.com/app/assets/uploads/logos/AdminLTELogo.png" alt="Logo" style="margin-right: 15px; height: 80px;"> <!-- Adjust height as needed -->
                                            <div class="text-center">
                                                <h3 style="margin: 0;">
                                                    <b>Stock Report</b>
                                                </h3>
                                              <h6 style="margin: 0;">
                                                 <?php echo $reportTitle; ?>                                            
                                              </h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <?php if ($inventoryResults && $inventoryResults->num_rows > 0): ?>
                                           <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="">
    <thead>
        <tr>
            <th>Item ID</th>
            <th>Product Category</th>
            <th>Product</th>
            <th>Item Name</th>
            <th>Lot No</th>
            <th>Unit</th>
            <th>Quantity Purchased</th>
            <th>Quantity in Stock</th>
            <th>Updated On</th>
            <th>Expire In</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $inventoryResults->fetch_assoc()) : ?>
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
                <td><?= $row['item_id'] ?></td>
                <td><?= $row['parent_category_name'] ?></td>
                <td><?= $row['category_name'] ?></td>
                <td><?= $row['item_name'] ?></td>
                <td><?= $row['item_code'] ?></td>
                <td><?= $row['variation_value'] ?></td>
                <td class="font-weight-bold"><?= $row['total_quantity_purchased'] ?></td>
                <td class="font-weight-bold"><?= $row['quantity_in_stock'] ?></td>
                <td><?= date('d-M-Y', strtotime($row['created_date'])); ?></td>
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

<!-- Add some CSS for the expired class -->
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
</script>

