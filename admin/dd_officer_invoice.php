<?php
$current_page = "DD Officer Order Booking";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');

?>

<style>
    @media print {
        @page {
            size: landscape;
        }

    }

    .border-black {
        border: 1px solid black;
    }

    .border-black th,
    .border-black td {
        border: 1px solid black;
    }



    .landscape {
        width: 100%;
        height: auto;
        transform: rotate(90deg);
        transform-origin: left top;
    }

    .print-area {

        /* Center the print area */
        width: 95%;
        /* Adjust width as needed */
        border: 1px solid #000;
        /* Add border for visual separation */
    }


    .d-flex {
        display: flex;
    }

    .justify-content-space-around {
        justify-content: space-around;
    }

    .border-box {
        border: 1px solid black;
        /* Black border */
        padding-left: 20px;
        /* Padding inside the box */
        padding-right: 20px;
        /* Padding inside the box */
        padding-top: 10px;
        /* Padding inside the box */
        padding-bottom: 10px;
        /* Padding inside the box */
        margin: 5px;
        /* Margin around the box */
        display: flex;
        /* Use Flexbox */
        align-items: flex-end;
        /* Align items to the bottom */
        justify-content: center;
        /* Center items horizontally */
        height: 100px;
        /* Set a fixed height for demonstration */
    }
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <a href="dd_officer_order_list.php" class="text-dark btn btn-md add-button  curve-card">Back</a>
                        <a href="javascript:void(0);" onclick="location.reload();" class="curve-card btn btn-default generate_invoice"><i class="fas fa-print"></i></a>
                    </h1>

                </div>
            </div>
        </div>
    </div>

    <?php
    function convertNumberToWords($number)
    {
        $words = array(
            '0' => 'Zero',
            '1' => 'One',
            '2' => 'Two',
            '3' => 'Three',
            '4' => 'Four',
            '5' => 'Five',
            '6' => 'Six',
            '7' => 'Seven',
            '8' => 'Eight',
            '9' => 'Nine',
            '10' => 'Ten',
            '11' => 'Eleven',
            '12' => 'Twelve',
            '13' => 'Thirteen',
            '14' => 'Fourteen',
            '15' => 'Fifteen',
            '16' => 'Sixteen',
            '17' => 'Seventeen',
            '18' => 'Eighteen',
            '19' => 'Nineteen',
            '20' => 'Twenty',
            '30' => 'Thirty',
            '40' => 'Forty',
            '50' => 'Fifty',
            '60' => 'Sixty',
            '70' => 'Seventy',
            '80' => 'Eighty',
            '90' => 'Ninety'
        );

        if ($number < 20) {
            return $words[$number];
        } elseif ($number < 100) {
            $tens = floor($number / 10) * 10;
            $units = $number % 10;
            return $words[$tens] . ($units ? '-' . $words[$units] : '');
        } elseif ($number < 1000) {
            $hundreds = floor($number / 100);
            $remainder = $number % 100;
            return $words[$hundreds] . ' Hundred' . ($remainder ? ' and ' . convertNumberToWords($remainder) : '');
        } elseif ($number < 100000) {
            $thousands = floor($number / 1000);
            $remainder = $number % 1000;
            return convertNumberToWords($thousands) . ' Thousand' . ($remainder ? ' and ' . convertNumberToWords($remainder) : '');
        } elseif ($number < 10000000) {
            $lakhs = floor($number / 100000);
            $remainder = $number % 100000;
            return convertNumberToWords($lakhs) . ' Lakh' . ($remainder ? ' and ' . convertNumberToWords($remainder) : '');
        } else {
            $crores = floor($number / 10000000);
            $remainder = $number % 10000000;
            return convertNumberToWords($crores) . ' Crore' . ($remainder ? ' and ' . convertNumberToWords($remainder) : '');
        }
    }
    ?>

    <div class="col-md-12">
        <div class="row justify-content-center">
            <?php
            // Assuming order_ids are stored in a session variable as an array
            if (isset($_SESSION['selected_order_ids']) && !empty($_SESSION['selected_order_ids'])) {
                $selected_order_ids = $_SESSION['selected_order_ids'];
                // Fetch data for the selected order IDs from the database
                $ids = implode(",", array_map('intval', $selected_order_ids)); // Sanitize order IDs
            
                
                // Modified SQL query to fetch data for all selected orders
                $sql = "SELECT o.updated_at, o.order_date, o.transport_charges, o.balance, o.customer_name, o.customer_mobile, o.customer_address, o.order_id, oi.item_name, oi.quantity, oi.Price, o.total_amount, o.advance_payment
                    FROM orders o
                    JOIN order_items oi ON o.order_id = oi.order_id
                    WHERE o.order_id IN ($ids)";

                $result = mysqli_query($conn, $sql);

                if ($result->num_rows > 0) {
                    // Initialize variables to aggregate data
                    $items = [];
                    $customer_name = '';
                    $customer_mobile = '';
                    $customer_address = '';
                    $transport_charges = 0;
                    $total_sum = 0;
                    $advance_sum = 0;
                    $balance_sum = 0;

                    while ($row = $result->fetch_assoc()) {
                        // Store customer details from the first order
                        if (empty($customer_name)) {
                            $customer_name = $row['customer_name'];
                            $customer_mobile = $row['customer_mobile'];
                            $customer_address = $row['customer_address'];
                        }
                        $transport_charges += $row['transport_charges'];

                        // Group items by name and accumulate their quantities and totals
                        $item_key = $row['item_name'];
                        if (!isset($items[$item_key])) {
                            $items[$item_key] = [
                                'quantity' => 0,
                                'price' => $row['Price'],
                                'advance_payment' => $row['advance_payment'],
                                'balance' => $row['balance'],
                                'updated_at' => $row['updated_at']
                            ];
                        }
                        $items[$item_key]['quantity'] += $row['quantity'];
                        $total_sum += $row['Price'] * $row['quantity'];
                        $advance_sum += $row['advance_payment'];
                        $balance_sum += $row['balance'];
                        $updatedAt = $row['updated_at']; // e.g. '2025-06-06 06:01:25'


                        $updated_at_formattedDate = date('d - M - Y', strtotime($updatedAt));
                        $updated_at_formattedDate = strtolower($updated_at_formattedDate); // to get 'jun' instead of 'Jun'
                   
                    
                    }

                    $totalRoundOff = floor($total_sum / 10) * 10;

                    $finalPayableAmount = $totalRoundOff + $transport_charges - $advance_sum;


                    // Prepare a single invoice with all collected data
            ?>
                    <div id="print-area" class="print-area">
                        <div class="card">
                            <div class="card-header" style="padding: 0px; border-color: black; margin-bottom: 5px">
                                <!--    <div class="row invoice-info justify-content-between align-items-center">
                                    <div class="col-6 invoice-col">
                                        <div class="ml-2">
                                            <strong><i class="fa-solid fa-location-dot"></i> अंकुर रोप वाटीका, मुंडवाडी, ता. कन्नड, जि.छ. संभाजीनगर. </strong><br>
                                            <strong><i class="fa-solid fa-envelope"></i> ankurropvatika111@gmail.com</strong><br>
                                            <strong><i class="fa-solid fa-phone-volume"></i> 78759 34040</strong><br>
                                        </div>
                                    </div>
                                    <div class="col-2 invoice-col mt-2">
                                        <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="80" height="">
                                    </div>
                                </div>-->
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-sm" style="margin-top: -18px; margin-bottom: 10px; border: 1px solid black;">
                                            <tbody>
                                                <tr>
                                                    <td style="border-top: 1px solid black;"><strong>Name:</strong></td>
                                                    <td style="border-top: 1px solid black;"><strong> <?= $customer_name ?> </strong></td>
                                                    <td style="border-top: 1px solid black; border-left: 1px solid black;"><strong>Date:</strong></td>
                                                    <td style="border-top: 1px solid black;"><strong> <?= date("d-M-Y"); ?> </strong></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Mobile:</strong></td>
                                                    <td style="border-bottom: 1px solid black;"><strong> <?= $customer_mobile ?> </strong></td>
                                                    <td style="border-left: 1px solid black; border-bottom: 1px solid black"><strong>Order Number:</strong></td>
                                                    <td style="border-bottom: 1px solid black"><strong> ARV<?= implode(', ARV', $_SESSION['selected_order_ids']); ?></strong></td>
                                                </tr>
                                                <tr>
                                                    <td style="border-top: 1px solid black"><strong>Address:</strong></td>
                                                    <td><strong> <?= $customer_address ?> </strong></td>
                                                </tr>
                                                

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <hr>
                                <div class="row" style="margin-top: -36px; margin-bottom: -28px;">
                                    <div class="col-md-12">
                                        <table class="table table-sm mb-0 border-black">
                                            <thead>
                                                <th>sr no</th>
                                                <th>रोपांची जात</th>
                                                <th>Delivery Date</th>
                                                <th>रोपांची संख्या</th>
                                                <th>Price (मूल्य)</th>
                                                <th>Advance (ऍडव्हान्स)</th>
                                                <!-- <th>Balance (शिल्लक)</th> -->
                                                <th>Total</th>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $counter = 1;
                                                foreach ($items as $item_name => $item_details) {
                                                    // $totalAmountInWords = convertNumberToWords($balance_sum);
                                                    $totalAmountInWords = convertNumberToWords($finalPayableAmount);
                                                    $item_total = $item_details['price'] * $item_details['quantity']; // Calculate total for each item
                                                     $updated_at_formattedDate = date('d - M - Y', strtotime($item_details['updated_at']));
                                                        $updated_at_formattedDate = strtolower($updated_at_formattedDate);
                                                ?>
                                                    <tr>
                                                        <td><?= $counter++; ?></td>
                                                        <td><?= $item_name; ?></td>
                                                        <td><?= $updated_at_formattedDate; ?></td>
                                                        <td><?= $item_details['quantity']; ?></td>
                                                        <td><?= $item_details['price']; ?></td>
                                                        <td><?= $item_details['advance_payment']; ?></td>
                                                        <!-- <td><?= $item_details['balance']; ?></td> -->
                                                        <td><?= $item_total; ?></td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                                <tr>
                                                    <th colspan="4"></th>
                                                    <th style="text-align:right;">Total :</th>
                                                    <th><?= $advance_sum; ?></th>
                                                    <!-- <th><?= $balance_sum; ?></th> -->
                                                    <th><?= $total_sum; ?></th>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="5" style="text-align:right;">Transport Charges:</th>
                                                    <th colspan="1" style=""><?= $transport_charges; ?></th>
                                                    <th colspan="1"></th>
                                                </tr>
                                                <!-- <tr>
                                                    <th colspan="5" style="text-align:right;">Grand Total Amount:</th>
                                                    <th colspan="1"><?= $total_sum + $transport_charges; ?></th>
                                                    <th colspan="2"></th>
                                                </tr> -->
                                                <tr>
                                                    <th colspan="5" style="text-align:right;">Advance Payment:</th>
                                                    <th colspan="1"><?= $advance_sum; ?></th>
                                                    <th colspan="1"></th>
                                                </tr>
                                                <tr>
                                                    <th colspan="5" style="text-align:right;">Total Payable Amount:</th>
                                                    <!-- <th colspan="1"><?= $balance_sum; ?></th> -->
                                                    <th colspan="1"><?= $finalPayableAmount; ?></th>
                                                    <th colspan="1"></th>

                                                </tr>


                                            </tfoot>
                                        </table>
                                        <span>Rupees In Words : <i><?php echo $totalAmountInWords . ' Only/-' ?></i> </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div style="font-size: 10px;">
                                    <b>सुचना
                                        <br>
                                        १) प्रत्येक पिकाचे उत्पादन हे हवामान हंगाम नैसर्गिक वातावरण जमिनीचाप्रकार खते व औषधे यांचे योग्य नियोजन यावर अवलंबुन असते. त्यामुळे पिकाच्या उत्पन्नाची कोणतीही हमी देता येणार नाही. याची नोंद घ्यावी.
                                        <br>
                                        २) रोपे निकृष्ट दर्जाची असल्यास उतरवून न घेता परत वापस करावी.
                                        <br>
                                        ३) आमची जबाबदारी आपणास पूरवठा केलेल्या रोपांच्या किमती पर्यतच मर्यादित राहील.
                                    </b>
                                </div>
                                <div class="d-flex justify-content-space-around">
                                    <div class="col-md-6 border-box">
                                        <span>शेतकऱ्याची सही</span>
                                    </div>
                                    <div class="col-md-6 border-box">
                                        <span>दुसऱ्या व्यक्तीची सही</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                } else {
                    echo "<p>No orders found for the selected order IDs.</p>";
                }
            } else {
                echo "<p>No order IDs selected.</p>";
            }
            ?>
        </div>
    </div>







</div>


</div>
<!-- JavaScript -->
<script>
    window.onload = function() {
        var printContents = document.getElementById("print-area").innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        document.title = "Prebill Order Details";
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>

</body>

</html>