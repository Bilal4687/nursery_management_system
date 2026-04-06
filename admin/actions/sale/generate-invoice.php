<?php
require '../../../config/database.php';

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
    
  
    $query = "SELECT * FROM orders WHERE order_id = ?";
    
   
    
    // Sample data (replace with actual fetched data)
    $order_details = array(
        'order_id' => $result['order_id'],
        'customer_name' => $result['customer_name'],
        // Add more order details as needed
    );

    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Invoice</title>
        <!-- Include any CSS styling for the invoice here -->
    </head>
    <body>
        <h1>Invoice</h1>
        <p>Order ID: <?php echo $order_details['order_id']; ?></p>
        <p>Customer Name: <?php echo $order_details['customer_name']; ?></p>
        <!-- Output more invoice details here -->
    </body>
    </html>
    <?php
} else {
    // Redirect the user or display an error message if order_id is not provided
    // For example:
    // header("Location: error.php");
    // exit;
    echo "Error: Order ID not provided.";
}
?>
