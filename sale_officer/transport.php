<?php
$current_page = "Transportation";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Transportation
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Transportation
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- curve-card -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="card curve-card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#tableList" data-toggle="tab"><i class=" nav-icon fa-solid fa-truck-pickup"></i>

                                    </a></li>
                                <!-- <li class="nav-item"><a class="nav-link" href="Growing_Caring.php">Growing & Caring List</a>
                                </li> -->

                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">

                                <form action="actions/edit_orders.php" method="post" enctype="multipart/form-data">
                                    <div class="modal-body">

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="">Driver Name</label>
                                                    <input type="text" class="form-control" name="BatchNo" id="BatchNo" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label> Vehicle No</label>
                                                    <input type="text" class="form-control" name="BatchNo" id="BatchNo" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label> Entry Reading</label>
                                                    <input type="text" class="form-control" name="BatchNo" id="BatchNo" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="" class="control-label">Upload</label>


                                                    <div class="input-group">
                                                        <div class="custom-file">
                                                            <input type="text" hidden="" value="no-image-available.png" name="Old_PanPhoto">
                                                            <input type="file" name="PanPhoto" value="no-image-available.png" class="custom-file-input" id="ProductImg3">
                                                            <label class="custom-file-label" for="ProductImg3"></label>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label> Exit Reading</label>
                                                    <input type="text" class="form-control" name="BatchNo" id="BatchNo" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="" class="control-label">Upload</label>


                                                    <div class="input-group">
                                                        <div class="custom-file">
                                                            <input type="text" hidden="" value="no-image-available.png" name="Old_PanPhoto">
                                                            <input type="file" name="PanPhoto" value="no-image-available.png" class="custom-file-input" id="ProductImg3">
                                                            <label class="custom-file-label" for="ProductImg3"></label>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="col-md-12">
                                                <label> Platform No</label>
                                                <div class="input-group m-1">
                                                    <select id="variety" name="variety" class="select2 form-control" required>
                                                        <option disabled selected>Select Platform No</option>
                                                        <option>Platform-1</option>
                                                        <option>Platform-2</option>
                                                        <option>Platform-3</option>
                                                        <option>Platform-4</option>
                                                        <option>Platform-5</option>

                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for=""> Date</label>
                                                    <input type="date" class="form-control" name="Date" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label> Total Run</label>
                                                    <input type="text" class="form-control" name="BatchNo" id="BatchNo" value="0 KM" required>
                                                </div>
                                            </div>


                                        </div>
                                        <div class="card-footer text-center">
                                            <button onclick="history.back()" type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                                            <button type="submit" class="btn my-btn-primary-color curve-card" id="editMemberBtn">
                                                <span id="">Save Changes</span>

                                            </button>
                                        </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>