<?php
$current_page = "Worker Attendance";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"> Manage Worker Attendance</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Manage Worker Attendance</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Section -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">
                                    <h3 class="card-title">Attendance Details</h3>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-md add-button curve-card" data-toggle="modal" data-target="#add_attendance_modal">
                                        <i class="fa fa-plus" aria-hidden="true"></i> Record Attendance
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table class="table nowrap" id="attendance_table">
                                <thead>
                                    <tr>
                                        <th>Worker ID</th>
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>Working Hours</th>
                                        <th>Working Type</th>
                                        <th>Lot Number</th>
                                        <th>Remarks</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Fetch attendance records from the database
                                    $sql = "SELECT wa.working_type, wa.id, w.name, wa.attendance_date, wa.attendance_status, wa.remarks,attendance_type,lot_number
                                            FROM worker_attendance wa
                                            JOIN workers w ON wa.worker_id = w.id
                                            ORDER BY wa.attendance_date DESC";
                                    $result = $conn->query($sql);

                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {
                                    ?>
                                            <tr>
                                                <td><?= $row['id'] ?></td>
                                                <td><?= date('d-M-Y', strtotime($row['attendance_date'])) ?></td>
                                                <td><?= htmlspecialchars($row['name']) ?></td>
                                                <td><?= $row['attendance_status'] ?>(<?= $row['attendance_type'] ?>)</td>
                                                <td>
                                                    <?php
                                                    if ($row['working_type'] == 'Growing Done') {
                                                        echo 'Sorting';
                                                    } elseif ($row['working_type'] == 'Germinated') {
                                                        echo 'Moved For Growing & Caring';
                                                    } else {
                                                        // If none of the conditions match, you can display the original value or leave it empty
                                                        echo $row['working_type'];
                                                    }
                                                    ?>
                                                </td>

                                                <td><?= $row['lot_number'] ? htmlspecialchars($row['lot_number']) : 'N/A'; ?></td>
                                                <td><?= $row['remarks'] ? htmlspecialchars($row['remarks']) : 'N/A'; ?></td>
                                                <td>
                                                    <!-- Edit attendance -->
                                                    <a href="edit_attendance.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm rounded-pill">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>

                                                    <a class="btn btn-danger btn-sm rounded-pill delete-btn" href="#" data-id="<?= $row['id'] ?>" data-toggle="tooltip" data-placement="top" title="Delete">
                                                        <i class="fa fa-trash fs-18"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='6'>No attendance records found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Add Attendance Modal -->
    <div class="modal fade" id="add_attendance_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content card card-outline card-primary card-outline curve-card">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Record Worker Attendance</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="actions/store/worker_attendance.php" method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <input type="hidden" name="lot_sg_id" id="lot_sg_id" value="">
                            <input type="hidden" name="lot_gcs_id" id="lot_gcs_id" value="">

                            <label for="attendance_date">Date</label>
                            <input type="date" name="attendance_date" id="attendance_date" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="worker_id">Worker</label>
                            <select name="worker_ids[]" id="worker_id" class="form-control select2" multiple="multiple" required>
                                <option value="">Select Workers</option>
                                <?php
                                // Fetch workers for the dropdown
                                $worker_sql = "SELECT id, name FROM workers";
                                $worker_result = $conn->query($worker_sql);
                                while ($worker = $worker_result->fetch_assoc()) {
                                    echo "<option value='{$worker['id']}' data-name='{$worker['name']}'>{$worker['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="working_type">Working Type</label>
                            <select name="working_type" id="working_type" class="form-control" required>
                                <option value="">Select Working Type</option>
                                <option value="Sowing">Sowing</option>
                                <option value="Germinated">Moved For Growing and Carrying</option>
                                <option value="Growing Done">Sorting</option>
                            </select>
                        </div>
                        <!-- Lot Dropdown (will be populated dynamically) -->
                        <div class="form-group">
                            <label for="lot_id">Lot Number</label>
                            <select name="lot_id" id="lot_id" class="form-control select2" required>
                                <option value="">Select Lot Number</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="attendance_type">Attendance Type</label>
                            <select name="attendance_type" id="attendance_type" class="form-control">
                                <option value="">Select Type</option>
                                <option value="Full Day">Full Day</option>
                                <option value="Half Day">Half Day</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="remarks">Remarks</label>
                            <textarea name="remarks" id="remarks" class="form-control" rows="3"></textarea>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">Save Attendance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


</div>

<?php require('includes/footer.php'); ?>
<script src="ajax/store/update_status.js"></script>
<script src="ajax/store/manage_job.js"></script>
<script src="ajax/store/delete_item_master.js"></script>

<script>
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        let attendanceId = $(this).data('id');
        if (confirm('Are you sure you want to delete this record?')) {
            $.ajax({
                url: 'actions/store/delete_attendance.php',
                type: 'POST',
                data: {
                    id: attendanceId
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Attendance record deleted successfully!',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    location.reload(); // Reload the page or update the table dynamically
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed to delete the attendance record!',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        }
    });

    // Check if the session variable for status is set
    <?php
    if (isset($_SESSION['status'])) {
    ?>

        // Display the appropriate SweetAlert message based on the status
        <?php
        if ($_SESSION['status_code'] == 'success') {
        ?>
            swal.fire("Success", "<?php echo $_SESSION['status']; ?>", "success");
        <?php
        } else if ($_SESSION['status_code'] == 'error') {
        ?>
            swal.fire("Error", "Error: <?php echo $_SESSION['status']; ?>", "error");
        <?php
        }
        ?>

        // Unset the session variable after displaying the alert
        <?php
        unset($_SESSION['status']);
        unset($_SESSION['status_code']);
        ?>

    <?php
    }
    ?>
</script>

</body>

</html>


<script>
    $(document).ready(function() {
        // Initialize Select2 on the Lot dropdown
        $('#lot_id').select2({
            dropdownParent: $('#add_attendance_modal') // Replace with your modal ID
        });

        // When form is submitted, collect worker names and add to the hidden input
        $('#submitBtn').on('click', function(e) {
            var selectedWorkerIds = $('#worker_id').val(); // Get selected worker IDs
            var workerNames = [];

            // Loop through the selected options and collect names
            $('#worker_id option:selected').each(function() {
                workerNames.push($(this).data('name')); // Push name using data-name attribute
            });

            // Set the worker names in the hidden input
            $('#worker_names').val(workerNames.join(', ')); // Join names with commas

            // Continue with form submission
        });

        // Function to update Lot dropdown based on working type
        $('#working_type').on('change', function() {
            var workingType = $(this).val();
            var queryUrl = '';

            // Set the query URL based on selected working type
            if (workingType === 'Sowing') {
                queryUrl = 'actions/store/get_log_numbers_for_attendance.php?status=Sowing';
            } else if (workingType === 'Germinated') {
                queryUrl = 'actions/store/get_log_numbers_for_attendance.php?status=Germinated';
            } else if (workingType === 'Growing Done') {
                queryUrl = 'actions/store/get_log_numbers_for_attendance.php?status=Growing Done';
            }

            // If a working type is selected, fetch data for the lot dropdown
            if (queryUrl) {
                $.ajax({
                    url: queryUrl,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        console.log('response', response);
                        var options = '<option value="">Select Lot</option>'; // Reset options

                        // Loop through the response and create options
                        $.each(response, function(index, lot) {

                            // Format the option text (lot_no with formatted date)
                            options += '<option value="' + lot.lot_no + '" data-lot-sg-id="' + lot.lot_sg_id + '" data-lot-gcs-id="' + lot.lot_gcs_id + '">' + lot.lot_no + ' - ' + lot.item_name + '</option>';
                        });

                        // Populate the lot dropdown
                        $('#lot_id').html(options);
                        $('#lot_id').trigger('change'); // Trigger Select2 refresh
                    },
                    error: function() {
                        alert('Error fetching data.');
                    }
                });
            } else {
                $('#lot_id').html('<option value="">Select Lot</option>'); // Reset Lot dropdown if no working type selected
                $('#lot_sg_id').val(''); // Clear hidden lot_sg_id input if no working type is selected
                $('#lot_gcs_id').val(''); // Clear hidden lot_sg_id input if no working type is selected

            }
        });
        // Function to update the hidden lot_sg_id when a lot is selected
        $('#lot_id').on('change', function() {
            // Get the selected option's data-lot-sg-id attribute
            var lotSgId = $('#lot_id option:selected').data('lot-sg-id');
            var lotGcsId = $('#lot_id option:selected').data('lot-gcs-id');

            // Update the hidden input field with the corresponding lot_sg_id
            $('#lot_sg_id').val(lotSgId);
            $('#lot_gcs_id').val(lotGcsId);
        });

    });
</script>