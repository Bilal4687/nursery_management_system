<?php

$current_page = "Store Report";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Fetch filter options from the database
function fetchCategories($conn) {
    $sql = "SELECT category_id, category_name FROM items_categories";
    return $conn->query($sql);
}

function fetchVariationTypes($conn) {
    $sql = "SELECT DISTINCT variation_type FROM items_variations";
    return $conn->query($sql);
}

function fetchInventoryData($conn, $filters) {
    $whereClauses = [];
    if (!empty($filters['item_name'])) {
        $whereClauses[] = "i.item_name LIKE '%" . mysqli_real_escape_string($conn, $filters['item_name']) . "%'";
    }
    if (!empty($filters['category_id'])) {
        $whereClauses[] = "i.category_id = " . (int)$filters['category_id'];
    }
    if (!empty($filters['variation_type'])) {
        $whereClauses[] = "v.variation_type = '" . mysqli_real_escape_string($conn, $filters['variation_type']) . "'";
    }

    $whereSql = '';
    if (count($whereClauses) > 0) {
        $whereSql = 'WHERE ' . implode(' AND ', $whereClauses);
    }

    $sql = "SELECT 
                i.item_id,
                item_code,
                i.item_name, 
                c.category_name, 
                pc.category_name as parent_category_name, 
                v.variation_type, 
                v.variation_value, 
                i.unit_price, 
                i.quantity_in_stock,
                i.created_date 
            FROM 
                items_master i 
            LEFT JOIN 
                items_categories c ON i.category_id = c.category_id 
            LEFT JOIN 
                items_variations v ON i.variation_id = v.variation_id 
            LEFT JOIN 
                items_categories pc ON c.parent_category_id = pc.category_id
            $whereSql
            ORDER BY 
                i.item_id DESC;";
    return $conn->query($sql);
}

function fetchPurchaseData($conn, $filters) {
    $whereClauses = [];
    if (!empty($filters['item_name'])) {
        $whereClauses[] = "ph.item_name LIKE '%" . mysqli_real_escape_string($conn, $filters['item_name']) . "%'";
    }
    if (!empty($filters['category_id'])) {
        $whereClauses[] = "ph.category_id = " . (int)$filters['category_id'];
    }
    if (!empty($filters['purchase_date'])) {
        $whereClauses[] = "ph.purchase_date = '" . mysqli_real_escape_string($conn, $filters['purchase_date']) . "'";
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
            $whereSql;";
    return $conn->query($sql);
}

// Fetch filter options
$categories = fetchCategories($conn);
$variationTypes = fetchVariationTypes($conn);

// Fetch unique item names for Inventory filter
$sqlInventoryItemNames = "SELECT DISTINCT item_name FROM items_master";
$inventoryItemNames = $conn->query($sqlInventoryItemNames);

// Fetch unique item names for Purchase filter
$sqlPurchaseItemNames = "SELECT DISTINCT item_name FROM purchase_history";
$purchaseItemNames = $conn->query($sqlPurchaseItemNames);

// Fetch filters from the form
$inventoryFilters = [
    'item_name' => $_GET['inventory_item_name'] ?? '',
    'category_id' => $_GET['inventory_category_id'] ?? '',
    'variation_type' => $_GET['inventory_variation_type'] ?? '',
];

$purchaseFilters = [
    'item_name' => $_GET['purchase_item_name'] ?? '',
    'category_id' => $_GET['purchase_category_id'] ?? '',
    'purchase_date' => $_GET['purchase_date'] ?? '',
];

$inventoryResults = fetchInventoryData($conn, $inventoryFilters);
$purchaseResults = fetchPurchaseData($conn, $purchaseFilters);
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Store Report</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Store Report</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Inventory Management Filters -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Inventory Management Filters</h3>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="">
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="inventory_item_name">Item Name</label>
                                        <input type="text" class="form-control" id="inventory_item_name" name="inventory_item_name" list="itemNamesInventory" value="<?php echo htmlspecialchars($inventoryFilters['item_name']); ?>">
                                        <datalist id="itemNamesInventory">
                                            <?php while($row = $inventoryItemNames->fetch_assoc()): ?>
                                                <option value="<?= htmlspecialchars($row['item_name']) ?>">
                                            <?php endwhile; ?>
                                        </datalist>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="inventory_category_id">Category</label>
                                        <select class="form-control" id="inventory_category_id" name="inventory_category_id">
                                            <option value="">Select Category</option>
                                            <?php while($category = $categories->fetch_assoc()): ?>
                                                <option value="<?php echo $category['category_id']; ?>" <?php if($category['category_id'] == $inventoryFilters['category_id']) echo 'selected'; ?>>
                                                    <?php echo $category['category_name']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="inventory_variation_type">Variation Type</label>
                                        <select class="form-control" id="inventory_variation_type" name="inventory_variation_type">
                                            <option value="">Select Variation Type</option>
                                            <?php while($variationType = $variationTypes->fetch_assoc()): ?>
                                                <option value="<?php echo $variationType['variation_type']; ?>" <?php if($variationType['variation_type'] == $inventoryFilters['variation_type']) echo 'selected'; ?>>
                                                    <?php echo $variationType['variation_type']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Inventory Management Table -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Inventory Management</h3>
                        </div>
                        <div class="card-body">
                            <table class="table nowrap" id="inventoryTable">
                                <thead>
                                    <tr>
                                        <th>Item ID</th>
                                        <th>Product Category</th>
                                        <th>Product</th>
                                        <th>Item Name</th>
                                        <th>Item Code</th>
                                        <th>Size</th>
                                        <th>Unit</th>
                                        <th>Quantity in Stock</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $inventoryResults->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['item_id'] ?></td>
                                        <td><?= $row['parent_category_name'] ?></td>
                                        <td><?= $row['category_name'] ?></td>
                                        <td><?= $row['item_name'] ?></td>
                                        <td><?= $row['item_code'] ?></td>
                                        <td><?= $row['variation_type'] ?></td>
                                        <td><?= $row['variation_value'] ?></td>
                                        <td class="font-weight-bold"><?= $row['quantity_in_stock'] ?></td>
                                        <td><?= date('d-M-Y', strtotime($row['created_date'])); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Purchase Management Filters -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Purchase Management Filters</h3>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="">
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="purchase_item_name">Item Name</label>
                                        <input type="text" class="form-control" id="purchase_item_name" name="purchase_item_name" list="itemNamesPurchase" value="<?php echo htmlspecialchars($purchaseFilters['item_name']); ?>">
                                        <datalist id="itemNamesPurchase">
                                            <?php while($row = $purchaseItemNames->fetch_assoc()): ?>
                                                <option value="<?= htmlspecialchars($row['item_name']) ?>">
                                            <?php endwhile; ?>
                                        </datalist>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="purchase_category_id">Category</label>
                                        <select class="form-control" id="purchase_category_id" name="purchase_category_id">
                                            <option value="">Select Category</option>
                                            <?php
                                            // Reset categories for purchase filters
                                            $categories->data_seek(0);
                                            while($category = $categories->fetch_assoc()): ?>
                                                <option value="<?php echo $category['category_id']; ?>" <?php if($category['category_id'] == $purchaseFilters['category_id']) echo 'selected'; ?>>
                                                    <?php echo $category['category_name']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="purchase_date">Purchase Date</label>
                                        <input type="date" class="form-control" id="purchase_date" name="purchase_date" value="<?php echo htmlspecialchars($purchaseFilters['purchase_date']); ?>">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Purchase Management Table -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Purchase Management</h3>
                        </div>
                        <div class="card-body">
                            <table class="table nowrap" id="purchaseTable">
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
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $purchaseResults->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['purchase_id'] ?></td>
                                        <td><?= $row['purchase_category_name'] ?></td>
                                        <td><?= $row['item_name'] ?></td>
                                        <td><?= $row['item_code'] ?></td>
                                        <td><?= $row['variation_type'] ?></td>
                                        <td><?= $row['variation_value'] ?></td>
                                        <td class="font-weight-bold"><?= $row['quantity_purchased'] ?></td>
                                        <td><?php echo empty($row['invoice_number']) ? 'NA' : $row['invoice_number']; ?></td>
                                        <td>
                                            <?php if (empty($row['attachment'])) : ?>
                                                NA
                                            <?php elseif (pathinfo($row['attachment'], PATHINFO_EXTENSION) === 'pdf') : ?>
                                                <a href="../assets/uploads/<?= $row['attachment'] ?>" class="text-dark" target="_blank">View PDF</a>
                                            <?php else : ?>
                                                <a href="../assets/uploads/<?= $row['attachment'] ?>" class="text-dark" data-lightbox="attachments" data-title="Attachment">View</a>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d-M-Y', strtotime($row['purchase_date'])); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require('models/add_order_model.php'); ?>
<?php require('models/order_details_modal.php'); ?>
<?php require('includes/footer.php'); ?>
