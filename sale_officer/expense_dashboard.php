<?php
$current_page = "Expense Dashboard";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

$user_id = $_SESSION['user_id'];
$is_admin = ($_SESSION['unit'] == 'AdminSaleOfficer');

if ($is_admin) {
    // Admin Stats
    $total_month = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM expenses WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())"))['total'] ?? 0;
    $pending_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM expenses WHERE status='Pending'"))['count'];   
    $Clarification_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM expenses WHERE status='Clarification'"))['count'];
    $approved_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM expenses WHERE status='Approved' AND MONTH(created_at) = MONTH(CURRENT_DATE())"))['count'];
    $rejected_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM expenses WHERE status='Rejected' AND MONTH(created_at) = MONTH(CURRENT_DATE())"))['count'];
} else {
    // Sales Officer Stats
    $total_submitted = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM expenses WHERE user_id='$user_id'"))['total'] ?? 0;
    $pending_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM expenses WHERE user_id='$user_id' AND status='Pending'"))['count'];
    $Clarification_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM expenses WHERE user_id='$user_id' AND status='Clarification'"))['count'];
    $approved_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM expenses WHERE user_id='$user_id' AND status='Approved'"))['count'];
    $rejected_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM expenses WHERE user_id='$user_id' AND status='Rejected'"))['count'];
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1><?= $is_admin ? "Admin " : "" ?>Expense Dashboard</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
              <div class="row">
                <div class="col-12 col-12 col-12">
                    <div class="info-box shadow-sm">
                        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-wallet"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text"><?= $is_admin ? "Total This Month" : "Total Submitted" ?></span>
                            <span class="info-box-number">₹<?= number_format($is_admin ? $total_month : $total_submitted, 2) ?></span>
                        </div>
                    </div>
                </div>
                </div>
            <div class="row">
                
            
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3 shadow-sm">
                        <span class="info-box-icon bg-secondary elevation-1"><i class="fas fa-hourglass-half"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Pending</span>
                            <span class="info-box-number"><?= $pending_count ?></span>
                        </div>
                    </div>
                </div>
                   <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3 shadow-sm">
                        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-hourglass-half"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Clarification</span>
                            <span class="info-box-number"><?= $Clarification_count ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3 shadow-sm">
                        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Approved</span>
                            <span class="info-box-number"><?= $approved_count ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="info-box mb-3 shadow-sm">
                        <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-times-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Rejected</span>
                            <span class="info-box-number"><?= $rejected_count ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-<?= $is_admin ? '8' : '12' ?>">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><?= $is_admin ? "Recent Pending Approvals" : "My Recent Expenses" ?></h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped table-valign-middle">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Category</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $recent_query = $is_admin ? 
                                        "SELECT e.*, c.category_name FROM expenses e JOIN expense_categories c ON e.category_id=c.category_id WHERE e.status='Pending' ORDER BY e.created_at DESC LIMIT 5" : 
                                        "SELECT e.*, c.category_name FROM expenses e JOIN expense_categories c ON e.category_id=c.category_id WHERE e.user_id='$user_id' ORDER BY e.created_at DESC LIMIT 5";
                                    $recent = mysqli_query($conn, $recent_query);
                                    while($row = mysqli_fetch_assoc($recent)): ?>
                                    <tr>
                                        <td><?= date('d-M', strtotime($row['travel_date'])) ?></td>
                                        <td><?= $row['category_name'] ?></td>
                                        <td>₹<?= $row['amount'] ?></td>
                                        <td><span class="badge badge-<?= $row['status'] == 'Approved' ? 'success' : ($row['status'] == 'Rejected' ? 'danger' : 'warning') ?>"><?= $row['status'] ?></span></td>
                                        <td><a href="<?= $is_admin ? 'pending_expenses.php' : 'my_pending_expenses.php' ?>" class="text-muted"><i class="fas fa-search"></i></a></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php if($is_admin): ?>
                <div class="col-md-4">
                    <div class="card card-outline card-danger">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-exclamation-triangle"></i> Limit Alerts</h3>
                        </div>
                        <div class="card-body p-0">
                            <ul class="products-list product-list-in-card pl-2 pr-2">
                                <?php
                                $alerts = mysqli_query($conn, "SELECT n.*, u.username FROM expense_notifications n JOIN users u ON n.user_id=u.user_id ORDER BY n.created_at DESC LIMIT 5");
                                if(mysqli_num_rows($alerts) > 0):
                                    while($alert = mysqli_fetch_assoc($alerts)): ?>
                                    <li class="item">
                                        <div class="product-info ml-0">
                                            <a href="pending_expenses.php" class="product-title"><?= $alert['username'] ?>
                                                <span class="badge badge-danger float-right"><?= date('d-M', strtotime($alert['created_at'])) ?></span></a>
                                            <span class="product-description text-xs">
                                                <?= $alert['message'] ?>
                                            </span>
                                        </div>
                                    </li>
                                    <?php endwhile;
                                else: ?>
                                    <li class="item p-3 text-center text-muted">No alerts for now.</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="card card-outline card-success">
                        <div class="card-header">
                            <h3 class="card-title">Category Distribution</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="categoryChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>

<?php if($is_admin): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(function () {
    <?php
    $chart_data = mysqli_query($conn, "SELECT c.category_name, SUM(e.amount) as total FROM expenses e JOIN expense_categories c ON e.category_id=c.category_id WHERE e.status='Approved' GROUP BY c.category_id");
    $labels = []; $data = [];
    while($cd = mysqli_fetch_assoc($chart_data)) {
        $labels[] = $cd['category_name'];
        $data[] = $cd['total'];
    }
    ?>
    var ctx = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                data: <?= json_encode($data) ?>,
                backgroundColor: ['#f56954', '#00a65a', '#f39c12', '#00c0ef', '#3c8dbc', '#d2d6de'],
            }]
        }
    });
});
</script>
<?php endif; ?>
