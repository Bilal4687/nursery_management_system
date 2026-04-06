    <?php
    $current_page = "Pending Expenses";
    require('includes/header.php');
    require('includes/navbar.php');
    require('includes/sidebar.php');

    if ($_SESSION['unit'] != 'AdminSaleOfficer') {
        echo "<script>window.location.href='index.php';</script>";
        exit();
    }

    // Handle Approval/Rejection
    if (isset($_POST['update_status'])) {
        $expense_id = $_POST['expense_id'];
        $status = $_POST['update_status_val'];
        $comment = mysqli_real_escape_string($conn, $_POST['comment']);
        $admin_id = $_SESSION['user_id'];

        $update_query = "UPDATE expenses SET status='$status' WHERE expense_id='$expense_id'";
        if (mysqli_query($conn, $update_query)) {
            mysqli_query($conn, "INSERT INTO expense_approvals (expense_id, approved_by, status, comment) VALUES ('$expense_id', '$admin_id', '$status', '$comment')");
            $_SESSION['status'] = ($status == 'Clarification') ? "Expense Query Raised Successfully" : "Expense status updated to $status";
            $_SESSION['status_code'] = "success";
        } else {    
            $_SESSION['status'] = "Failed to update status";
            $_SESSION['status_code'] = "error";
        }
        echo "<script>window.location.href='pending_expenses.php';</script>";
        exit();
    }

    $query = "SELECT e.*, c.category_name, c.daily_limit, u.username 
            FROM expenses e 
            JOIN expense_categories c ON e.category_id = c.category_id 
            JOIN users u ON e.user_id = u.user_id
            WHERE e.status = 'Pending' 
            ORDER BY e.created_at ASC";
    $pending = mysqli_query($conn, $query);
    ?>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1>Pending Expense Approvals</h1>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped" id="pendingTable">
                            <thead>
                                <tr>
                                    <th>Officer</th>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th>Amount</th>
                                    <th>Bill</th>
                                    <th>Remarks</th>
                                    <th>Location</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($pending)): 
                                    $is_pdf = (strtolower(pathinfo($row['bill_image'], PATHINFO_EXTENSION)) == 'pdf');
                                ?>
                                <tr>
                                    <td><?= $row['username'] ?></td>
                                    <td><?= date('d-M-Y', strtotime($row['travel_date'])) ?></td>
                                    <td><?= $row['category_name'] ?></td>
                                    <td>
                                        ₹<?= number_format($row['amount'], 2) ?>
                                        <?php if($row['amount'] > $row['daily_limit']): ?>
                                            <br><span class="badge badge-danger">Exceeds Limit (₹<?= $row['daily_limit'] ?>)</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($row['bill_image']): ?>
                                            <?php if($is_pdf): ?>
                                                <a href="../assets/uploads/bills/<?= $row['bill_image'] ?>" target="_blank" class="btn btn-sm btn-info text-white"><i class="fas fa-file-pdf"></i> PDF</a>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-sm btn-info view-bill" data-img="../assets/uploads/bills/<?= $row['bill_image'] ?>"><i class="fas fa-image"></i> Image</button>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">No Bill</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['remarks'] ?></td>
                                    <td>
                                        <?php if($row['latitude']): ?>
                                            <a href="https://www.google.com/maps?q=<?= $row['latitude'] ?>,<?= $row['longitude'] ?>" target="_blank" class="btn btn-sm btn-secondary"><i class="fas fa-map-marker-alt"></i> Map</a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary approve-btn" 
                                                data-id="<?= $row['expense_id'] ?>" 
                                                data-toggle="modal" data-target="#approvalModal">
                                            Verify
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="modal fade" id="approvalModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Verify Expense</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="expense_id" id="modal_expense_id">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="update_status_val" class="form-control" required>
                                <option value="Approved">Approve</option>
                                <option value="Rejected">Reject</option>
                                <option value="Clarification">Raise a Query</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Comment / Reason</label>
                            <textarea name="comment" class="form-control" rows="3" placeholder="Enter reason for approval/rejection"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="update_status" class="btn btn-primary">Submit Decision</button>
                    </div>
                </form>
            </div>
        </div>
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
        $('#pendingTable').DataTable();

        $('.approve-btn').click(function() {
            $('#modal_expense_id').val($(this).data('id'));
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
