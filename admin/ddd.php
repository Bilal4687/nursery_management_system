                     <div class="card">
                                            <div class="card-header bg-primary text-white">
                                                New Order
                                            </div>
                                            <table class="table table-sm summary" style="margin: 0 auto; text-align: center;">
                                                <thead>
                                                    <tr>
                                                    <?php
                                                    function getBadgeStyle($status)
                                                    {
                                                        switch ($status) {
                                                            case 'New Order':
                                                                return 'primary';
                                                            case 'Cancelled':
                                                                return 'danger';
                                                            default:
                                                                return 'background-color: #f8f9fa; color: black;';
                                                        }
                                                    }

                                                    $single_status_selected = isset($_GET['order_status']) && $_GET['order_status'] !== 'All';

                                                    if ($single_status_selected) {
                                                        $status = $_GET['order_status'];
                                                        $style = getBadgeStyle($status);
                                                        echo "<th class='w-100 $style'>$status</th>";
                                                    } else {
                                                        $all_statuses = [
                                                            'New Order',
                                                            'Cancelled'
                                                        ];

                                                        foreach ($all_statuses as $status) {
                                                            $style = getBadgeStyle($status);
                                                            echo "<th class='w-50 $style'  >$status</th>";
                                                        }
                                                    }
                                                    ?>
                                                        <th>Variety Name</th>
                                                        <th>No. Of Order Count</th>
                                                        <th>Order Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <?php

                                                    $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || $single_status_selected;

                                                    if ($filters_applied) {
                                                        $where_conditions_count = [];
                                                        $params = [];

                                                        if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                            $from_date = $_GET['from_date'];
                                                            $where_conditions[] = "o.order_date >= ?";
                                                            $params[] = $from_date;
                                                        }

                                                        if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                            $to_date = $_GET['to_date'];
                                                            $where_conditions[] = "o.order_date <= ?";
                                                            $params[] = $to_date;
                                                        }

                                                        if ($single_status_selected) {
                                                            $order_status = $_GET['order_status'];
                                                            $where_conditions[] = "o.order_status = ?";
                                                            $params[] = $order_status;
                                                        }
                                                        $where_conditions[] = "o.order_status = 'New Order'";
                                                    $where_sql = count($where_conditions) > 0 ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

                                                                                            // Updated query to get order count and quantity grouped by item name and order status
                                                $sql = "SELECT im.item_name, o.order_status, COUNT(*) AS order_count, SUM(oi.quantity) AS total_quantity 
                                                    FROM orders o 
                                                    LEFT JOIN order_items oi ON o.order_id = oi.order_id 
                                                    LEFT JOIN items_master im ON oi.item_id = im.item_id 
                                                    $where_sql 
                                                    GROUP BY im.item_name, o.order_status";

                                            $stmt = $conn->prepare($sql);
                                            if ($stmt === false) {
                                                die('Prepare failed: ' . htmlspecialchars($conn->error));
                                            }

                                            if (!empty($params)) {
                                                $types = str_repeat('s', count($params));
                                                $stmt->bind_param($types, ...$params);
                                            }

                                            $stmt->execute();
                                            $result = $stmt->get_result();

                                            if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                                    $style = getBadgeStyle($row['order_status']);
                                                    echo "<tr>";
                                                    echo "<td class='$style'>" . htmlspecialchars($row['order_status']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['item_name']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['order_count']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['total_quantity']) . "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='4'>No data available for the applied filters.</td></tr>";
                                            }

                                            $stmt->close();
                                        } else {
                                            echo "<tr><td colspan='4'>Please apply filters to see the data.</td></tr>";
                                        }
                                        ?>
                                        </tbody>
                                            </table>
                                        </div>