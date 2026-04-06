<?php
 require_once '../../../../config/database.php';
 
if (isset($_POST['category_id'])) {
    $category_id = $_POST['category_id'];
    
    // SQL query to fetch seed varieties
    $sql = "SELECT item_id, item_name FROM items_master WHERE category_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $options = '<option disabled selected>Select Variety</option>';
    while ($row = $result->fetch_assoc()) {
        $options .= "<option value='" . $row['item_id'] . "'>" . $row['item_name'] . "</option>";
    }

    echo $options;

    $stmt->close();
}

$conn->close();
?>
