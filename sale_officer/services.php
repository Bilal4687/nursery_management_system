<?php $current_page = "Services"; // Set the current page title
require('includes/header.php'); ?>

<!-- Navbar -->
<?php require('includes/navbar.php');  ?>
<!-- /.navbar -->
<!-- Main Sidebar Container -->
<?php require('includes/sidebar.php');  ?>
<!-- /.sidebar -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= $current_page ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active"><?= $current_page ?></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">

                <!-- /.col -->
                <div class="col-md-12">
                    <div class="card curve-card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#tableList"
                                        data-toggle="tab">Services
                                    </a></li>

                                <!-- <li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">Settings</a>
                                </li> -->
                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="active tab-pane" id="tableList">
                                <?php
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0; // Check if an ID is provided

    // Initialize variables for the form
    $service_name = "";
    $form_action = "actions/save_service.php"; // Default action for adding
    $button_text = "Add";

    if ($id > 0) {
        // Edit mode - Fetch service details
        $sql = "SELECT * from services WHERE service_id = $id";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $row = mysqli_fetch_assoc($result);
            $service_name = $row['service_name'];
            $form_action = "actions/save_service.php?id=" . $id; // Action for updating
            $button_text = "Update";
        } else {
            // Handle error
        }
    }
    ?>

                                <form action="<?php echo $form_action; ?>" method="post">
                                    <?php if ($id > 0) : ?>
                                    <input type="hidden" name="service_id" value="<?php echo $id; ?>">
                                    <?php endif; ?>
                                    <div class="row justify-content-around">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="service_name">Service Name</label>
                                                <div class="d-flex">
                                                    <input type="text" class="form-control flex-grow-1"
                                                        name="service_name" id="service_name"
                                                        value="<?php echo $service_name; ?>" required>
                                                    <button type="submit"
                                                        class="btn my-btn-primary-color ml-2 curve-card "><?php echo $button_text; ?></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <table id="example1" class="table table-bordered table-striped text-center no-border">
                                    <thead>
                                        <tr>
                                            <th>Service Id</th>
                                            <th>Service Name</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
            // Fetch the list of services from the database and display them in the table
            $query = "SELECT service_id, service_name FROM services";
            $result = mysqli_query($conn, $query);

            while ($row = mysqli_fetch_assoc($result)) {
                $serviceId = $row['service_id'];
                $serviceName = $row['service_name'];
                ?>
                                        <tr>
                                            <td><?php echo $serviceId; ?></td>
                                            <td><?php echo $serviceName; ?></td>
                                            <td class="project-actions text-center">
                                                <a class="btn btn-info btn-sm rounded-pill"
                                                    href="services.php?id=<?php echo $serviceId; ?>">
                                                    <i class="fa fa-pencil fs-18"></i>
                                                </a>
                                                <a class="btn btn-danger btn-sm rounded-pill delete-service"
                                                    data-serviceid="<?php echo $serviceId; ?>">
                                                    <i class="fa fa-trash fs-18"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php
            }
            ?>
                                    </tbody>
                                </table>
                            </div>
                        </div><!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->


<?php require('includes/footer.php');  ?>


<script src="ajax/delete_service.js"></script>
<script>
    // Check if the session variable for status is set
    <?php
    if (isset($_SESSION['status'])) {
    ?>
    
    // Display the appropriate alert message based on the status
    <?php
        if ($_SESSION['status_code'] == 'success') {
    ?>
    toastr.success("<?php echo $_SESSION['status']; ?>");
    <?php
        } else if ($_SESSION['status_code'] == 'error') {
    ?>
    toastr.error("Error: <?php echo $_SESSION['status']; ?>");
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
