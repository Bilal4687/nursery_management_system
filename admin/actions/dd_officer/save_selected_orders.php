<?php
include '../../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_ids'])) {
    // Save the selected order IDs into the session
    $_SESSION['selected_order_ids'] = $_POST['order_ids'];
    // print_r($_SESSION['selected_order_ids']);
    // Redirect to the generate_invoice.php page
    header("Location: ../../dd_officer_invoice.php");
    exit();
} else {
    // If no orders are selected, redirect back to the order list
    header("Location: dd_officer_order_list.php");
    exit();
}
