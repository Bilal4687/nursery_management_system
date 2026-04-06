<?php
$current_page = "System Logs";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
?>
<style>
    /* Center align the search input field */
    div.dataTables_wrapper div.dataTables_filter {
        text-align: right;
        padding: 10px 10px 0px 0px;
        /* Add padding to the search bar */
    }

    /* Style the search input field */
    div.dataTables_wrapper div.dataTables_filter input {
        border: 1px solid #ccc;

    }
</style>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">System Logs</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">System Logs</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <?php
                    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;

                    $records_per_page = 50;
                    $start_from = ($page - 1) * $records_per_page;

                    // Fetch data
                    // SQL query for fetching logs with pagination and user details
                    $sql = "SELECT l.log_id, l.user_id, l.action, l.item_type, l.item_id, l.details, l.created_at,
                    IFNULL(u.username, 'NA') AS username, IFNULL(u.user_type, 'NA') AS user_type
             FROM logs l
             LEFT JOIN users u ON l.user_id = u.user_id
             ORDER BY l.log_id DESC
             LIMIT $start_from, $records_per_page";

                    $result = $conn->query($sql);

                    // Calculate total pages
                    $total_records = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `logs`"));
                    $total_pages = ceil($total_records / $records_per_page);
                    ?>

                    <div class="card curve-card">
                        <div class="card-header">
                            <h4 class="text-center">Job Logs</h4>
                        </div>

                        <div class="card-body table-responsive p-0" style="height: 600px">
                            <div id="tableContainer">
                                <table id="jobTable" class="table table-head-fixed text-nowrap table-hover dataTable">
                                    <thead>
                                        <tr>
                                            <th>logID</th>
                                            <th>CreatedAt</th>
                                            <th>JobID</th>
                                            <th>UserID</th>
                                            <th>UserName</th>
                                            <th>UserRole</th>
                                            <th>Action</th>

                                            <!-- <th>Item Type</th> -->
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                        ?>
                                                <tr>
                                                    <td><?php echo $row['log_id']; ?></td>
                                                    <td><?= date('d-M-Y H:i:s', strtotime($row['created_at'])) ?></td>

                                                    <td><?php echo $row['item_id']; ?></td>

                                                    <td><?php echo $row['user_id']; ?></td>
                                                    <td><?php echo $row['username']; ?></td>
                                                    <td><?php echo $row['user_type']; ?></td>
                                                    <td><?php echo $row['action']; ?></td>
                                                    <!-- <td><?php echo $row['item_type']; ?></td> -->
                                                    <td><?php echo $row['details']; ?></td>
                                                </tr>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="7">No login logs available</td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer clearfix">
                            <ul class="pagination pagination-sm m-0 float-right">
                                <?php
                                for ($i = 1; $i <= $total_pages; $i++) {
                                    $paginationLink = "?page=$i";
                                    echo "<li class='page-item'><a class='page-link' href='$paginationLink'>$i</a></li>";
                                }
                                ?>
                            </ul>
                        </div>
                    </div>


                </div>
                <div class="col-md-12">
                    <?php
                    // Determine the current page
                    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;

                    $records_per_page = 50;
                    $start_from = ($page - 1) * $records_per_page;

                    // Fetch data
                    // SQL query for fetching login logs with pagination
                    $sql = "SELECT ll.log_id, ll.user_id, ll.action, ll.ip_address, ll.user_agent, ll.login_time,
               u.username, u.user_type
        FROM login_logs ll
        JOIN users u ON ll.user_id = u.user_id
        ORDER BY ll.log_id DESC
        LIMIT $start_from, $records_per_page";
                    $result = $conn->query($sql);

                    // Calculate total pages
                    $total_records = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `login_logs`"));
                    $total_pages = ceil($total_records / $records_per_page);
                    ?>

                    <div class="card curve-card">
                        <div class="card-header">
                            <h4 class="text-center">Login Logs</h4>
                        </div>

                        <div class="card-body table-responsive p-0" style="height: 600px">
                            <div id="tableContainer">
                                <table id="jobTable" class="table table-head-fixed text-nowrap table-hover dataTable">
                                    <thead>
                                        <tr>
                                            <th>logID</th>
                                            <th>Login Time</th>

                                            <th>Action</th>

                                            <th>UserID</th>
                                            <th>UserName</th>
                                            <th>UserRole</th>
                                            <th>IP Address</th>
                                            <th>User Agent</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                        ?>
                                                <tr>
                                                    <td><?php echo $row['log_id']; ?></td>
                                                    <td><?= date('d-M-Y H:i:s', strtotime($row['login_time'])) ?></td>

                                                    <td><?php echo $row['action']; ?></td>

                                                    <td><?php echo $row['user_id']; ?></td>
                                                    <td><?php echo $row['username']; ?></td>
                                                    <td><?php echo $row['user_type']; ?></td>
                                                    <td><?php echo $row['ip_address']; ?></td>
                                                    <td><?php echo $row['user_agent']; ?></td>
                                                </tr>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="6">No login logs available</td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer clearfix">
                            <ul class="pagination pagination-sm m-0 float-right">
                                <?php
                                for ($i = 1; $i <= $total_pages; $i++) {
                                    $paginationLink = "?page=$i";
                                    echo "<li class='page-item'><a class='page-link' href='$paginationLink'>$i</a></li>";
                                }
                                ?>
                            </ul>
                        </div>
                    </div>

                    <?php
                    // Close the database connection
                    $conn->close();
                    ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>
<script src="ajax/update_status.js"></script>
<!-- /.content-wrapper -->
<?php require_once('add_Job_modal.php')  ?>
<?php require_once('job_card_model.php')  ?>

<script src="ajax/manage_job.js"></script>
<script src="ajax/delete_job.js"></script>