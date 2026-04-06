<?php
require '../../../../config/database.php'; // Replace with your database connection script

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id = intval($_POST['item_id']);

    $sql = "SELECT 
    gcs.lot_no, 
    gcs.lot_sg_id,
    u.unit, 
    ls.quality_a as total_quality_a,
    ls.tray_size, 
    ls.updated_at,
    im.item_name,
    im2.item_name as tray_name,
    im2.variation_id,
    ls.updated_at,
    sg.tray_item_id,
    iv.variation_value
FROM 
    lot_sorting ls
LEFT JOIN 
    lot_gcs gcs ON ls.lot_gcs_id = gcs.lot_gcs_id
LEFT JOIN 
	lot_sg  sg ON gcs.lot_sg_id = sg.lot_sg_id
LEFT JOIN 
	items_master im2 ON sg.tray_item_id = im2.item_id 
LEFT JOIN 
    items_master im ON gcs.item_id = im.item_id
LEFT JOIN 
	items_variations iv ON im2.variation_id = iv.variation_id
LEFT JOIN 
    users u ON ls.supervisor_gcs_id = u.user_id
WHERE 
    ls.lot_gcs_id = ?
    AND ls.lot_status = 'Ready To Dispatch' 
    AND ls.avail = 'Yes' 
    AND ls.quality_a > 0";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('i', $item_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        echo json_encode($data);
    } else {
        echo json_encode(['error' => 'Failed to prepare statement.']);
    }
} else {
    echo json_encode(['error' => 'Invalid request.']);
}
