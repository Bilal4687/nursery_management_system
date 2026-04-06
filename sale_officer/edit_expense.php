<?php
$current_page = "Edit Expense";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

$expense_id = $_GET['id'] ?? null;
if (!$expense_id) {
    echo "<script>window.location.href='my_pending_expenses.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT e.*, c.category_name, c.daily_limit FROM expenses e JOIN expense_categories c ON e.category_id = c.category_id WHERE e.expense_id = '$expense_id' AND e.user_id = '$user_id'";
$res = mysqli_query($conn, $query);
$expense = mysqli_fetch_assoc($res);

if (!$expense) {
    echo "<script>window.location.href='my_pending_expenses.php';</script>";
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM expense_categories WHERE status=1");

if (isset($_POST['update_expense'])) {
    $expense_id = $_POST['update_expense_id'] ?? $expense_id; // Ensure we have the ID for the POST case
    $amount = $_POST['amount'];
    $category_id = $_POST['category_id'];
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);
    $travel_date = $_POST['travel_date'];
    
    // Get Category Limit and Already Spent for this day (excluding current expense)
    $cat_res = mysqli_query($conn, "SELECT category_name, daily_limit FROM expense_categories WHERE category_id='$category_id'");
    $cat_data = mysqli_fetch_assoc($cat_res);
    $daily_limit = $cat_data['daily_limit'];
    
    $spent_res = mysqli_query($conn, "SELECT SUM(amount) as total_spent FROM expenses WHERE user_id='$user_id' AND category_id='$category_id' AND travel_date='$travel_date' AND expense_id != '$expense_id' AND status != 'Rejected'");
    $spent_data = mysqli_fetch_assoc($spent_res);
    $already_spent_db = $spent_data['total_spent'] ?? 0;
    
    $remaining_limit = $daily_limit - $already_spent_db;

    if ($amount > $remaining_limit) {
        $rem = number_format($remaining_limit, 2);
        echo "<script>
            setTimeout(function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Daily Limit Exceeded',
                    text: 'For " . addslashes($cat_data['category_name']) . ", you have already spent ₹$already_spent_db on this day. Only ₹$rem limit is remaining.'
                });
            }, 100);
        </script>";
        // Re-fetch category list for the form display
        mysqli_data_seek($categories, 0); 
    } else {
        $bill_image = $expense['bill_image'];
        if (!empty($_FILES['bill_image']['name'])) {
            $file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['bill_image']['name']);
            $tmp_name = $_FILES['bill_image']['tmp_name'];
            $target_path = "../assets/uploads/bills/" . $file_name;
            if (move_uploaded_file($tmp_name, $target_path)) {
                $bill_image = $file_name;
            }
        }

        $update_query = "UPDATE expenses SET 
                         amount = '$amount', 
                         category_id = '$category_id', 
                         remarks = '$remarks', 
                         travel_date = '$travel_date', 
                         bill_image = '$bill_image', 
                         status = 'Pending' 
                         WHERE expense_id = '$expense_id'";
        
        if (mysqli_query($conn, $update_query)) {
            $_SESSION['status'] = "Expense updated and sent for re-approval.";
            $_SESSION['status_code'] = "success";
            echo "<script>window.location.href='my_pending_expenses.php';</script>";
            exit();
        } else {
            echo "<script>Swal.fire('Error', 'Failed to update expense.', 'error');</script>";
        }
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Edit Expense / Resolve Clarification</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-premium shadow">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="update_expense_id" value="<?= $expense_id ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Travel Date</label>
                                    <input type="date" name="travel_date" class="form-control" required value="<?= $expense['travel_date'] ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="category_id" class="form-control category-select" required>
                                        <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                                            <option value="<?= $cat['category_id'] ?>" data-limit="<?= $cat['daily_limit'] ?>" <?= $cat['category_id'] == $expense['category_id'] ? 'selected' : '' ?>>
                                                <?= $cat['category_name'] ?> (Limit: <?= $cat['daily_limit'] ?>)
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Amount</label>
                                    <input type="number" step="0.01" name="amount" class="form-control amount-input" value="<?= $expense['amount'] ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Remarks</label>
                                    <textarea name="remarks" class="form-control" rows="3"><?= $expense['remarks'] ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Bill Upload (Leave blank to keep current)</label>
                                    <input type="file" name="bill_image" class="form-control" accept="image/*,application/pdf">
                                    <?php if($expense['bill_image']): ?>
                                        <small class="text-muted">Current: <?= $expense['bill_image'] ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <a href="my_pending_expenses.php" class="btn btn-secondary mr-2">Cancel</a>
                        <button type="submit" name="update_expense" class="btn btn-primary btn-lg">Update Expense</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>

<script>
$(document).ready(function() {
    function checkLimit() {
        let amount = parseFloat($('.amount-input').val()) || 0;
        let limit = parseFloat($('.category-select option:selected').data('limit')) || 0;
        
        if (limit > 0 && amount > limit) {
            $('.amount-input').addClass('is-invalid');
            if(!$('.limit-warning').length) {
                $('.amount-input').after('<small class="text-danger limit-warning">Exceeds daily limit!</small>');
            }
        } else {
            $('.amount-input').removeClass('is-invalid');
            $('.limit-warning').remove();
        }
    }

    $('.amount-input, .category-select').on('keyup change', checkLimit);
    checkLimit();
});
</script>
<style>
.card-premium { border-top: 5px solid #007bff; }
</style>
