<?php
$current_page = "worker_management";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Ensure a database connection is established

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Manage Workers</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="worker
                        _management.php" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Edit Worker</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- curve-card -->
    <section class="content">

        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">
                                    <h3 class="card-title">Edit Worker Details</h3>
                                </div>
                            </div>
                        </div>

                        <?php
                        // Fetch data for the selected worker
                        if (isset($_GET['id'])) {
                            $workerId = intval($_GET['id']);
                            $sql = "SELECT id, name, contact, aadhar_no FROM workers WHERE id = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("i", $workerId);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows == 1) {
                                $row = $result->fetch_assoc();
                            } else {
                                $_SESSION['status'] = "Worker not found.";
                                $_SESSION['status_code'] = "error";
                                header('Location: worker_management.php');
                                exit();
                            }
                        } else {
                            $_SESSION['status'] = "Invalid request.";
                            $_SESSION['status_code'] = "error";
                            header('Location: worker_management.php');
                            exit();
                        }
                        ?>

                        <div class="card-body">
                            <!-- Form to edit worker details -->
                            <form action="actions/supervisor_sg/edit_worker.php" method="post">
                                <input type="hidden" class="form-control" name="worker_id" value="<?= htmlspecialchars($row['id']); ?>" required>
                                
                                <div class="form-group">
                                    <label for="name">Worker Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($row['name']); ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="contact">Contact (Optional)</label>
                                    <input type="text" class="form-control" id="contact" name="contact" value="<?= htmlspecialchars($row['contact']); ?>">
                                </div>

                                <div class="form-group">
                                    <label for="aadhar_no">Aadhar No (Optional)</label>
                                    <input type="text" class="form-control" id="aadhar_no" name="aadhar_no" value="<?= htmlspecialchars($row['aadhar_no']); ?>">
                                </div>

                                <button type="submit" class="btn add-button curve-card">Save Changes</button>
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
    // Display SweetAlert messages if the session status is set
    <?php
    if (isset($_SESSION['status'])) {
    ?>
        <?php if ($_SESSION['status_code'] == 'success') { ?>
            swal.fire("Success", "<?php echo $_SESSION['status']; ?>", "success");
        <?php } else if ($_SESSION['status_code'] == 'error') { ?>
            swal.fire("Error", "<?php echo $_SESSION['status']; ?>", "error");
        <?php } ?>
        <?php
        unset($_SESSION['status']);
        unset($_SESSION['status_code']);
        ?>
    <?php
    }
    ?>
</script>
