<?php $current_page = "Team"; // Set the current page title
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
                        <li class="breadcrumb-item "><a class="text-dark" href="#">Home</a></li>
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
                                <li class="nav-item"><a class="nav-link active" href="#tableList" data-toggle="tab">Teams
                                    </a></li>
                                <li class="nav-item"><a class="nav-link" href="#addForm" data-toggle="tab">Add
                                        Team</a>
                                </li>

                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="active tab-pane" id="tableList">

                                    <table id="example1" class="table table-bordered table-striped text-center no-border">
                                        <thead>
                                            <tr>
                                                <th>user_id</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Role</th>
                                                <th>Password</th>
                                                <th>Phone</th>
                                                <th>Date Of Birth</th>
                                                <th>Profile</th>
                                                <th>Aadhar No</th>
                                                <th>PAN No</th>
                                                <th>Aadhar Photo</th>
                                                <th>PAN Photo</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
        // Fetch the list of services from the database and display them in the table
        $query = "SELECT *  FROM users";
        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
                                            <tr>
                                                <td><?= $row['user_id']; ?></td>
                                                <td><?= $row['username']; ?></td>
                                                <td><?= $row['email']; ?></td>
                                                <td><b><?= $row['user_type']; ?></b></td>
                                                <td><?= $row['password']; ?></td>
                                                <td><?= $row['phone']; ?></td>
                                                <td><?= $row['DOB']; ?></td>
                                                <td><img src="<?= BASE_URL ?>assets/uploads/<?= $row['avatar']; ?>" alt="Product 1" class="img-circle img-size-64 mr-2" loading="lazy"></td>
                                                <td><?= $row['AadharNo']; ?></td>
                                                <td><?= $row['PanNo']; ?></td>
                                                <td><img src="<?= BASE_URL ?>assets/uploads/<?= $row['Adhar_img']; ?>" alt="Aadhar Image" class="img-thumbnail" width="100"></td>
                                                <td><img src="<?= BASE_URL ?>assets/uploads/<?= $row['PAN_img']; ?>" alt="PAN Image" class="img-thumbnail" width="100"></td>
                                                <td><span class="badge <?= $row['status']=='Active' ? 'bg-success' : 'bg-danger'?>"><?= $row['status']; ?></span>
                                                </td>

                                                <td class="project-actions text-center">
                                                    <a class="btn btn-info btn-sm rounded-pill" href="edit-team.php?id=<?= $row['user_id']; ?>">
                                                        <i class="fa fa-pencil fs-18"></i>
                                                    </a>
                                                    <a class="btn btn-danger btn-sm rounded-pill delete-team" data-serviceid="<?= $row['user_id']; ?>">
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
                                <div class="tab-pane" id="addForm">
                                    <form action="actions/save_users.php" method="post" enctype="multipart/form-data">

                                        <div class="card-header ">
                                            <h3 class="card-title text-center">
                                                <i class="fa-solid fa-users"></i>
                                                <strong> Add New User:</strong>
                                            </h3>
                                        </div>
                                        <div class="card-body">

                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Team Member Name</label>
                                                <input type="hidden" name="form_type" value="add_members">

                                                <input type="text" class="form-control" name="username" id="username" required>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Email</label>
                                                        <input type="email" class="form-control" name="email" id="email" required>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group">
                                                        <label class="">Date Of Birth</label>
                                                        <input type="date" class="form-control" name="DOB" required="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Phone</label>

                                                        <input type="tel" class="form-control" name="phone" id="phone" required>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Password (min. 6 characters)</label>
                                                        <input type="text" class="form-control" name="password" id="password" minlength="6" required>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label for="" class="control-label">User Role</label>
                                                <select name="role" id="role" class="custom-select custom-select">
                                                    <option value="Artist">Artist</option>
                                                    <option value="Production Head">Production Head</option>
                                                    <option value="Manager">Manager</option>
                                                    <option value="Accountant">Accountant</option>
                                                    <option value="Admin">Admin</option>


                                                </select>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Aadhar No </label>
                                                        <input type="text" class="form-control" name="AadharNo" id="AadharNo" maxlength="12">
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group">
                                                        <label for="exampleInputEmail1">Pan No </label>
                                                        <input type="text" class="form-control" name="PanNo" id="PanNo">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="control-label">Profile</label>
                                                        <br>
                                                        <div class="filtr-item img" data-category="1">
                                                            <a id="img-change1" href="<?= BASE_URL ?>assets/uploads/no-img.png" data-toggle="lightbox" data-title="sample 1 - white">
                                                                <img id="img-src1" src="<?= BASE_URL ?>assets/uploads/no-img.png" class="img-fluid img-circle elevation-2 mb-2" alt="image sample" width="150px" ; height="150px" ;>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="input-group">
                                                        <div class="custom-file">
                                                            <input type="text" hidden name="Old_avatar">
                                                            <input type="file" name="avatar" class="custom-file-input" id="ProductImg1">
                                                            <label class="custom-file-label" for="ProductImg1"></label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="control-label">Aadhar Photo</label>
                                                        <br>
                                                        <div class="filtr-item img" data-category="1">
                                                            <a id="img-change2" href="<?= BASE_URL ?>assets/uploads/id-placeholder.png" data-toggle="lightbox" data-title="sample 1 - white">
                                                                <img id="img-src2" src="<?= BASE_URL ?>assets/uploads/id-placeholder.png" class="img-fluid img-circle elevation-2 mb-2" alt="image sample" width="150px" ; height="150px" ;>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="input-group">
                                                        <div class="custom-file">
                                                            <input type="text" hidden name="Old_AadharPhoto">
                                                            <input type="file" name="AadharPhoto" class="custom-file-input" id="ProductImg2">
                                                            <label class="custom-file-label" for="ProductImg2"></label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label for="" class="control-label">Pan Photo</label>
                                                        <br>
                                                        <div class="filtr-item img" data-category="1">
                                                            <a id="img-change3" href="<?= BASE_URL ?>assets/uploads/id-placeholder.png" data-toggle="lightbox" data-title="sample 1 - white">
                                                                <img id="img-src3" src="<?= BASE_URL ?>assets/uploads/id-placeholder.png" class="img-fluid img-circle elevation-2 mb-2" alt="image sample" width="150px" ; height="150px" ;>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="input-group">
                                                        <div class="custom-file">
                                                            <input type="text" hidden name="Old_PanPhoto">
                                                            <input type="file" name="PanPhoto" class="custom-file-input" id="ProductImg3">
                                                            <label class="custom-file-label" for="ProductImg3"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.card-body -->
                                        <div class="card-footer text-center">
                                            <button onclick="history.back()" type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                                            <button type="submit" class="btn my-btn-primary-color curve-card" id="editMemberBtn">
                                                <span id="">Submit</span>

                                            </button>
                                        </div>

                                    </form>
                                </div>


                            </div>


                        </div>
                        <!-- /.tab-content -->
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

<script>
    // Image preview and validations
    $("#ProductImg1, #ProductImg2, #ProductImg3").change(function() {
        var file = this.files[0];
        var fileSize = file.size;
        var fileType = file.type;
        var fileName = file.name;
        var valid = true;

        // Check file size
        var maxSize = 2 * 1024 * 1024; // 2 MB
        if (fileSize > maxSize) {
            valid = false;
            alert("Maximum file size is 2 MB.");
        }

        // Check file type
        var allowedTypes = ["image/png", "image/jpeg", "image/gif"];
        if (allowedTypes.indexOf(fileType) == -1) {
            valid = false;
            alert("Only PNG, JPEG, and GIF file types are allowed.");
        }

        if (valid) {
            readURL(this);
            $(this).closest(".form-group").find(".custom-file-label").text(
                fileName);
        } else {
            $(this).val(null);
            $(this).closest(".form-group").find(".custom-file-label").text(
                "Choose file");
        }
    });

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $(input).closest(".col-4").find(".img-fluid").attr("src", e
                    .target.result);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    // Add label code
    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });

</script>

<script src="ajax/delete_team.js"></script>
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
