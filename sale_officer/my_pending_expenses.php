<?php
$current_page = "Pending Expenses";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

$user_id = $_SESSION['user_id'];
$query = "SELECT e.*, c.category_name, ea.comment 
          FROM expenses e 
          LEFT JOIN expense_categories c ON e.category_id = c.category_id 
          LEFT JOIN expense_approvals ea ON e.expense_id = ea.expense_id
          WHERE e.user_id = '$user_id' AND (e.status = 'Pending' OR e.status = 'Clarification')
          ORDER BY e.created_at DESC";
$expenses = mysqli_query($conn, $query);
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>My Pending Expenses</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped" id="myExpensesTable">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Bill</th>
                                <th>Status</th>
                                <th>Remarks</th>
                                <th>Submitted On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($expenses)): 
                                $status_class = 'badge-secondary';
                                if($row['status'] == 'Approved') $status_class = 'badge-success';
                                if($row['status'] == 'Rejected') $status_class = 'badge-danger';
                                if($row['status'] == 'Clarification') $status_class = 'badge-warning';
                                
                                $is_pdf = (strtolower(pathinfo($row['bill_image'], PATHINFO_EXTENSION)) == 'pdf');
                            ?>
                            <tr>
                                <td><?= date('d-M-Y', strtotime($row['travel_date'])) ?></td>
                                <td><?= $row['category_name'] ?></td>
                                <td><?= $row['amount'] ?></td>
                                <td>
                                    <?php if ($row['bill_image']): ?>
                                        <?php if($is_pdf): ?>
                                            <a href="../assets/uploads/bills/<?= $row['bill_image'] ?>" target="_blank" class="btn btn-xs btn-info"><i class="fas fa-file-pdf"></i> View PDF</a>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-xs btn-info view-bill" data-img="../assets/uploads/bills/<?= $row['bill_image'] ?>"><i class="fas fa-image"></i> View Image</button>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">No Bill</span>
                                    <?php endif; ?>
                                </td>
                                 <td>
                                    <span class="badge <?= $status_class ?>"><?= ($row['status'] == 'Clarification') ? 'Query Raised' : $row['status'] ?></span> <i><?= $row['comment'] ?></i>
                              
                                    
                                </td>
                                   <!-- <td>
                                    <span class="badge <?= $status_class ?>"><?= $row['status'] ?></span> <i><?= $row['comment'] ?></i>
                                    <?php if($row['status'] == 'Clarification'): ?>
                                        <br><a href="edit_expense.php?id=<?= $row['expense_id'] ?>" class="btn btn-xs btn-primary mt-1"><i class="fas fa-edit"></i> Resolve</a>
                                    <?php endif; ?>
                                </td> -->
                                <td><?= $row['remarks'] ?></td>
                                <td><?=     date('d-M-Y', strtotime($row['created_at'])) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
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

<?php require('includes/footer.php'); ?>
<script>
$(document).ready(function() {
    $('#myExpensesTable').DataTable({
        "order": [[ 6, "desc" ]]
    });

    $(document).on('click', '.view-bill', function() {
        $('#billImage').attr('src', $(this).data('img'));
        $('#billModal').modal('show');
    });

    <?php if(isset($_SESSION['status'])): ?>
        Swal.fire({
            icon: '<?= $_SESSION['status_code'] ?>',
            title: '<?= $_SESSION['status'] ?>',
            showConfirmButton: false,
            timer: 3000
        });
        <?php unset($_SESSION['status']); unset($_SESSION['status_code']); ?>
    <?php endif; ?>
});
</script>
