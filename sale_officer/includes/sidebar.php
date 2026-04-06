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
                    <a href="index.php" class="nav-link <?= ($current_page == 'SaleOfficer Dashboard') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Dashboard">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                <li class="nav-header">Order Manage</li>


                <li class="nav-item">
                    <a href="orders.php" class="nav-link <?= ($current_page == 'Order Booking' || $current_page == 'Order Booking') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Order Booking">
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
               <!-- <li class="nav-item">
                    <a href="ClosedOrders.php" class="nav-link <?= ($current_page == 'Closed Orders') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Order Booking">
                        <i class="nav-icon fa-solid fa-check-double"></i>

                        <p>Closed Orders</p>
                    </a>
                </li> -->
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

                <li class="nav-header">Reports and Analytics</li>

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
              
                  
				    <?php
                
                   if ($_SESSION['unit'] == 'AdminSaleOfficer') {
                ?>
                
                  <li class="nav-header">Hiring</li>
                <li class="nav-item <?= ($current_page == 'Hiring' || $current_page == 'Hiring' || $current_page == 'Master Report' || $current_page == 'Orders Report') ? 'menu-open' : ''; ?>">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa fa-user"></i>
                        <p>
                            Hiring
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="https://ankurropvatika.com/careers/index.php" class="nav-link <?= ($current_page == 'Link' || $current_page == 'Link') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="Reports">
                                <i class="nav-icon fa fa-external-link"></i>
                                <p>
                                    Link
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" 
                            class="nav-link <?= ($current_page == 'Credentials') ? 'active' : ''; ?>" 
                            data-toggle="modal" 
                            data-target="#credentialsModal" 
                            title="View Admin Credentials">
                                <i class="nav-icon fas fa-user-shield"></i>
                                <p>Credentials</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>
                <?php
                }

                ?>
                <li class="nav-header">Travel Expense</li>
                  <!-- <li class="nav-item">
                    <a href="expense_dashboard.php" class="nav-link <?= ($current_page == 'Expense Dashboard') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>Expense Dashboard</p>
                    </a>
                </li> -->
                <?php if ($_SESSION['unit'] == 'AdminSaleOfficer'){?>
                <li class="nav-item">
                    <a href="expense_categories.php" class="nav-link <?= ($current_page == 'Expense Categories') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-tags"></i>
                        <p>Expense Categories</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="pending_expenses.php" class="nav-link <?= ($current_page == 'Pending Expenses') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-hourglass-half"></i>
                        <p>Pending Expenses</p>
                    </a>
                </li>
                 <li class="nav-item">
                    <a href="all_expenses.php" class="nav-link <?= ($current_page == 'All Expenses') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-hourglass-half"></i>
                        <p>All Expenses</p>
                    </a>
                </li>
                 <!-- <li class="nav-item">
                    <a href="expense_reports.php" class="nav-link <?= ($current_page == 'Expense Reports') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-file-invoice-dollar"></i>
                        <p>Expense Reports</p>
                    </a>
                </li>  -->
                <!--
                  <li class="nav-item">
                    <a href="all_expenses.php" class="nav-link <?= ($current_page == 'All Expenses') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-hourglass-half"></i>
                        <p>All Expenses</p>
                    </a>
                </li>
               
                <li class="nav-item">
                    <a href="expense_reports.php" class="nav-link <?= ($current_page == 'Expense Reports') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-file-invoice-dollar"></i>
                        <p>Expense Reports</p>
                    </a>
                </li> -->
                <?php } else { ?>
 
                <li class="nav-item">
                    <a href="submit_expense.php" class="nav-link <?= ($current_page == 'Add Expense') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-plus-circle"></i>
                        <p>Add Expense</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="my_pending_expenses.php" class="nav-link <?= ($current_page == 'Pending Expenses') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-hourglass-half"></i>
                        <p>Pending Expenses</p>
                    </a>
                </li>
                   <li class="nav-item">
                    <a href="approved_expenses.php" class="nav-link <?= ($current_page == 'Approved Expenses') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-circle-check"></i>
                        <p>Approved Expenses</p>
                    </a>
                </li>
                   <li class="nav-item">
                    <a href="reject_expenses.php" class="nav-link <?= ($current_page == 'Rejected Expenses') ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-circle-xmark"></i>
                        <p>Rejected Expenses</p>
                    </a>
                </li>

                <?php } ?>
                 
                 
             
                

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>logout.php" class="nav-link <?= ($current_page == 'Logout' || $current_page == 'Edit Billing') ? 'active' : ''; ?>" data-toggle="tooltip" data-placement="right" title="ogout">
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