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
                <h5 href="#" class="d-block text-light">Tejrao Bargal</h5>
            </div>
        </div>



        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

                <li class="nav-item ">
                    <a href="index.php" class="nav-link <?= ($current_page == 'Dashboard') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Dashboard">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="order_list.php" class="nav-link <?= ($current_page == 'Billing' || $current_page == '') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Order Booking">
                        <i class="nav-icon fa fa-file-invoice" aria-hidden="true"></i>
                        <p>Pre Bill Statement </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="activity_report.php" class="nav-link <?= ($current_page == 'Activity Report' || $current_page == 'Activity Report') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                        <i class="nav-icon fa fa-solid fa-tasks"></i>
                        <p>
                        Activity Report

                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="stock_forecast.php" class="nav-link <?= ($current_page == 'Available Stock forecast' || $current_page == 'Available Stock forecast') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Stocks">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Stock forecast
                        </p>
                    </a>
                </li>



                <li class="nav-item">
                    <a href="<?= BASE_URL ?>logout.php" class="nav-link <?= ($current_page == '' || $current_page == 'Edit Billing') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="ogout">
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