<!-- Main Sidebar Container -->
<aside class="curve-card main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index.php" class="brand-link">
        <!-- <img src="<?= BASE_URL ?>assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "logo-placeholder.png" ?>"
            alt="App Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> -->
        <!-- <span class="brand-text font-weight-light"><?= !empty(APP_NAME) ? APP_NAME : "NA" ?></span> -->
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->

        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="../assets/uploads/<?= $user['avatar'] ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <h5 href="#" class="d-block text-light"><?= $_SESSION['user_type'] ?></h5>
            </div>
        </div>



        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item ">
                    <a href="index.php" class="nav-link <?= ($current_page == 'StoreOfficer Dashboard') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Dashboard">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                <li class="nav-header">Stock Manage</li>
                <li class="nav-item">
                    <a href="requests.php" class="nav-link <?= ($current_page == 'Material Request' || $current_page == 'Material Requests') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Orders">
                        <i class="nav-icon fa-solid fa-boxes-packing"></i>
                        <p>
                            Material Request <span class="badge badge-primary right" id="MaterialRequestBadge">0</span>
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="inventory_management.php" class="nav-link <?= ($current_page == 'Inventory Management' || $current_page == 'Inventory Management') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Inventory Management">
                        <i class="nav-icon fa-solid fa-warehouse"></i>

                        <p> Inventory </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="inward.php" class="nav-link <?= ($current_page == 'Purchase Management' || $current_page == 'Purchase Management') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Purchase Management">
                        <i class="nav-icon fa fa-history" aria-hidden="true"></i>
                        <p>Purchase </p>
                    </a>
                </li>


                <li class="nav-item">
                    <a href="categories.php" class="nav-link <?= ($current_page == 'Categories' || $current_page == 'Categories') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Categories">
                        <i class="nav-icon fa-solid fa-list"></i>

                        <p> Manage Product </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="items_variations.php" class="nav-link <?= ($current_page == 'Items Variations' || $current_page == 'Items Variations') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Items Variations">
                        <i class="nav-icon fa-solid fa-layer-group"></i>

                        <p> Items Variations </p>
                    </a>
                </li>
                <li class="nav-header">Man Power</li>
                                <li class="nav-item">
                    <a href="worker_attendance.php" class="nav-link <?= ($current_page == 'Worker Attendance') ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-check nav-icon"></i> 
                        <p>Worker Attendance</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="workers.php" class="nav-link <?= ($current_page == 'Workers') ? 'active' : ''; ?>">
                    <i class="fas fa-user-plus nav-icon"></i>
                        <ag> Workers Management</ag>
                    </a>
                </li>




                <li class="nav-header">Reports and Analytics</li>
                <li class="nav-item">
                    <a href="WorkersReports.php" class="nav-link <?= ($current_page == 'Workers Report' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Material Requests Report">
                        <i class="nav-icon fa-solid fa-users"></i>
                        <p>
                            Worker Report 
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="RequestsReports.php" class="nav-link <?= ($current_page == 'Material Requests Report' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Material Requests Report">
                        <i class="nav-icon fa-solid fa-chart-simple"></i>
                        <p>
                            Requests Report </p>

                    </a>
                </li>
                <li class="nav-item">
                    <a href="PurchaseReports.php" class="nav-link <?= ($current_page == 'Purchase Report' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Purchase Report">
                        <i class="nav-icon fa-solid fa-chart-simple"></i>
                        <p>
                            Purchase Report </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="StockReports.php" class="nav-link <?= ($current_page == 'Stock Report' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Stock Report">
                        <i class="nav-icon fa-solid fa-chart-simple"></i>
                        <p>
                            Stock Report </p>

                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>logout.php" class="nav-link <?= ($current_page == 'Billing' || $current_page == 'Edit Billing') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="ogout">
                        <i class="nav-icon  fas fa-sign-out-alt"></i>
                        <p>
                            Logout </p>
                    </a>
                </li>







            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

<script>
    // Function to update the badge count
    function updateBadgeCount() {
        // Create a new XMLHttpRequest object
        var xhr = new XMLHttpRequest();

        // Define the URL of the PHP script to fetch the count
        var url = 'actions/get_request_count.php';

        // Define the callback function to handle the response
        xhr.onreadystatechange = function() {
            if (xhr.readyState === XMLHttpRequest.DONE) {
                if (xhr.status === 200) {
                    // Parse the JSON response
                    var response = JSON.parse(xhr.responseText);

                    // Update the badge count
                    document.getElementById('MaterialRequestBadge').textContent = response.request_count;
                } else {
                    console.error('Failed to fetch request count:', xhr.statusText);
                }
            }
        };

        // Open a GET request to the PHP script URL
        xhr.open('GET', url, true);

        // Send the request
        xhr.send();
    }

    // Initial call to update the badge count
    updateBadgeCount();

    // Periodically update the badge count every 60 seconds (adjust as needed)
    setInterval(updateBadgeCount, 10000); // Update every 10 seconds
</script>