<?php
$current_page = "Expense Reports";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

if ($_SESSION['unit'] != 'AdminSaleOfficer') {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$where = "WHERE 1=1";
if (!empty($_GET['user_id'])) $where .= " AND e.user_id = '" . $_GET['user_id'] . "'";
if (!empty($_GET['category_id'])) $where .= " AND e.category_id = '" . $_GET['category_id'] . "'";
if (!empty($_GET['status'])) $where .= " AND e.status = '" . $_GET['status'] . "'";
if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
    $where .= " AND e.travel_date BETWEEN '" . $_GET['from_date'] . "' AND '" . $_GET['to_date'] . "'";
}

$query = "SELECT e.*, c.category_name, u.username 
          FROM expenses e 
          JOIN expense_categories c ON e.category_id = c.category_id 
          JOIN users u ON e.user_id = u.user_id 
          $where 
          ORDER BY e.travel_date DESC";
$report = mysqli_query($conn, $query);

$users = mysqli_query($conn, "SELECT user_id, username FROM users WHERE user_type='SaleOfficer'");
$categories = mysqli_query($conn, "SELECT category_id, category_name FROM expense_categories");
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Expense Reports</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header" id="print-header">
                    <form method="GET" class="row">
                        <div class="col-md-2">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" value="<?= $_GET['from_date'] ?? '' ?>">
                        </div>
                        <div class="col-md-2">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" value="<?= $_GET['to_date'] ?? '' ?>">
                        </div>
                        <div class="col-md-2">
                            <label>Employee</label>
                            <select name="user_id" class="form-control">
                                <option value="">All</option>
                                <?php while($u = mysqli_fetch_assoc($users)): ?>
                                    <option value="<?= $u['user_id'] ?>" <?= (isset($_GET['user_id']) && $_GET['user_id'] == $u['user_id']) ? 'selected' : '' ?>><?= $u['username'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Category</label>
                            <select name="category_id" class="form-control">
                                <option value="">All</option>
                                <?php while($c = mysqli_fetch_assoc($categories)): ?>
                                    <option value="<?= $c['category_id'] ?>" <?= (isset($_GET['category_id']) && $_GET['category_id'] == $c['category_id']) ? 'selected' : '' ?>><?= $c['category_name'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                         <div class="col-md-2">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">All</option>
                                <option value="Pending" <?= (isset($_GET['status']) && $_GET['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                                <option value="Approved" <?= (isset($_GET['status']) && $_GET['status'] == 'Approved') ? 'selected' : '' ?>>Approved</option>
                                <option value="Rejected" <?= (isset($_GET['status']) && $_GET['status'] == 'Rejected') ? 'selected' : '' ?>>Rejected</option>
                                <option value="Clarification" <?= (isset($_GET['status']) && $_GET['status'] == 'Clarification') ? 'selected' : '' ?>>Query Raised</option>
                                 </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary mr-2">Filter</button>
                            <button type="button" class="btn btn-success" onclick="window.print()"><i class="fas fa-print"></i></button>
                        </div>
                    </form>
                </div>
                
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped" id="reportTable">
                        <thead>
                            <tr>
                                <th>Officer</th>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Bill</th>
                                <th>Status</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_amount = 0;
                            while ($row = mysqli_fetch_assoc($report)): 
                                $total_amount += $row['amount'];
                                $is_pdf = (strtolower(pathinfo($row['bill_image'], PATHINFO_EXTENSION)) == 'pdf');
                            ?>
                            <tr>
                                <td><?= $row['username'] ?></td>
                                <td><?= date('d-M-Y', strtotime($row['travel_date'])) ?></td>
                                <td><?= $row['category_name'] ?></td>
                                <td>₹<?= number_format($row['amount'], 2) ?></td>
                                <td>
                                    <?php if ($row['bill_image']): ?>
                                        <?php if($is_pdf): ?>
                                            <a href="../assets/uploads/bills/<?= $row['bill_image'] ?>" target="_blank" class="btn btn-xs btn-info"><i class="fas fa-file-pdf"></i> PDF</a>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-xs btn-info view-bill" data-img="../assets/uploads/bills/<?= $row['bill_image'] ?>"><i class="fas fa-image"></i> Image</button>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                    <td>
                                        <span class="badge badge-<?=
                                            $row['status'] == 'Approved' ? 'success' :
                                            ($row['status'] == 'Pending' ? 'secondary' :
                                            ($row['status'] == 'Clarification' ? 'warning' : 'danger'))
                                        ?>">
                                            <?= $row['status'] == 'Clarification' ? 'Query Raised' : $row['status'] ?>
                                        </span>
                                    </td>  
                                <td><?= $row['remarks'] ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Total:</th>
                                <th colspan="4">₹<?= number_format($total_amount, 2) ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Bill Viewer Modal -->
<div class="modal fade" id="billModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bill Image</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center">
                <img id="billImage" src="" class="img-fluid rounded shadow" alt="Bill">
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    #print-header {
        display: none;
    }

    
    
    /* Hide DataTables controls when printing */
    .dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate, .dt-buttons {
        display: none !important;
    }
    /* Action columns (Buttons) might not need to be printed, optionally we can hide them * /
    /* #reportTable th:nth-child(5), #reportTable td:nth-child(5) { display: none; } */
}
</style>

<?php require('includes/footer.php'); ?>
<script>
$(document).ready(function() {
    $('#reportTable').DataTable({
        "dom": 'Bfrtip',
        "buttons": ['copy', 'csv', 'excel', 'pdf', 'print']
    });

    $(document).on('click', '.view-bill', function() {
        $('#billImage').attr('src', $(this).data('img'));
        $('#billModal').modal('show');
    });
});
</script>
