<?php
$current_page = "Request";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

// Retrieve the lot_sg_id ID from the AJAX request
$request_id = $_GET['id'];

// Initialize an empty array to store results
$results = [];

// Query to retrieve data from your database
$sql = "SELECT 
rq.request_id, rq.request_for, rq.lot_sg_id, rq.item_id, rq.quantity_requested, rq.item_used, rq.item_remaining, rq.item_returned, rq.request_status, rq.supervisor_user_id, rq.created_at, rq.lot_no, rq.tray_item_id, rq.tray_quantity_requested, rq.coco_item_id, rq.coco_quantity_requested, rq.return_status, rq.remark,
im.item_name, im.category_id, im2.item_name as tray_name,im3.item_name as coco_name, iv.variation_id, im.quantity_in_stock,
iv.variation_type, iv.variation_value,
ic.category_name AS seed_category_name, ic.parent_category_id AS parent_id,
ic2.category_name AS parent_category_name
FROM 
request rq 
JOIN 
items_master im ON rq.item_id = im.item_id
JOIN 
items_master im2 ON rq.tray_item_id = im2.item_id
JOIN 
items_master im3 ON rq.coco_item_id = im3.item_id
JOIN 
items_variations iv ON iv.variation_id = im.variation_id
JOIN 
items_categories ic ON im.category_id = ic.category_id
LEFT JOIN 
items_categories ic2 ON ic.parent_category_id = ic2.category_id
WHERE rq.request_id = $request_id";

// Execute the query
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if ($result) {
    // Fetch associative array of each row and add it to the $results array
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
} else {
    // If the query failed, handle the error (e.g., display an error message)
    echo "Error: " . mysqli_error($conn);
}


?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Request</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Request</li>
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
                    <div class="card curve-card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#tableList" data-toggle="tab"><i class="fa-solid fa-seedling"></i>
                                    </a></li>
                                <li class="nav-item"><a class="nav-link" href="request.php">Request List</a>
                                </li>

                            </ul>
                        </div><!-- /.card-header -->
                        <div class="card-body">
                            <div class="tab-content">
                                <?php
                                // Assuming you have fetched data from the database and stored it in $results array
                                foreach ($results as $editrow) {
                                ?>

                                    <form action="actions/supervisor_sg/update_request.php" method="post" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <!-- <div class="card-header curve-card">
                                                <h3 class="card-title"><img src="../assets/uploads/icons/Sowing.png" alt="Icon" width="50" height="50" class="mr-2"> Return form</h3>

                                            </div> -->
                                            <div class="row mt-2">




                                                <input type="number" class="form-control" name="request_id" id="request_id" value="<?php echo $request_id; ?>" required>
                                                <input type="datetime" class="form-control" name="created_at" value="<?php echo $editrow['created_at']; ?>"  required>
                                                <input type="text" class="form-control" name="request_for" id="request_for" value="<?php echo $editrow['request_for']; ?>"  required>

                                                    
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Demand at</label>

                                                        <h4><b><time datetime="<?php echo $editrow['created_at']; ?>"><?php echo $editrow['created_at']; ?></time></b></h4>
                                                    </div>
                                                </div>

                                                


                                            </div>
                                            <div class="row mt-3">

                                                <div class="col-md-12 ">
                                                    <div class="form-group">
                                                        <label for="">Production Qty</label>
                                                        <input type="number" class="form-control" name="capacity" id="capacity" hidden required>
                                                        <input type="number" class="form-control" name="production" id="production" hidden required>
                                                        <h4 id="spqtyh"><b><span id="spqty" class="text-success"></span> Plants</b></h4>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-lg-2">
    <label>Category</label>
    <div class="input-group">
        <select id="parent_category" name="parent_category" class="select2 form-control" required>
            <option disabled selected>Select Category</option>
            <?php
            $sql = "SELECT * FROM `items_categories` WHERE `category_name` IN ('Seed') AND `parent_category_id` = 0";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $selected = $editrow['parent_category'] == $row['category_id'] ? 'selected' : '';
                    echo "<option value=\"" . htmlspecialchars($row['category_id']) . "\" $selected>" . htmlspecialchars($row['category_name']) . "</option>";
                }
            } else {
                echo "<option disabled>No seed categories found</option>";
            }
            ?>
        </select>
    </div>
</div>
                                                <div class="col-sm-12 col-lg-2">
                                                    <label>Crop</label>
                                                    <div class="input-group">
                                                        <select id="seed_category" name="seed_id" class="select2 form-control" required>
                                                            <option disabled selected>Select Crop</option>

                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-lg-2">
                                                    <label> Variety</label>
                                                    <div class="input-group">
                                                        <select id="seed_item" name="seed_variety_id" class="select2 form-control" required>
                                                            <option disabled selected>Select Variety</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-lg ">
                                                    <label> Packets Size</label>
                                                    <div class="input-group">
                                                        <select id="seed_variation" name="packets_size" class="select2 form-control" required>
                                                            <option disabled selected>Select Packets Size</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-sm-12 col-lg-2">
                                                    <div class="form-group">
                                                        <label for="">Qty in Stock</label>
                                                        <input type="number" class="form-control" name="qty" id="qty" readonly required>

                                                    </div>
                                                </div>
                                                <div class="col-sm-12 col-lg-2">
                                                    <div class="form-group">
                                                        <label for="">Qty</label>
                                                        <input type="number" class="form-control" name="packets_qty" id="PacketsQty" min="1" max="" required>
                                                        <input type="hidden" class="form-control" name="supervisor_user_id" value="<?php echo $_SESSION['user_id']; ?>" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <label for="">Trey Cup Size</label>
                                                    <div class="input-group">
                                                        <select id="tray_item_id" name="tray_item_id" class="select2 form-control" required>
                                                            <option disabled selected>Select Category</option>
                                                            <?php
                                                            // Your PHP code to fetch seed categories from the database
                                                            // SQL query to fetch seed categories
                                                            $traysql = "SELECT im.item_id, im.item_name FROM items_master im JOIN items_categories ic ON im.category_id = ic.category_id WHERE ic.parent_category_id = 11"; // Assuming the top-level category for seeds is 1

                                                            $trayresult = mysqli_query($conn, $traysql);

                                                            // Check if any rows were returned
                                                            if (mysqli_num_rows($trayresult) > 0) {
                                                                // Loop through categories to generate options
                                                                while ($trayrow = mysqli_fetch_assoc($trayresult)) {
                                                                    echo "<option value=\"{$trayrow['item_id']}\">{$trayrow['item_name']}</option>";
                                                                }
                                                            } else {
                                                                echo "<option disabled>No Tray found</option>";
                                                            }
                                                            ?>

                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 ">
                                                    <div class="form-group">
                                                        <label for="TrayQtyStock">Trey Qty in Stock</label>
                                                        <input type="number" class="form-control" name="TrayQtyStock" id="TrayQtyStock" readonly required>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 ">
                                                    <div class="form-group">
                                                        <label for="TreyQty">Trey Qty</label>
                                                        <input type="number" class="form-control" name="tray_quantity_requested" id="TreyQty" value="<?php echo $editrow['tray_quantity_requested']; ?>" min="1" max="" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <label for="">Cocopeat</label>
                                                    <div class="input-group">
                                                        <select id="coco_item_id" name="coco_item_id" class="select2 form-control" required>
                                                            <option disabled selected>Select Category</option>
                                                            <?php
                                                            // Your PHP code to fetch seed categories from the database
                                                            // SQL query to fetch seed categories
                                                            $cocosql = "SELECT im.item_id, im.item_name FROM items_master im JOIN items_categories ic ON im.category_id = ic.category_id WHERE ic.parent_category_id = 52"; // Assuming the top-level category for seeds is 1

                                                            $cocoresult = mysqli_query($conn, $cocosql);

                                                            // Check if any rows were returned
                                                            if (mysqli_num_rows($cocoresult) > 0) {
                                                                // Loop through categories to generate options
                                                                while ($cocorow = mysqli_fetch_assoc($cocoresult)) {
                                                                    echo "<option value=\"{$cocorow['item_id']}\">{$cocorow['item_name']}</option>";
                                                                }
                                                            } else {
                                                                echo "<option disabled>No coco found</option>";
                                                            }
                                                            ?>

                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 ">
                                                    <div class="form-group">
                                                        <label for="cocoQtyStock">Cocopeat Qty in Stock</label>
                                                        <input type="number" class="form-control" name="cocoQtyStock" id="cocoQtyStock" readonly required>

                                                    </div>
                                                </div>
                                                <div class="col-md-4 ">
                                                    <div class="form-group">
                                                        <label for="coco_quantity_requested">Cocopeat Qty</label>
                                                        <input type="number" class="form-control" name="coco_quantity_requested" id="coco_quantity_requested" min="1" max="" required>
                                                    </div>
                                                </div>



                                            </div>



                                        </div>
                                        <div class="card-footer text-center">
                                            <button onclick="history.back()" type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Back</button>
                                            <button type="submit" class="btn my-btn-primary-color curve-card" id="editMemberBtn">
                                                <span id="">Save Changes</span>

                                            </button>
                                        </div>

                                    </form>

                                <?php } ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require('includes/footer.php'); ?>
<script src="ajax/supervisor_sg/update_status.js"></script>
<script src="ajax/supervisor_sg/manage_job.js"></script>
<script src="ajax/supervisor_sg/fetch_category.js"></script>
<script src="ajax/supervisor_sg/fetch_seed_items.js"></script>
<script src="ajax/supervisor_sg/fetch_seed_packet_sizes.js"></script>
<script src="ajax/supervisor_sg/fetch_trays.js"></script>
<script src="ajax/supervisor_sg/fetch_coco.js"></script>

<script src="ajax/supervisor_sg/delete_job.js"></script>






<script>
    // JavaScript code to handle change event of the return_status dropdown
    // document.getElementById('return_status').addEventListener('change', function() {
    //     var returnStatus = this.value;
    //     if (returnStatus === '1') { // If "Yes All Used" is selected
    //         // Set tray_returned and item_returned to 0
    //         document.getElementById('tray_returned').value = '0';
    //         document.getElementById('item_returned').value = '0';
    //         // Set return_status to 1
    //         document.getElementById('return_status').value = '1';
    //         // Disable input fields
    //         document.getElementById('tray_returned').setAttribute('readonly', true);
    //         document.getElementById('item_returned').setAttribute('readonly', true);
    //     } else if (returnStatus === '0') { // If "No All Used" is selected
    //         // Enable input fields
    //         document.getElementById('tray_returned').removeAttribute('readonly');
    //         document.getElementById('item_returned').removeAttribute('readonly');
    //     }
    // });
    $(document).ready(function() {
        // Event listener for tray_item change event
        $('#TreyQty').change(function() {
            console.log("click this for capable tray")
            let itemId = $(this).val(); // Get the selected tray item ID
            let capacity = $('#capacity').val();

            let production = capacity * itemId;



            // AJAX request
            $('#production').val(production);
            $('#spqty').html(production);
            // $('#TrayQtyStock').val(quantityInStock);

        });
    });
</script>