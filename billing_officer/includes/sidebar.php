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
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                <li class="nav-header">Manage</li>

                <li class="nav-item ">
                    <a href="index.php" class="nav-link <?= ($current_page == 'Admin Dashboard') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Dashboard">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="orders.php" class="nav-link <?= ($current_page == 'Orders' || $current_page == 'Edit Order') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Orders">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Orders
                        </p>
                    </a>
                </li>
                <li class="nav-header">Production</li>

                <li class="nav-item">
                    <a href="Sowing_Germinating.php" class="nav-link <?= ($current_page == 'Sowing & Germinating' || $current_page == 'Edit Sowing' || $current_page == 'batch_details') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sowing & Germinating">
                        <i class="nav-icon fa-solid fa-seedling"></i>
                        <p>
                            Sowing & Germinating
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="Growing_Caring.php" class="nav-link <?= ($current_page == 'Growing & Caring' || $current_page == 'Edit Sowing') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Growing & Caring">
                        <i class="nav-icon fa-solid fa-hand-holding-hand"></i>
                        <p>
                            Growing & Caring
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="Sorting_Stocking.php" class="nav-link <?= ($current_page == 'Sorting & Stocking' || $current_page == 'Edit Sowing') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sorting & Stocking">
                        <i class=" nav-icon fa-solid fa-magnifying-glass"></i>
                        <p>
                            Sorting & Stocking
                        </p>
                    </a>
                </li>
                <li class="nav-item">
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
                </li>
                <li class="nav-item">
                    <a href="Reports.php" class="nav-link <?= ($current_page == 'Reports' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                        <i class="nav-icon fa-solid fa-chart-simple"></i>
                        <p>
                            Reports </p>
                    </a>
                </li>
                <li class="nav-header">Store & Purchase</li>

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