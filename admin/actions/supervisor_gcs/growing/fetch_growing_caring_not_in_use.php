<?php
require_once '../../../../config/database.php';

$page = isset($_GET['page']) ? $_GET['page'] : 1;
$recordsPerPage = 3; // Updated to show 10 records per page

$offset = ($page - 1) * $recordsPerPage;

$sql = "SELECT 
ic.category_id, 
ic.category_name, 
im.item_name, 
im.category_id, 
im.variation_id, 
gcs.lot_sg_id, 
gcs.lot_gcs_id, 
gcs.seed_id, 
gcs.seed_variety_id, 
gcs.lot_no, 
gcs.tray_size, 
gcs.tray_qty, 
gcs.sowing_date, 
gcs.delivery_date, 
gcs.date_of_movement_crop, 
gcs.transfered_to_shed, 
gcs.qty_moved_on_bed,
gcs.lot_status
FROM 
    lot_gcs gcs 
LEFT JOIN 
    items_categories ic ON gcs.seed_id = ic.category_id
LEFT JOIN 
    items_master im ON gcs.seed_variety_id = im.item_id
ORDER BY lot_gcs_id DESC LIMIT $offset, $recordsPerPage";

$result = $conn->query($sql);

if (!$result) {
    die("Error executing the query: " . $conn->error);
}
function generateTableRow($row)
{
    $selectedGrowing = ($row['lot_status'] === 'Growing') ? 'selected' : '';
    $selectedCaring = ($row['lot_status'] === 'Caring') ? 'selected' : '';
    $selectedDone = ($row['lot_status'] === 'Done') ? 'selected' : '';

    return <<<HTML
    <tr>
        <td>{$row['lot_gcs_id']}</td>
        <td>{$row['sowing_date']}</td>
        <td>{$row['category_name']}</td>
        <td>{$row['item_name']}</td>
        <td>{$row['lot_no']}</td>
        <td>{$row['tray_size']}</td>
        <td>{$row['tray_qty']}</td>
        <td>{$row['date_of_movement_crop']}</td>
        <td>{$row['transfered_to_shed']}</td>
        <td>{$row['qty_moved_on_bed']}</td>
        <td>
            <select class="form-control status-dropdown" data-id="{$row['lot_gcs_id']}" data-previous-value="{$row['lot_status']}">
                <option value="Growing" $selectedGrowing >Growing</option>
                <option value="Caring" $selectedCaring >Caring</option>
                <option value="Caring" $selectedDone >Done</option>
            </select>
        </td>

        <td class="project-actions text-center">
            <a class="btn btn-primary btn-sm rounded-pill growing_details" data-toggle="modal" data-target="#growing_details_model" data-lot-id="{$row['lot_gcs_id']}">
                <i class="fa fa-eye fs-18"></i>
            </a>

            

            <a class="btn btn-info btn-sm rounded-pill" data-toggle="modal" data-target="#request_material_modal" data-lot-id="{$row['lot_gcs_id']}">
                <i class="fa fa-pencil fs-18"></i>
            </a>

            <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#" data-id="1" data-toggle="tooltip" data-placement="top" title="Delete">
                <i class="fa fa-trash fs-18"></i>
            </a>
        </td>
    </tr>
HTML;
}


$tableRows = '';
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $tableRows .= generateTableRow($row);
    }
} else {
    $tableRows = '<tr><td colspan="8">No data available</td></tr>';
}

// Get the total number of records
$totalRecordsSql = "SELECT COUNT(*) as count FROM lot_gcs";
$totalRecordsResult = $conn->query($totalRecordsSql);
$totalRecords = $totalRecordsResult->fetch_assoc()['count'];

// Calculate the total number of pages
$totalPages = ceil($totalRecords / $recordsPerPage);
?>

<table id="example" class="table table-bordered table-striped text-center no-border">
    <thead>
        <tr>
            <th>#</th>
            <th>Seed Sowing Date</th>
            <th>Seed </th>
            <th>Seed Variety</th>
            <th>Lot No</th>
            <th>Tray Size</th>
            <th>Tray Qty</th>
            <th>Date Of Movement Crop </th>
            <th>Transfer To Shed Section </th>
            <th>Qty.moved on Bed </th>
            <th>Lot Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?= $tableRows ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="9">
                <ul class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="#" onclick="loadTable(<?= $i ?>)"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </td>
        </tr>
    </tfoot>
</table>

<?php
$conn->close();
?>
<script>
  
  
    function UpdateLotStatus(id) {
        // Send AJAX request to fetch data
        $.ajax({
            url: 'actions/supervisor_gcs/growing/fetch_growing_details_on_modal.php', // Replace with the actual endpoint to fetch data
            type: 'POST',
            data: {
                id: id
            },
            success: function(response) {
                // Populate modal with fetched data
                console.log('response', response);
                $('.modal-body').html(response);
                $('#growing_details_model').modal('show'); // Show the modal
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }
</script>

<script>
 $(document).ready(function() {
    // Handle change event for status dropdown
    $('.status-dropdown').change(function() {
        var lotId = $(this).data('id');
        var newStatus = $(this).val();
        var previousValue = $(this).data('previous-value'); // Get the previous value from data attribute
      
        // Display confirmation dialog using SweetAlert2
        Swal.fire({
            title: 'Are you sure?',
            text: "To move selected batch/lot to the next level!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, confirm it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // User confirmed, update the lot status
                updateLotStatus(lotId, newStatus);
            } else {
                $(this).val(previousValue);
            }
        });
    });

    // Function to update lot status via AJAX
    function updateLotStatus(lotId, newStatus) {
        $.ajax({
            url: 'actions/supervisor_gcs/growing/update_lot_status.php', // Replace with the actual endpoint
            type: 'POST',
            data: {
                lot_gcs_id: lotId,
                new_status: newStatus
            },
            success: function(response) {
                // Handle success response
                console.log('Status updated successfully:', response);
                toastr.info("Record updated!");
            },
            error: function(xhr, status, error) {
                // Handle error response
                console.error('Error updating status:', error);
                toastr.error("Failed to update record!");
            }
        });
    }
});

</script>
