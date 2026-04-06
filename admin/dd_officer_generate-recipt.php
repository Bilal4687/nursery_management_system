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
                        <a href="javascript:void(0);" onclick="history.back();" class="text-dark btn btn-md add-button  curve-card">Back</a>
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

        // Function to convert whole numbers
        function convertWholeNumber($number, $words)
        {
            if ($number < 20) {
                return $words[$number];
            } elseif ($number < 100) {
                $tens = floor($number / 10) * 10;
                $units = $number % 10;
                return $words[$tens] . ($units ? '-' . $words[$units] : '');
            } elseif ($number < 1000) {
                $hundreds = floor($number / 100);
                $remainder = $number % 100;
                return $words[$hundreds] . ' Hundred' . ($remainder ? ' and ' . convertWholeNumber($remainder, $words) : '');
            } elseif ($number < 100000) {
                $thousands = floor($number / 1000);
                $remainder = $number % 1000;
                return convertWholeNumber($thousands, $words) . ' Thousand' . ($remainder ? ' and ' . convertWholeNumber($remainder, $words) : '');
            } elseif ($number < 10000000) {
                $lakhs = floor($number / 100000);
                $remainder = $number % 100000;
                return convertWholeNumber($lakhs, $words) . ' Lakh' . ($remainder ? ' and ' . convertWholeNumber($remainder, $words) : '');
            } else {
                $crores = floor($number / 10000000);
                $remainder = $number % 10000000;
                return convertWholeNumber($crores, $words) . ' Crore' . ($remainder ? ' and ' . convertWholeNumber($remainder, $words) : '');
            }
        }

        // Split the number into whole and decimal parts
        $parts = explode('.', (string)$number);
        $wholePart = (int)$parts[0];
        $fractionalPart = isset($parts[1]) ? $parts[1] : '';

        // Convert the whole part to words
        $result = convertWholeNumber($wholePart, $words);

        // If there's a fractional part, convert it to words
        if ($fractionalPart) {
            $result .= ' point'; // Add 'point' before the fractional part
            // Convert each digit of the fractional part to words
            foreach (str_split($fractionalPart) as $digit) {
                $result .= ' ' . $words[$digit];
            }
        }

        return $result;
    }

    ?>


    <div class="col-md-12">

        <div class="row justify-content-center">
            <?php
            if (isset($_GET['id']) && !empty($_GET['id'])) {
                $order_id = $_GET['id'];

                $sql = "SELECT 
                o.order_id, o.customer_name, o.customer_mobile, o.customer_address, o.order_date, 
                o.delivery_date, o.transport_charges, o.total_amount, o.advance_payment, o.balance, o.order_status, 
                o.created_date,o.delivery_mode, 
                COALESCE(dl.lot_nos, 'Not Alloted') AS lot_nos, 
                COALESCE(dl.total_alloted_trays, 'Not Alloted') AS total_alloted_trays, 
                dl.delivery_date as actual_delivery_date,
                oi.order_item_id, oi.quantity, oi.Price, 
                im.item_name, ic.category_name, iv.variation_value, iv.variation_type,
                t.transport_id, t.driver_name, t.vehicle_no, t.entry_reading, t.exit_reading, t.platform_no, t.delivery_charges, t.out_date
            FROM 
                orders o 
            JOIN 
                order_items oi ON o.order_id = oi.order_id 
            JOIN 
                items_master im ON oi.item_id = im.item_id 
            JOIN 
                items_categories ic ON im.category_id = ic.category_id 
            JOIN 
                items_variations iv ON im.variation_id = iv.variation_id 
            LEFT JOIN 
                delivery dl ON o.order_id = dl.order_id 
            LEFT JOIN 
                transports t ON o.order_id = t.order_id 
            WHERE 
                o.order_id  = $order_id";

                // Execute the query
                $result = $conn->query($sql);

                // Check if there are any rows returned
                if ($result->num_rows > 0) {
                    // Output data of each row
                    while ($row = $result->fetch_assoc()) {
                        // Echo the HTML structure with dynamically populated data

                        $chk1 = $row["quantity"] *  $row["Price"] + $row["transport_charges"];
                        $chk2 = $chk1 + $row["transport_charges"];


                        $newTotalChange = $row['total_amount'];
                        // $totalAmountInWords = convertNumberToWords($row["balance"]);
                        $totalAmountInWords = convertNumberToWords($chk1);
            ?>
                        <div id="print-area" class="print-area">
                            <div class="card">
                                <!-- <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <strong>Licence Number : 123456</strong>
                                        </div>
                                        <div class="col-md-8 text-center">
                                            <strong><i class="fa-solid fa-location-dot"></i> अंकुर रोप वाटीका, मुंडवाडी, ता. कन्नड, जि.छ. संभाजीनगर. </strong><br>
                                            <strong><i class="fa-solid fa-envelope"></i> ankurropvatika111@gmail.com</strong><br>
                                                <strong><i class="fa-solid fa-phone-volume"></i> 78759 34040</strong><br>
                                        </div>
                                        <div class="col-md-2">
                                            <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="80" height="80" class="mr-2">
                                        </div>
                                    </div>
                                </div> -->
                                <div class="card-header" style="padding: 0px; border-color: black; margin-bottom : 5px">

                                    <div class="row invoice-info justify-content-between align-items-center">
                                        <div class="col-6 invoice-col">
                                            <div class="ml-2">
                                                <strong><i class="fa-solid fa-location-dot"></i> अंकुर रोप वाटीका, मुंडवाडी, ता. कन्नड, जि.छ. संभाजीनगर. </strong><br>
                                                <strong><i class="fa-solid fa-envelope"></i> ankurropvatika111@gmail.com</strong><br>
                                                <strong><i class="fa-solid fa-phone-volume"></i> 78759 34040</strong><br>
                                                <!-- <strong><i class="fa-solid fa-file"></i>  Licence No : LCSD0820230845AUR</strong> -->
                                            </div>
                                        </div>


                                        <div class="col-2 invoice-col mt-2">
                                            <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="80" height="">
                                        </div>

                                    </div>

                                </div>
                                <div class="card-body">
                                    <div class="row">

                                        <div class="col-md-12">
                                            <table class="table table-sm" style="margin-top: -18px; margin-bottom: 10px; border: 1px solid black;">
                                                <tbody>
                                                    <tr>
                                                        <td style="border-top: 1px solid black;"><strong>Name:</strong></td>
                                                        <td style="border-top: 1px solid black;"><strong> <?= $row["customer_name"] ?> </strong></td>
                                                        <td style="border-top: 1px solid black; border-left: 1px solid black;"><strong>Invoice Date:</strong></td>
                                                        <td style="border-top: 1px solid black;"><strong> <?= formatDate($row["order_date"]); ?> </strong></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Mobile:</strong></td>
                                                        <td><strong> <?= $row["customer_mobile"] ?> </strong></td>
                                                        <td style="border-left: 1px solid black; border-bottom: 1px solid black"><strong>Invoice Number:</strong></td>
                                                        <td style="border-bottom: 1px solid black"><strong> ARV <?= $row["order_id"] ?> </strong></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border-top: 1px solid black;"><strong>Address:</strong></td>
                                                        <td style="border-top: 1px solid black;" colspan="5"><strong> <?= $row["customer_address"] ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                    <div class="row" style="margin-top: -3px; margin-bottom: -10px;">
                                        <div class="col-md-12">
                                            <table class="table table-sm mb-0 border-black">
                                                <tr>
                                                    <thead>
                                                        <th>sr no</th>
                                                        <!-- <th>Plant (रोपांची जात)</th> -->
                                                        <th>Variety Name (रोपांची जात)</th>
                                                        <th>Qty (रोपांची संख्या)</th>
                                                        <th>Rate (मूल्य)</th>
                                                        <th>Amount (रक्कम)</th>
                                                        <!-- <th>Advance (ऍडव्हान्स)</th> -->
                                                        <!-- <th>Balance (शिल्लक)</th> -->

                                                    </thead>
                                                </tr>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td class="item_name"><strong> <?= $row["item_name"] ?> </strong></td>
                                                        <td class="qty"><strong> <?= $row["quantity"] ?> </strong></td>
                                                        <td class="price"><strong> <?= $row["Price"] ?> </strong></td>
                                                        <td class="total_amount"><strong> <?= $row["quantity"] *  $row["Price"] ?> </strong></td>
                                                        <!-- <td class="advance_payment"><strong> <?= $row["advance_payment"] ?> </strong></td> -->
                                                        <!-- <td class="balance"><strong> <?= $row["balance"] ?> </strong></td> -->
                                                    </tr>

                                                    <tr>
                                                        <!-- <th colspan="3" class="text-right"></th> -->
                                                        <th colspan="4" class="text-right">Total</th>
                                                        <td class="total_amount"><strong> <?= $row["quantity"] *  $row["Price"] ?> </strong></td>
                                                    </tr>
                                                    <tr>
                                                        <!-- <th colspan="3" class="text-right"></th> -->
                                                        <th colspan="4" class="text-right">Transport Charges</th>
                                                        <td class="transport_charges"><strong> <?= $row["transport_charges"] ?> </strong></td>
                                                    </tr>
                                                    <tr>
    <td colspan="3" class="text-right" style="border-right: none;"><strong>Rupees In Words : </strong><?php echo $totalAmountInWords . ' Only/-' ?></strong></td>
    <th class="text-right" style="border-left: none;">Grand Total</th>
    <td class=""><strong> <?= $row["quantity"] *  $row["Price"] + $row["transport_charges"] ?> </strong></td>
</tr>

                                                    <tr>
                                                        <!-- <th colspan="3" class="text-right"></th> -->
                                                        <th colspan="4" class="text-right">Round Off</th>
                                                        <td class="advance_payment"><strong> <?= number_format($row["quantity"] *  $row["Price"] + $row["transport_charges"] - $row["total_amount"], 2) ?> </strong></td>
                                                    </tr>

                                                    <tr>
                                                        <!-- <th colspan="3" class="text-right"></th> -->
                                                        <th colspan="4" class="text-right">Advance</th>
                                                        <td class="advance_payment"><strong> <?= $row["advance_payment"] ?> </strong></td>
                                                    </tr>
                                                    <tr>
                                                        <!-- <th colspan="3" class="text-right"></th> -->
                                                        <th colspan="4" class="text-right">Balance</th>
                                                        <td class="balance"><strong> <?= $row["balance"] ?> </strong></td>
                                                    </tr>

                                                </tbody>
                                                <!-- <tfoot>
                                                <tr>
                                                    <td colspan="3"><strong>Rupees In Words : </strong><?php echo $totalAmountInWords . ' Only/-' ?> </strong></td>
                                                    <td class="text-left"><strong>Grand Total</strong></td>
                                                    <td class="total_amount"><strong> <?= $row["balance"] ?></td>
                                                </tr>
                                            </tfoot> -->
                                            </table>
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
                                            <span>रोपवाटिका करिता</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
        </div>
    </div>
<?php
                    }
                } else {
                    echo "No results found";
                }
            } else {
                echo "Order ID not provided";
            }
?>
</div>




</div>


</div>
<!-- JavaScript -->
<script>
    window.onload = function() {
        var printContents = document.getElementById("print-area").innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        document.title = "Order Delivery Challan";
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>

</body>

</html>