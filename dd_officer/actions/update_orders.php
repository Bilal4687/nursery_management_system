<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include_once "../../config/database.php";

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Collect all POST data
    $order_id = $_POST['order_id'] ?? '';
    $lot_nos = $_POST['lot_no'] ?? [];
    $total_alloted_trays = $_POST['total_alloted_trays'] ?? '';
    $sum_quality_a = $_POST['sum_quality_a'] ?? [];
    $sum_quality_b = $_POST['sum_quality_b'] ?? [];
    $totalsum = $_POST['totalsum'] ?? [];
    $lot_sale = $_POST['lot_sale'] ?? [];
    $sorting_ids = $_POST['sorting_ids'] ?? [];

    if (empty($order_id) || empty($lot_nos) || empty($sorting_ids)) {
        echo "Error: Required fields are missing.";
        exit();
    }

    if ($total_alloted_trays <= 0) {
        echo "Error: Total allotted trays should be greater than 0.";
        exit();
    }

    // ==========================================
    // STEP 1️⃣ Update lot_sorting table
    // ==========================================
    $updateSql = "UPDATE lot_sorting 
                  SET sorttrays = IF(sorttrays IS NULL, ?, sorttrays),
                      avail = ?, 
                      quality_a = ?, 
                      quality_b = ?, 
                      lot_status = ? 
                  WHERE sorting_id = ?";
    $updateStmt = $conn->prepare($updateSql);
    if (!$updateStmt) {
        echo "Error preparing update statement: " . $conn->error;
        exit();
    }

    foreach ($lot_nos as $key => $lot_no) {
        $lot_sale_val = intval($lot_sale[$key] ?? 0);
        if ($lot_sale_val <= 0) continue; // only process used lots

        $sum_quality_a_int = intval($sum_quality_a[$key] ?? 0);
        $sum_quality_b_int = intval($sum_quality_b[$key] ?? 0);

        // Calculate new available stock
        if ($sum_quality_a_int + $sum_quality_b_int == $lot_sale_val) {
            $quality_a = 0;
            $quality_b = 0;
        } else {
            $quality_a = max(0, $sum_quality_a_int - $lot_sale_val);
            $quality_b = $sum_quality_b_int;
        }

        $sorttrays = $sum_quality_a_int . "," . $sum_quality_b_int;
        $avail = ($quality_a == 0 && $quality_b == 0) ? 'No' : 'Yes';
        $lot_status = ($quality_a == 0 && $quality_b == 0) ? 'Delivered' : 'Ready To Dispatch';
        $sorting_id = intval($sorting_ids[$key]);

        $updateStmt->bind_param("ssissi", $sorttrays, $avail, $quality_a, $quality_b, $lot_status, $sorting_id);
        $updateStmt->execute();

        if ($updateStmt->error) {
            echo "Error updating lot_sorting: " . $updateStmt->error;
            exit();
        }
    }
    $updateStmt->close();

    // ==========================================
    // STEP 2️⃣ Existing behavior: insert into delivery table
    // ==========================================
    $changed_lot_nos = [];
    foreach ($lot_nos as $key => $lot_no) {
        if (intval($lot_sale[$key] ?? 0) > 0) {
            $changed_lot_nos[] = $lot_no;
        }
    }

    $lot_nos_csv = implode(',', array_unique($changed_lot_nos));
    $sorting_ids_csv = implode(',', array_unique($sorting_ids));

    $insertSql = "INSERT INTO delivery (order_id, lot_nos, total_alloted_trays, sorting_ids, delivery_status)
                  VALUES (?, ?, ?, ?, 'Pending')";
    $insertStmt = $conn->prepare($insertSql);
    if (!$insertStmt) {
        echo "Error preparing insert statement: " . $conn->error;
        exit();
    }

    $insertStmt->bind_param("isss", $order_id, $lot_nos_csv, $total_alloted_trays, $sorting_ids_csv);
    $insertStmt->execute();

    if ($insertStmt->affected_rows <= 0) {
        echo "Error inserting into delivery: " . $insertStmt->error;
        exit();
    }

    // Get the new delivery_id
    $delivery_id = $conn->insert_id;
    $insertStmt->close();

    // ==========================================
    // STEP 3️⃣ ✅ NEW FEATURE: insert into delivery_mapping
    // ==========================================
    // (This is the new detailed record of which lot gave how many trays)
    $mappingSql = "INSERT INTO delivery__mapping (delivery_id, sorting_id, lot_no, tray_assigned)
                   VALUES (?, ?, ?, ?)";
    $mappingStmt = $conn->prepare($mappingSql);
    if (!$mappingStmt) {
        echo "Error preparing delivery__mapping statement: " . $conn->error;
        exit();
    }

    foreach ($lot_nos as $key => $lot_no) {
        $lot_sale_val = intval($lot_sale[$key] ?? 0);
        if ($lot_sale_val <= 0) continue; // skip empty rows

        $sorting_id = intval($sorting_ids[$key]);
        $mappingStmt->bind_param("iisi", $delivery_id, $sorting_id, $lot_no, $lot_sale_val);
        $mappingStmt->execute();

        if ($mappingStmt->error) {
            echo "Error inserting mapping: " . $mappingStmt->error;
            exit();
        }
    }
    $mappingStmt->close();

    // ==========================================
    // STEP 4️⃣ Update order status
    // ==========================================
    $updateOrderSql = "UPDATE orders SET order_status = 'Dispatched' WHERE order_id = ?";
    $updateOrderStmt = $conn->prepare($updateOrderSql);
    if (!$updateOrderStmt) {
        echo "Error preparing order update: " . $conn->error;
        exit();
    }

    $updateOrderStmt->bind_param("i", $order_id);
    $updateOrderStmt->execute();

    if ($updateOrderStmt->error) {
        echo "Error updating order: " . $updateOrderStmt->error;
        exit();
    }
    $updateOrderStmt->close();

    // ==========================================
    // STEP 5️⃣ Redirect back
    // ==========================================
    header("Location: ../orders.php");
    exit();
} else {
    echo "Form submission error.";
}
?>
