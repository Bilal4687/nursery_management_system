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

                <!-- <li class="nav-item">
                    <a href="orders.php" class="nav-link <?= ($current_page == 'Orders' || $current_page == 'Edit Order') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Orders">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Orders
                        </p>
                    </a>
                </li> -->
                <!-- <li class="nav-item <?= ($current_page == 'Request Material' || $current_page == 'Request Material') ? 'menu-is-opening menu-open' : ''; ?>">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-store"></i>
                        <p>
                            Request Material
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <?php

                    // Example value for demonstration

                    // Check if the current page is 'Request Material'
                    if ($current_page == "Request Material") {
                        // If the current page is 'Request Material', set the style to display block
                        $ul_style = "display: block;";
                    } else {
                        // Otherwise, keep the style as empty or set it to whatever it was initially
                        $ul_style = "display: none";
                    }
                    ?>

                    <ul class="nav nav-treeview" style="<?= $ul_style ?>">
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Request For Production</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="request_materials.php" class="nav-link <?= ($current_page == 'Request Material' || $current_page == 'Request Material') ? 'active' : ''; ?>">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Request For G&C</p>
                            </a>
                        </li>
                    </ul>
                </li>  -->
                  <!-- <li class="nav-item">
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
                </li>    -->

                <li class="nav-header">Sales</li>
                <li class="nav-item">
                    <a href="sale_orders.php" class="nav-link <?= ($current_page == 'Order Booking' || $current_page == 'Order Booking') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Order Booking">
                        <i class="nav-icon fas fa-shopping-cart"></i>

                        <p>Order Booking </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="Completed.php" class="nav-link <?= ($current_page == 'Completed Orders') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Order Booking">
                        <i class="nav-icon fa fa-check-circle" aria-hidden="true"></i>

                        <p>Completed Orders</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="Customers.php" class="nav-link <?= ($current_page == 'Party details' || $current_page == 'Party details') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Order Booking">
                        <i class="nav-icon fa fa-users" aria-hidden="true"></i>
                        <p>Party details </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="order_list.php" class="nav-link <?= ($current_page == 'Billing' || $current_page == '') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Order Booking">
                        <i class="nav-icon fa fa-file-invoice" aria-hidden="true"></i>
                        <p>Pre Bill Statement </p>
                    </a>
                </li>

                <?php

                if ($_SESSION['unit'] == 'AdminSaleOfficer') {
                ?>
                <li class="nav-item">
                    <a href="order_list_for_oc.php" class="nav-link <?= ($current_page == 'Pre Bill Statement for OC' || $current_page == '') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Order Booking">
                        <i class="nav-icon fa fa-file-invoice" aria-hidden="true"></i>
                        <p>Pre Bill Statement OC</p>
                    </a>
                </li>
                <?php
                }

                ?>
                <li class="nav-item">
                    <a href="stock_forecast.php" class="nav-link <?= ($current_page == 'Available Stock forecast' || $current_page == 'Available Stock forecast') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Stocks">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Stock forecast
                        </p>
                    </a>
                </li>

                <!-- <li class="nav-header">Reports and Analytics</li> -->

                <!-- <li class="nav-item">-->
                <!--    <a href="Reports.php" class="nav-link <?= ($current_page == 'Orders Report' || $current_page == 'Activity Report') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">-->
                <!--        <i class="nav-icon fa fa-solid fa-tasks"></i>-->
                <!--        <p>-->
                <!--            Report-->
                <!--        </p>-->
                <!--    </a>-->
                <!--</li>-->

                <!-- <li class="nav-item">
                    <a href="activity_report.php" class="nav-link <?= ($current_page == 'Activity Report' || $current_page == 'Activity Report') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                        <i class="nav-icon fa fa-solid fa-tasks"></i>
                        <p>
                            Activity Report
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="order_reports.php" class="nav-link <?= ($current_page == 'Orders Report' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                        <i class="nav-icon fa-solid fa-chart-simple"></i>
                        <p>
                            Order Report
                        </p>
                    </a>
                </li> -->

                <li class="nav-item <?= ($current_page == 'Activity Report' || $current_page == 'Return Report' || $current_page == 'Master Report' || $current_page == 'Orders Report') ? 'menu-open' : ''; ?>">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Reports
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="activity_report.php" class="nav-link <?= ($current_page == 'Activity Report' || $current_page == 'Activity Report') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                                <i class="nav-icon fa fa-solid fa-tasks"></i>
                                <p>
                                    Activity Report
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="order_reports.php" class="nav-link <?= ($current_page == 'Orders Report' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                                <i class="nav-icon fa-solid fa-chart-simple"></i>
                                <p>
                                    Order Report
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="master_reports.php" class="nav-link <?= ($current_page == 'Master Report' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                                <i class="nav-icon fa-solid fa-file"></i>
                                <p>
                                 Master Report
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="return_report.php" class="nav-link <?= ($current_page == 'Return Report' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                                <i class="nav-icon fa-solid fa-undo"></i>
                                <p>
                                 Return Report
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>
<!-- 
                //Store_Officer -->
                <li class="nav-header">Store</li>
                <!-- <li class="nav-header">Stock Manage</li> -->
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
                <!-- <li class="nav-header">Man Power</li> -->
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




                <!-- <li class="nav-header">Reports and Analytics</li> -->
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

                <!-- DD_officer -->
                 
                <li class="nav-header">Dispatch & Delivery</li>

                <!-- <li class="nav-item ">
                    <a href="index.php" class="nav-link <?= ($current_page == 'DD Officer Dashboard') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Dashboard">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li> -->

                <li class="nav-item">
                    <a href="dd_officer_orders.php" class="nav-link <?= ($current_page == 'Dispatch & Delivery Orders' || $current_page == 'Edit Order') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Dispatch & Delivery Orders">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Orders
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="stocks.php" class="nav-link <?= ($current_page == 'Stocks' || $current_page == 'Edit Order') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Stocks">
                        <i class="nav-icon fa-solid fa-leaf"></i>
                        <p>
                            Stocks
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="expired.php" class="nav-link <?= ($current_page == 'Expired' || $current_page == 'Expired') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Stocks">
                        <i class="nav-icon fa fa-trash"></i>
                        <p>
                            Expired
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="dd_officer_order_list.php" class="nav-link <?= ($current_page == 'DD Officer Billing' || $current_page == '') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Order Booking">
                        <i class="nav-icon fa fa-file-invoice" aria-hidden="true"></i>
                        <p>Pre Bill Statement </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="dd_officer_stock_forecast.php" class="nav-link <?= ($current_page == 'DD Officer Available Stock forecast' || $current_page == 'DD Officer Available Stock forecast') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Stocks">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Stock forecast
                        </p>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="wastage.php" class="nav-link <?= ($current_page == 'Wastage' || $current_page == 'Wastage') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Stocks">
                    <i class="nav-icon fa fa-trash"></i>
                        <p>
                            Expired
                        </p>
                    </a>
                </li> -->
                <!--
                    <li class="nav-item">-->
                <!--    <a href="order_summary.php" class="nav-link <?= ($current_page == 'Order Summary' || $current_page == 'Order Summary') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Stocks">-->
                <!--    <i class="nav-icon fas fa-shopping-cart"></i>-->
                <!--        <p>-->
                <!--            Order Summary -->
                <!--        </p>-->
                <!--    </a>-->
                <!--</li>-->

                <!-- <li class="nav-header">Production</li> -->

                <!-- <li class="nav-item">
                    <a href="Sowing_Germinating.php" class="nav-link <?= ($current_page == 'Sowing & Germinating' || $current_page == 'Edit Sowing' || $current_page == 'batch_details') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sowing & Germinating">
                        <i class="nav-icon fa-solid fa-seedling"></i>
                        <p>
                            Sowing & Germinating
                        </p>
                    </a>
                </li> -->
                <!-- <li class="nav-item">
                    <a href="Growing_Caring.php" class="nav-link <?= ($current_page == 'Growing & Caring' || $current_page == 'Edit Sowing') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Growing & Caring">
                        <i class="nav-icon fa-solid fa-hand-holding-hand"></i>
                        <p>
                            Growing & Caring
                        </p>
                    </a>
                </li> -->
                <!-- <li class="nav-item">
                    <a href="Sorting_Stocking.php" class="nav-link <?= ($current_page == 'Sorting & Stocking' || $current_page == 'Edit Sowing') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sorting & Stocking">
                        <i class=" nav-icon fa-solid fa-magnifying-glass"></i>
                        <p>
                            Sorting & Stocking
                        </p>
                    </a>
                </li> -->
                <!-- <li class="nav-item">
                    <a href="dispatch.php" class="nav-link <?= ($current_page == 'Deliver' || $current_page == 'Edit Deliver') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Dispatch & Deliver">
                        <i class="nav-icon fas fa-shipping-fast"></i>
                        <p>
                            Dispatch & Deliver </p>
                    </a>
                </li> -->



                <li class="nav-item">
                    <a href="transport_list.php" class="nav-link <?= ($current_page == 'Transportation' || $current_page == 'Edit Transportation') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Transportation">
                        <i class=" nav-icon fa-solid fa-truck-pickup"></i>
                        <p>
                            Transportation </p>
                    </a>
                </li>
                <!-- <li class="nav-header">Reports & Analytics</li> -->

                <li class="nav-item <?= ($current_page == 'Dispatched & Delivered Report' || $current_page == 'Delivery Report') ? 'menu-open' : ''; ?>">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Reports
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="report.php" class="nav-link <?= ($current_page == 'Dispatched & Delivered Report' || $current_page == 'Dispatched & Delivered Report') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                                <i class="nav-icon fa-solid fa-chart-simple"></i>
                                <p>
                                    Order Report
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="delivery_report.php" class="nav-link <?= ($current_page == 'Delivery Report' || $current_page == 'Delivery Date Report') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                                <i class="nav-icon fa-solid fa-file"></i>
                                <p>
                                    Delivery Report
                                </p>
                            </a>
                        </li>
                        
                    </ul>
                </li>


                <!-- Supervisor_sg -->
                 <li class="nav-header">Supervisor SG</li>

                <!-- <li class="nav-item ">
                    <a href="index.php" class="nav-link <?= ($current_page == 'Supervisor SG Dashboard') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Dashboard">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li> -->

                <li class="nav-item">
                    <a href="supervisor_sg_orders.php" class="nav-link <?= ($current_page == 'Supervisor SG Orders' || $current_page == 'Edit Order') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Supervisor SG Orders">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Sowing Schedule
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="request.php" class="nav-link <?= ($current_page == 'Supervisor SG Request' || $current_page == 'Edit Request') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Supervisor SG Request">
                        <i class="nav-icon fas fa-water"></i>
                        <p>Request</p>
                        <span class="badge badge-primary right" id="SupervisorSGBadge">0</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="worker_management.php" class="nav-link <?= ($current_page == 'worker_management') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Worker Management">
                        <i class="nav-icon fas fa-users-cog"></i> <!-- better icon for management -->
                        <p>Worker Management</p>
                    </a>
                </li>

                <!-- <li class="nav-header">Production</li> -->

               

                <li class="nav-item">
                    <a href="supervisor_sg_sowing_germinating.php" class="nav-link <?= ($current_page == 'Supervisor SG Sowing & Germinating' || $current_page == 'Edit Sowing' || $current_page == 'batch_details') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Supervisor SG Sowing & Germinating">
                        <i class="nav-icon fa-solid fa-seedling"></i>
                        <p>
                            Germination Schedule
                        </p>
                    </a>
                </li>
                <!-- <li class="nav-header">Reports & Analytics</li> -->



                <li class="nav-item <?= ($current_page == 'Sowing & Germinated Report' || $current_page == 'Germination Status Report' || $current_page == 'Sowing Production Report') ? 'menu-open' : ''; ?>">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Reports
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="supervisor_sg_report.php" class="nav-link <?= ($current_page == 'Sowing & Germinated Report' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                                <i class="nav-icon fa-solid fa-seedling"></i>
                                <p>
                                    Sowing & Germinated
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="germination_status.php" class="nav-link <?= ($current_page == 'Germination Status Report' || $current_page == 'Edit Reports') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                                <i class="nav-icon fa-solid fa-file"></i>
                                <p>
                                    Germination Status
                                </p>
                            </a>
                        </li>
                      <li class="nav-item">
                            <a href="sowing_production_report.php" class="nav-link <?= ($current_page == 'Sowing Production Report' || $current_page == 'Edit Sowing Production Report') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                                <i class="nav-icon fa-solid fa-file"></i>
                                <p>
                                    Sowing Production 
                                </p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Supervisor_gcs -->
                <li class="nav-header">Supervisor GCS</li>

                <!-- <li class="nav-item ">
                    <a href="index.php" class="nav-link <?= ($current_page == 'Supervisor GCS Dashboard') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Dashboard">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li> -->
                <li class="nav-item">
                    <a href="supervisor_gcs_orders.php" class="nav-link <?= ($current_page == 'Supervisor GCS Orders Detail' || $current_page == 'Supervisor GCS Orders') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sorting & Stocking">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>
                            Orders
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="supervisor_gcs_request_materials.php" class="nav-link <?= ($current_page == 'Request Material' || $current_page == 'Request') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sorting & Stocking">
                        <i class="nav-icon fa-solid fa-store"></i>
                        <p>
                            Request Material 
                            <span class="badge badge-primary right" id="SupervisorGCSBadge">0</span>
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
                <!-- <li class="nav-header">Production</li> -->

                <!-- <li class="nav-item">
                    <a href="Sowing_Germinating.php" class="nav-link <?= ($current_page == 'Sowing & Germinating' || $current_page == 'Edit Sowing' || $current_page == 'batch_details') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sowing & Germinating">
                        <i class="nav-icon fa-solid fa-seedling"></i>
                        <p>
                            Sowing & Germinating
                        </p>
                    </a>
                </li> -->
                <li class="nav-item">
                    <a href="germinated.php" class="nav-link <?= ($current_page == 'Supervisor GCS Germinated' || $current_page == 'Mover For Supervisor GCS Growing & Caring') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Supervisor GCS Growing & Caring">
                        <i class="nav-icon fa-solid fa-hand-holding-hand"></i>
                        <p>
                            Germination
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="supervisor_gcs_growing_caring.php" class="nav-link <?= ($current_page == 'Supervisor GCS Growing & Caring' || $current_page == 'Edit Sowing') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Supervisor GCS Growing & Caring">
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
                    <a href="supervisor_gcs_report.php" class="nav-link <?= ($current_page == 'Growing & Sorting Activity Report' || $current_page == 'Edit Sorting') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                        <i class="nav-icon fa-solid fa-chart-simple"></i>
                        <p>
                            Report
                        </p>
                    </a>
                </li>

                <!-- <li class="nav-header">Production</li>

                <li class="nav-item">
                    <a href="Sowing_Germinating.php" class="nav-link <?= ($current_page == 'Sowing & Germinating' || $current_page == 'Edit Sowing' || $current_page == 'batch_details') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Sowing & Germinating">
                        <i class="nav-icon fa-solid fa-seedling"></i>
                        <p>
                            Sowing & Germinating
                        </p>
                    </a>
                </li>
                <li class="nav-header">Growing & Sorting</li>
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
                <li class="nav-header">Dispatch & Delivery</li>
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
                        </li> -->
                    <!-- </ul> -->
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
<!-- <script>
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

    // Periodically update the badge count every 10 seconds (adjust as needed)
    setInterval(updateBadgeCount, 10000); // Update every 10 seconds
</script> -->
<script>
// Function to update badge counts for all roles
function updateBadgeCounts() {
    var xhr = new XMLHttpRequest();
    var url = 'actions/get_request_count.php';

    xhr.onreadystatechange = function() {
        if (xhr.readyState === XMLHttpRequest.DONE) {
            if (xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);

                // Update badge counts for each role
                if (response.material_request_count !== undefined) {
                    var materialBadge = document.getElementById('MaterialRequestBadge');
                    if (materialBadge) materialBadge.textContent = response.material_request_count;
                }
                if (response.supervisor_sg_request_count !== undefined) {
                    var supervisorsgBadge = document.getElementById('SupervisorSGBadge');
                    if (supervisorsgBadge) supervisorsgBadge.textContent = response.supervisor_sg_request_count;
                }
                if (response.supervisor_gcs_request_count !== undefined) {
                    var supervisorgcsBadge = document.getElementById('SupervisorGCSBadge');
                    if (supervisorgcsBadge) supervisorgcsBadge.textContent = response.supervisor_gcs_request_count;
                }
                // Add more badge updates as needed for other roles
            } else {
                console.error('Failed to fetch badge counts:', xhr.statusText);
            }
        }
    };

    xhr.open('GET', url, true);
    xhr.send();
}

// Initial call to update badge counts
updateBadgeCounts();

// Periodically update badge counts every 10 seconds
setInterval(updateBadgeCounts, 10000);
</script>