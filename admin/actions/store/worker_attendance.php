<?php
require_once '../../../config/database.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $worker_ids = $_POST['worker_ids'];  // Array of selected worker IDs

    $attendance_status = $_POST['attendance_status'];
    $attendance_type = $_POST['attendance_type'];
    $remarks = $_POST['remarks'];
    $attendance_date = $_POST['attendance_date'];
    $lot_number = $_POST['lot_id'];
    $working_type = $_POST['working_type'];

    $lot_sg_id = $_POST['lot_sg_id'];
    $lot_gcs_id = $_POST['lot_gcs_id'];
    // Flag to check if any insertion failed
    $insert_failed = false;

    // Loop through worker IDs to insert attendance
    foreach ($worker_ids as $worker_id) {

        // Fetch the worker name from the workers table using the worker ID
        $worker_name_sql = "SELECT name FROM workers WHERE id = '$worker_id'";
        $worker_name_result = $conn->query($worker_name_sql);

        if ($worker_name_result && $worker_name_result->num_rows > 0) {
            // Fetch the worker's name
            $worker_name_row = $worker_name_result->fetch_assoc();
            $worker_name = $worker_name_row['name'];
        } else {
            // If worker name is not found, skip this worker and continue the loop
            continue;
        }

        // Insert attendance record for each worker
        $attendance_sql = "INSERT INTO worker_attendance 
        (worker_id, attendance_date, attendance_status, attendance_type, remarks, lot_number, working_type) 
        VALUES ('$worker_id', '$attendance_date', '$attendance_status', '$attendance_type', '$remarks', '$lot_number', '$working_type')";

        if (!$conn->query($attendance_sql)) {
            // If query fails, set flag to true
            $insert_failed = true;
            break;
        }
        // Check the working_type and insert into the corresponding table
        if ($working_type == 'Sowing') {
            // Insert into lot_sg_worker
            $lot_sg_worker_sql = "INSERT INTO lot_sg__worker (lot_no, lot_sg_id, lot_status, worker_name, working_date, working_hr) VALUES ('$lot_number', '$lot_sg_id', '$working_type', '$worker_name', '$attendance_date', '$attendance_type')";

            if (!$conn->query($lot_sg_worker_sql)) {
                $insert_failed = true;
                break;
            }
        } elseif ($working_type == 'Germinated' || $working_type == 'Growing Done') {
            $status = '';
            if ($working_type == 'Germinated') {
                $status = 'Growing & Caring';
            } else {
                $status = 'Sorting';
            }
            // If the working type is 'Growing Done', fetch the sorting_id from lot_sorting table
            $sorting_id = NULL; // Default to NULL
            if ($working_type == 'Growing Done') {
                // Query to fetch the sorting_id based on lot_gcs_id
                $sorting_sql = "SELECT sorting_id FROM lot_sorting WHERE lot_gcs_id = '$lot_gcs_id' LIMIT 1";
                $sorting_result = $conn->query($sorting_sql);

                if ($sorting_result && $sorting_result->num_rows > 0) {
                    // If sorting_id is found, fetch it
                    $sorting_row = $sorting_result->fetch_assoc();
                    $sorting_id = $sorting_row['sorting_id'];
                } else {
                    // If no sorting_id is found, leave it as NULL
                    $sorting_id = NULL;
                }
            }
            // Insert into lot_gcs_worker with sorting_id (if any)
            $lot_gcs_worker_sql = "INSERT INTO lot_gcs__worker (lot_no, lot_gcs_id, worker_name, working_hours, working_date, phase, sorting_id) 
            VALUES ('$lot_number', '$lot_gcs_id', '$worker_name', '$attendance_type', '$attendance_date', '$status', '$sorting_id')";

            if (!$conn->query($lot_gcs_worker_sql)) {
                $insert_failed = true;
                break;
            }
        }
    }

    // Set session message based on success or failure
    if ($insert_failed) {
        $_SESSION['message'] = [
            'type' => 'error',
            'content' => 'Error: Failed to record attendance for some workers.'
        ];
    } else {
        $_SESSION['message'] = [
            'type' => 'success',
            'content' => 'Attendance successfully recorded for the selected workers.'
        ];
    }

    // Redirect to the previous page to avoid re-submission
    header('Location: ../../worker_attendance.php');
    exit;
}
