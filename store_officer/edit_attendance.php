<?php
ob_start(); // Start output buffering
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Check if the ID is provided via the GET method
if (isset($_GET['id'])) {
    $attendance_id = $_GET['id'];
    
    // Fetch the existing attendance record from the database
    $sql = "SELECT wa.id, wa.worker_id, wa.attendance_date, wa.attendance_status, wa.attendance_type, wa.remarks, wa.lot_number, wa.working_type, w.name 
            FROM worker_attendance wa
            JOIN workers w ON wa.worker_id = w.id
            WHERE wa.id = $attendance_id";
    
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $attendance = mysqli_fetch_assoc($result);
    } else {
        // If the record is not found, redirect to the attendance page with an error
        $_SESSION['status'] = "Attendance record not found!";
        $_SESSION['status_code'] = 'error';
        header('Location: worker_attendance.php');
        exit();
    }
} else {
    // If the ID is not provided, redirect to the attendance page with an error
    $_SESSION['status'] = "Invalid request!";
    $_SESSION['status_code'] = 'error';
    header('Location: worker_attendance.php');
    exit();
}

// Handle the form submission and update the record
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $worker_id = $_POST['worker_id'];
    $attendance_date = $_POST['attendance_date'];
    $attendance_status = $_POST['attendance_status'];
    $attendance_type = $_POST['attendance_type'];
    $remarks = $_POST['remarks'];
    $lot_number = $_POST['lot_number'];
    $working_type = $_POST['working_type'];

    // Update the attendance record in the database
    $update_sql = "UPDATE worker_attendance SET 
                   worker_id = '$worker_id', 
                   attendance_date = '$attendance_date', 
                   attendance_status = '$attendance_status', 
                   attendance_type = '$attendance_type', 
                   remarks = '$remarks', 
                   lot_number = '$lot_number', 
                   working_type = '$working_type' 
                   WHERE id = $attendance_id";

    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['status'] = "Attendance updated successfully!";
        $_SESSION['status_code'] = 'success';
        header('Location: worker_attendance.php');
        exit();
    } else {
        $_SESSION['status'] = "Error updating attendance!";
        $_SESSION['status_code'] = 'error';
    }
}
ob_end_flush(); // Flush the output buffer at the end
?>


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Worker Attendance</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Edit Worker Attendance</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Attendance Section -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Edit Attendance for <?= htmlspecialchars($attendance['name']) ?></h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="edit_attendance.php?id=<?= $attendance_id ?>" method="POST">
                                <div class="form-group">
                                    <label for="worker_id">Select Worker</label>
                                    <select name="worker_id" id="worker_id" class="form-control" required>
                                        <option value="">Select Worker</option>
                                        <?php
                                        // Fetch workers for the dropdown
                                        $worker_sql = "SELECT id, name FROM workers";
                                        $worker_result = $conn->query($worker_sql);
                                        while ($worker = $worker_result->fetch_assoc()) {
                                            $selected = ($worker['id'] == $attendance['worker_id']) ? 'selected' : '';
                                            echo "<option value='{$worker['id']}' $selected>{$worker['name']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="attendance_date">Date</label>
                                    <input type="date" name="attendance_date" id="attendance_date" class="form-control" value="<?= $attendance['attendance_date'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="attendance_status">Attendance Status</label>
                                    <select name="attendance_status" id="attendance_status" class="form-control" required>
                                        <option value="Present" <?= ($attendance['attendance_status'] == 'Present') ? 'selected' : '' ?>>Present</option>
                                        <option value="Absent" <?= ($attendance['attendance_status'] == 'Absent') ? 'selected' : '' ?>>Absent</option>
                                        <option value="On Leave" <?= ($attendance['attendance_status'] == 'On Leave') ? 'selected' : '' ?>>On Leave</option>
                                        <option value="Half Day" <?= ($attendance['attendance_status'] == 'Half Day') ? 'selected' : '' ?>>Half Day</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="attendance_type">Attendance Type</label>
                                    <select name="attendance_type" id="attendance_type" class="form-control" required>
                                        <option value="Full Day" <?= ($attendance['attendance_type'] == 'Full Day') ? 'selected' : '' ?>>Full Day</option>
                                        <option value="Half Day" <?= ($attendance['attendance_type'] == 'Half Day') ? 'selected' : '' ?>>Half Day</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="remarks">Remarks</label>
                                    <textarea name="remarks" id="remarks" class="form-control" rows="3"><?= htmlspecialchars($attendance['remarks']) ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="lot_number">Lot Number</label>
                                    <select name="lot_number" id="lot_number" class="form-control select2" required>
                                        <option value="">Select Lot Number</option>
                                        <?php
                                        // Fetch lot numbers dynamically from the database
                                        $lot_sql = "SELECT lot_no FROM lot_sg"; // Replace with your actual table and column
                                        $lot_result = $conn->query($lot_sql);
                                        while ($lot = $lot_result->fetch_assoc()) {
                                            // Preselect the lot number based on the current attendance
                                            $selected = ($attendance['lot_number'] == $lot['lot_no']) ? 'selected' : '';
                                            echo "<option value='{$lot['lot_no']}' $selected>{$lot['lot_no']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="working_type">Working Type</label>
                                    <select name="working_type" id="working_type" class="form-control" required>
                                        <option value="Normal" <?= ($attendance['working_type'] == 'Normal') ? 'selected' : '' ?>>Normal</option>
                                        <option value="Overtime" <?= ($attendance['working_type'] == 'Overtime') ? 'selected' : '' ?>>Overtime</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">Update Attendance</button>
                                    <a href="worker_attendance.php" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>

<script>
    // Initialize Select2 for Lot Number dropdown
    $(document).ready(function() {
        $('#lot_number').select2();
    });
</script>

</body>

</html>