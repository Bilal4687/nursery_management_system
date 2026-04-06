<?php
// Include your database connection file here
include '../../../config/database.php';
$lot_sg_id = $_GET['id']; 

// Query to fetch worker records
$query = "SELECT * FROM lot_sg__worker WHERE lot_sg_id = $lot_sg_id;";
$result = mysqli_query($conn, $query);

// Check if there are any workers
if (mysqli_num_rows($result) > 0) {
    $sr_w = 1;
    // Output data of each worker
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<tr>';
        echo '<td>' . $sr_w++ . '</td>'; // Assuming worker_id is the primary key
        echo '<td><b>' . $row['worker_name'] . '</b></td>';
        echo '<td><b> <span class="badge badge-secondary">' . $row['lot_status'] . '</span></b></td>';
        echo '<td>' . $row['working_date'] . '</td>';
        echo '<td>' . $row['working_hr'] . '</td>';
        echo '<td>';
        echo '<a href="supervisor_sg_edit_worker.php?id=' . $row['worker_id'] . '&lot_id='. $row['lot_sg_id'] .'" class="btn btn-primary">Edit</a>';
        echo '<a href="delete_worker.php?worker_id=' . $row['worker_id'] . '&lot_sg_id=' . $lot_sg_id . '" class="btn btn-danger">Delete</a>';
        echo '</td>';
        echo '</tr>';
    }
} else {
    echo '<tr><td colspan="6">No workers found</td></tr>';
}

// Close the database connection
mysqli_close($conn);
?>
