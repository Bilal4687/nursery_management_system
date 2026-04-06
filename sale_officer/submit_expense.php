<?php
$current_page = "Add Expense";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

$categories = mysqli_query($conn, "SELECT * FROM expense_categories WHERE status=1");

$error_messages = []; // define globally

if (isset($_POST['submit_expenses'])) {

    $user_id = $_SESSION['user_id'];
    $lat = $_POST['latitude'];
    $lng = $_POST['longitude'];

    if (empty($lat) || empty($lng)) {

        $error_messages[] = "Location not captured. Please allow location access.";

    } else {

        $success_count = 0;
        $session_spent_tracker = [];
        $validation_failed = false;

        // --- FIRST PASS: VALIDATION ---
        foreach ($_POST['amount'] as $key => $amount) {

            $category_id = $_POST['category_id'][$key];
            $travel_date = $_POST['travel_date'][$key];

            // Get category info
            $cat_res = mysqli_query($conn, "SELECT category_name, daily_limit FROM expense_categories WHERE category_id='$category_id'");
            $cat_data = mysqli_fetch_assoc($cat_res);

            $daily_limit = $cat_data['daily_limit'];

            // Get already spent in DB
            $spent_res = mysqli_query($conn, "SELECT SUM(amount) as total_spent 
                FROM expenses 
                WHERE user_id='$user_id'
                AND category_id='$category_id'
                AND travel_date='$travel_date'
                AND status != 'Rejected'");

            $spent_data = mysqli_fetch_assoc($spent_res);
            $already_spent_db = $spent_data['total_spent'] ?? 0;

            $tracker_key = $travel_date . '_' . $category_id;
            $already_spent_this_session = $session_spent_tracker[$tracker_key] ?? 0;

            $total_spent_today = $already_spent_db + $already_spent_this_session;

            $remaining_limit = $daily_limit - $total_spent_today;

            // LIMIT CHECK
            if ($amount > $remaining_limit) {

                $rem = number_format($remaining_limit, 2);
                $expense_no = $key + 1; // Used for serial number display in error

                $error_messages[] = "Expense #{$expense_no}: For <b>".$cat_data['category_name']."</b> on ".date('d M Y', strtotime($travel_date))." you already spent ₹".$total_spent_today.". Only ₹".$rem." remaining.";
                $validation_failed = true;

            } else {
                // Need to track spent amount so subsequent checks in the same session work correctly
                $session_spent_tracker[$tracker_key] =
                ($session_spent_tracker[$tracker_key] ?? 0) + $amount;
            }
        }

        // --- SECOND PASS: DB INSERTION (Only if validation passed) ---
        if (!$validation_failed) {
            foreach ($_POST['amount'] as $key => $amount) {

                $category_id = $_POST['category_id'][$key];
                $travel_date = $_POST['travel_date'][$key];
                $remarks = mysqli_real_escape_string($conn, $_POST['remarks'][$key]);

                // BILL IMAGE UPLOAD
                $bill_image = "";

                if (!empty($_FILES['bill_image']['name'][$key])) {

                    $file_name = time().'_'.$key.'_'.preg_replace("/[^a-zA-Z0-9.]/","_",$_FILES['bill_image']['name'][$key]);
                    $tmp_name = $_FILES['bill_image']['tmp_name'][$key];

                    $target_path = "../assets/uploads/bills/".$file_name;

                    if(move_uploaded_file($tmp_name,$target_path)){
                        $bill_image = $file_name;
                    }
                }

                // INSERT EXPENSE
                $query = "INSERT INTO expenses 
                (user_id, travel_date, category_id, amount, bill_image, remarks, latitude, longitude, status) 
                VALUES 
                ('$user_id','$travel_date','$category_id','$amount','$bill_image','$remarks','$lat','$lng','Pending')";

                if(mysqli_query($conn,$query)){
                    $success_count++;
                }
            }

            // SUCCESS REDIRECT
            if ($success_count > 0) {
                $_SESSION['status'] = "$success_count Expenses submitted successfully!";
                $_SESSION['status_code'] = "success";

                echo "<script>
                setTimeout(function(){
                    window.location.href='my_pending_expenses.php';
                },500);
                </script>";
            }
        }
    }
}
?>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(!empty($error_messages)) { ?>

<script>

Swal.fire({
    icon: 'error',
    title: 'Daily Limit Exceeded',
    html: `<?= implode("<br>", $error_messages); ?>`
});

</script>

<?php } ?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Add Travel Expenses</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <form id="expenseForm" method="POST" enctype="multipart/form-data">
                <div class="card card-premium">
                    <div class="card-body">
                        <div class="row">
                          
                            <input type="hidden" name="latitude" id="latitude" value="19.87">
                            <input type="hidden" name="longitude" id="longitude" value="75.33">
                            <!-- <div class="col-md-8 text-right">
                                <span id="gpsStatus" class="badge badge-warning p-2">
                                    <i class="fas fa-map-marker-alt"></i> Waiting for GPS...
                                </span>
                            </div> -->
                        </div>

                        <div id="expenseRows">
                            <?php 
                            $submitted_expenses = [];
                            if (isset($_POST['amount']) && !empty($error_messages)) {
                                foreach ($_POST['amount'] as $k => $v) {
                                    $submitted_expenses[] = [
                                        'travel_date' => $_POST['travel_date'][$k] ?? date('Y-m-d'),
                                        'category_id' => $_POST['category_id'][$k] ?? '',
                                        'amount' => $_POST['amount'][$k] ?? '',
                                        'remarks' => $_POST['remarks'][$k] ?? '',
                                    ];
                                }
                            }
                            if (empty($submitted_expenses)) {
                                $submitted_expenses[] = [
                                    'travel_date' => date('Y-m-d'),
                                    'category_id' => '',
                                    'amount' => '',
                                    'remarks' => '',
                                ];
                            }
                            ?>
                            
                            <?php foreach ($submitted_expenses as $index => $exp) : ?>
                            <div class="expense-row border p-3 mb-3 rounded position-relative">
                                <h5 class="border-bottom pb-2 mb-3 text-primary">Expense #<span class="sr-no"><?= $index + 1 ?></span></h5>
                                <div class="row">
                                       <div class="col-md-2">
                                <div class="form-group">
                                    <label>Bill Date</label>
                                    <input type="date" name="travel_date[]" class="form-control" required value="<?= htmlspecialchars($exp['travel_date']) ?>">
                                </div>
                            </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Category</label>
                                            <select name="category_id[]" class="form-control category-select" required>
                                                <option value="">Select Category</option>
                                                <?php mysqli_data_seek($categories, 0); ?>
                                                <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                                                    <option value="<?= $cat['category_id'] ?>" data-limit="<?= $cat['daily_limit'] ?>" <?= ($exp['category_id'] == $cat['category_id']) ? 'selected' : '' ?>><?= $cat['category_name'] ?> (Limit: <?= $cat['daily_limit'] ?>)</option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Amount</label>
                                            <input type="number" step="0.01" name="amount[]" class="form-control amount-input" required value="<?= htmlspecialchars($exp['amount']) ?>">
                                        </div>
                                    </div>
                                      <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Description</label>
                                            <textarea name="remarks[]" class="form-control" rows="1"><?= htmlspecialchars($exp['remarks']) ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Bill Upload (Image/PDF)</label>
                                            <input type="file" name="bill_image[]" class="form-control" accept="image/*,application/pdf">
                                            <?php if(isset($_POST['submit_expenses']) && !empty($error_messages)): ?>
                                            <small class="text-danger">Please re-select file if any</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                  
                                    <div class="col-md-1">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-danger btn-block remove-row"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <button type="button" id="addRow" class="btn btn-success"><i class="fas fa-plus"></i> Add Another Row</button>
                    </div>
                    <div class="card-footer">
                        <button type="submit" name="submit_expenses" id="submitBtn" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i> Submit All Expenses
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>

<script>
$(document).ready(function() {
    // Get Location
    // function getLocation() {
        // if (navigator.geolocation) {
        //     navigator.geolocation.getCurrentPosition(function(position) {
        //         $('#latitude').val(position.coords.latitude);
        //         $('#longitude').val(position.coords.longitude);
        //         $('#gpsStatus').removeClass('badge-warning').addClass('badge-success').html('<i class="fas fa-check"></i> Location Captured');
        //         $('#submitBtn').prop('disabled', false);
        //     }, function(error) {
        //         let errorMsg = "Please enable location access to submit expenses.";
        //         if(error.code == error.PERMISSION_DENIED) errorMsg = "Location access denied. Please enable it in browser settings.";
        //         $('#gpsStatus').removeClass('badge-warning').addClass('badge-danger').html('<i class="fas fa-times"></i> ' + errorMsg);
        //         Swal.fire('GPS Error', errorMsg, 'error');
        //     });
        // } else {
        //     $('#gpsStatus').removeClass('badge-warning').addClass('badge-danger').text('Geolocation not supported');
        // }
    // }
    
    // getLocation();

    function updateSerialNumbers() {
        $('.expense-row').each(function(index) {
            $(this).find('.sr-no').text(index + 1);
        });
    }

    // Add Row
    $('#addRow').click(function() {
        let newRow = $('.expense-row:first').clone();
        newRow.find('input, textarea').val('');
        newRow.find('input[type="date"]').val('<?= date('Y-m-d') ?>');
        newRow.find('select').val('');
        newRow.find('.limit-warning').remove();
        newRow.removeClass('bg-light-warning');
        $('#expenseRows').append(newRow);
        updateSerialNumbers();
    });

    // Remove Row
    $(document).on('click', '.remove-row', function() {
        if ($('.expense-row').length > 1) {
            $(this).closest('.expense-row').remove();
            updateSerialNumbers();
        } else {
            Swal.fire('Info', 'At least one expense row is required.', 'info');
        }
    });

    // Limit Warning
    $(document).on('keyup change', '.amount-input, .category-select', function() {
        let row = $(this).closest('.expense-row');
        let amount = parseFloat(row.find('.amount-input').val()) || 0;
        let limit = parseFloat(row.find('.category-select option:selected').data('limit')) || 0;
        
        if (limit > 0 && amount > limit) {
            row.addClass('bg-light-warning');
            if(!row.find('.limit-warning').length) {
                row.find('.amount-input').after('<small class="text-danger limit-warning">Exceeds daily limit!</small>');
            }
        } else {
            row.removeClass('bg-light-warning');
            row.find('.limit-warning').remove();
        }
    });
});
</script>

<style>
.bg-light-warning { background-color: #fff3cd !important; }
.card-premium { border-top: 5px solid #007bff; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
</style>
