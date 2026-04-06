<?php
$current_page = "Party details";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Party details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Party details</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- curve-card -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">
                                    <h3 class="card-title">Party details</h3>
                                </div>
                                <div class="col-md-1">

                                    <button type="button" class="btn btn-md add-button curve-card" data-toggle="modal"
                                        data-target="#add_customer_modal">
                                        <i class="fa fa-plus" aria-hidden="true"></i> Add New
                                    </button>


                                </div>

                            </div>
                        </div>
                        <!-- /.card-header -->
                        <?php
                        // Fetch customer details from the database
                        $sql = "SELECT * FROM customers";
                        $result = $conn->query($sql);
                        ?>
                        <div class="card-body table-responsive ">
                            <table class="table nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Mobile Number</th>
                                        <th>Alternate Mobile Number</th>
                                        <th>Village</th>
                                        <th>Taluka</th>
                                        <th>District</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>
                        <td>{$row['customer_id']}</td>
                        <td>{$row['customer_name']}</td>
                        <td>{$row['customer_mobile']}</td>
                        <td>{$row['alternate_customer_mobile']}</td>
                        
                        <td>{$row['customer_village']}</td>
                        <td>{$row['customer_taluka']}</td>
                        <td>{$row['customer_district']}</td>
                        <td>
                            <a class='btn btn-info btn-sm rounded-pill' href='edit_customer.php?id={$row['customer_id']}' data-toggle='tooltip' data-placement='top' title='Edit'>
                                <i class='fa fa-pencil fs-18'></i>
                            </a>
                            <a class='btn btn-danger btn-sm rounded-pill delete_customer' href='#' data-id='{$row['customer_id']}' data-toggle='tooltip' data-placement='top' title='Delete'>
                                <i class='fa fa-trash fs-18'></i>
                            </a>
                        </td>
                      </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='7'>No customers found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>




                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
        </div>

    </section>
</div>



<?php require('models/add_customer_modal.php'); ?>




<?php require('includes/footer.php'); ?>
<script src="ajax/update_status.js"></script>

<script src="ajax/manage_job.js"></script>
<script src="ajax/delete_item_master.js"></script>


<script>
    document.addEventListener('DOMContentLoaded', (event) => {
        document.querySelectorAll('.delete_customer').forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const customerId = this.getAttribute('data-id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Make AJAX request to delete customer
                        fetch('actions/delete_customer.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ customer_id: customerId }),
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire(
                                        'Deleted!',
                                        data.message,
                                        'success'
                                    ).then(() => {
                                        // Reload the page to reflect changes
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire(
                                        'Error!',
                                        data.message,
                                        'error'
                                    );
                                }
                            })
                            .catch((error) => {
                                console.error('Error:', error);
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong.',
                                    'error'
                                );
                            });
                    }
                });
            });
        });
    });
</script>


<script>
    // Check if the session variable for status is set
    <?php
    if (isset($_SESSION['status'])) {
        ?>

        // Display the appropriate SweetAlert message based on the status
        <?php
        if ($_SESSION['status_code'] == 'success') {
            ?>
            swal.fire("Success", "<?php echo $_SESSION['status']; ?>", "success");
            <?php
        } else if ($_SESSION['status_code'] == 'error') {
            ?>
                swal.fire("Error", "Error: <?php echo $_SESSION['status']; ?>", "error");
            <?php
        }
        ?>


        // Unset the session variable after displaying the alert
        <?php
        unset($_SESSION['status']);
        unset($_SESSION['status_code']);
        ?>

        <?php
    }
    ?>
</script>