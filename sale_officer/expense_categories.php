<?php
$current_page = "Expense Categories";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');



if ($_SESSION['unit'] != 'AdminSaleOfficer') {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

// Handle Add/Edit Category
if (isset($_POST['save_category'])) {
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $daily_limit = $_POST['daily_limit'];
    $category_id = $_POST['category_id'] ?? null;

    if ($category_id) {
        $query = "UPDATE expense_categories SET category_name='$category_name', daily_limit='$daily_limit' WHERE category_id='$category_id'";
        $msg = "Category updated successfully!";
    } else {
        $query = "INSERT INTO expense_categories (category_name, daily_limit) VALUES ('$category_name', '$daily_limit')";
        $msg = "Category added successfully!";
    }
    if (mysqli_query($conn, $query)) {
        $_SESSION['status'] = $msg;
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "Operation failed!";
        $_SESSION['status_code'] = "error";
    }
    echo "<script>window.location.href='expense_categories.php';</script>";
    exit();
}

// Handle Delete Category
if (isset($_GET['delete'])) {
    $category_id = $_GET['delete'];
    if (mysqli_query($conn, "DELETE FROM expense_categories WHERE category_id='$category_id'")) {
        $_SESSION['status'] = "Category deleted successfully!";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "Delete failed!";
        $_SESSION['status_code'] = "error";
    }
    echo "<script>window.location.href='expense_categories.php';</script>";
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM expense_categories ORDER BY category_id DESC");
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><?= $current_page ?></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Manage Expense Categories</h3>
                            <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#addCategoryModal">
                                <i class="fas fa-plus"></i> Add Category
                            </button>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Category Name</th>
                                        <th>Daily Limit</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($categories)): ?>
                                    <tr>
                                        <td><?= $row['category_id'] ?></td>
                                        <td><?= $row['category_name'] ?></td>
                                        <td><?= $row['daily_limit'] ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-info edit-btn" 
                                                    data-id="<?= $row['category_id'] ?>" 
                                                    data-name="<?= $row['category_name'] ?>" 
                                                    data-limit="<?= $row['daily_limit'] ?>" 
                                                    data-toggle="modal" data-target="#addCategoryModal">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="?delete=<?= $row['category_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="category_id" id="category_id">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="category_name" id="category_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Daily Limit</label>
                        <input type="number" step="0.01" name="daily_limit" id="daily_limit" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="save_category" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require('includes/footer.php'); ?>

<script>
$('.edit-btn').click(function() {
    $('#category_id').val($(this).data('id'));
    $('#category_name').val($(this).data('name'));
    $('#daily_limit').val($(this).data('limit'));
    $('#modalTitle').text('Edit Category');
});

$('#addCategoryModal').on('hidden.bs.modal', function () {
    $('#category_id').val('');
    $('#category_name').val('');
    $('#daily_limit').val('');
    $('#modalTitle').text('Add Category');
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
