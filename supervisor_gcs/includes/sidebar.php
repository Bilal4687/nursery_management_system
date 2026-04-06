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
                <h5 href="#" class="d-block text-light"><?= $_SESSION['user_type'] .'<br><p class="text-center mb-0">'. $_SESSION['unit'] .'</p>'?></h5>
            </div>
        </div>



        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                <li class="nav-header">Manage</li>

                <li class="nav-item ">
                    <a href="index.php" class="nav-link <?= ($current_page == 'Supervisor GCS Dashboard') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Dashboard">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="orders.php" class="nav-link <?= ($current_page == 'Orders Detail' || $current_page == 'Orders') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sorting & Stocking">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Orders
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="request_materials.php" class="nav-link <?= ($current_page == 'Request Material' || $current_page == 'Request') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sorting & Stocking">
                        <i class="nav-icon fa-solid fa-store"></i>
                        <p>
                            Request Material 
                            <span class="badge badge-primary right" id="MaterialRequestBadge">0</span>
                        </p>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="orders.php" class="nav-link <?= ($current_page == 'Orders' || $current_page == 'Edit Order') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Orders">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Orders
                        </p>
                    </a>
                </li> -->
                <li class="nav-header">Production</li>

                <!-- <li class="nav-item">
                    <a href="Sowing_Germinating.php" class="nav-link <?= ($current_page == 'Sowing & Germinating' || $current_page == 'Edit Sowing' || $current_page == 'batch_details') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sowing & Germinating">
                        <i class="nav-icon fa-solid fa-seedling"></i>
                        <p>
                            Sowing & Germinating
                        </p>
                    </a>
                </li> -->
                <li class="nav-item">
                    <a href="germinated.php" class="nav-link <?= ($current_page == 'Germinated' || $current_page == 'Mover For Growing & Caring') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Growing & Caring">
                        <i class="nav-icon fa-solid fa-hand-holding-hand"></i>
                        <p>
                            Germination
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="growing_caring.php" class="nav-link <?= ($current_page == 'Growing & Caring' || $current_page == 'Edit Sowing') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Growing & Caring">
                        <i class="nav-icon fa-solid fa-chart-line"></i>
                        <p>
                            Growing & Caring
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="sorting.php" class="nav-link <?= ($current_page == 'Sorting' || $current_page == 'Edit Sorting') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sorting & Stocking">
                        <i class="nav-icon fa-solid fa-sort"></i>
                        <p>
                            Sorting
                        </p>
                    </a>
                </li>
                  <li class="nav-item">
                    <a href="report.php" class="nav-link <?= ($current_page == 'Growing & Sorting Activity Report' || $current_page == 'Edit Sorting') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                        <i class="nav-icon fa-solid fa-chart-simple"></i>
                        <p>
                            Report
                        </p>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="Deliver.php" class="nav-link <?= ($current_page == 'Deliver' || $current_page == 'Edit Deliver') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Dispatch & Deliver">
                        <i class="nav-icon fas fa-shipping-fast"></i>
                        <p>
                            Dispatch & Deliver </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="transport.php" class="nav-link <?= ($current_page == 'Transportation' || $current_page == 'Edit Transportation') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Transportation">
                        <i class=" nav-icon fa-solid fa-truck-pickup"></i>
                        <p>
                            Transportation </p>
                    </a>
                </li>
                <li class="nav-header">Billing & Reports</li>

                <li class="nav-item">
                    <a href="Billing.php" class="nav-link <?= ($current_page == 'Billing' || $current_page == 'Edit Billing') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Billing">
                        <i class="nav-icon fas fa-file-invoice"></i>
                        <p>
                            Billing </p>
                    </a>
                </li> -->
                <!-- <li class="nav-item">
                    <a href="Reports.php" class="nav-link <?= ($current_page == 'Reports' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                        <i class="nav-icon fa-solid fa-chart-simple"></i>
                        <p>
                            Reports </p>
                    </a>
                </li> -->
                <!-- <li class="nav-header">Store & Purchase</li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-store"></i>
                        <p>
                            Store
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Seeds</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Trey</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Cocopit</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Fertilizer</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Pesticides</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Tools</p>
                            </a>
                        </li>
                    </ul>
                </li> -->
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
        var url = 'actions/request_material/get_request_count.php';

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

    // Periodically update the badge count every 10 seconds (adjust as needed)
    setInterval(updateBadgeCount, 10000); // Update every 10 seconds
</script>