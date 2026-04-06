<?php
$current_page = "Billing";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');


$page_title = "Dashboard";

function convertNumberToWords($number)
{
    $hyphen = '-';
    $conjunction = ' and ';
    $separator = ', ';
    $negative = 'negative ';
    $decimal = ' point ';
    $dictionary = [
        0 => 'zero',
        1 => 'one',
        2 => 'two',
        3 => 'three',
        4 => 'four',
        5 => 'five',
        6 => 'six',
        7 => 'seven',
        8 => 'eight',
        9 => 'nine',
        10 => 'ten',
        11 => 'eleven',
        12 => 'twelve',
        13 => 'thirteen',
        14 => 'fourteen',
        15 => 'fifteen',
        16 => 'sixteen',
        17 => 'seventeen',
        18 => 'eighteen',
        19 => 'nineteen',
        20 => 'twenty',
        30 => 'thirty',
        40 => 'forty',
        50 => 'fifty',
        60 => 'sixty',
        70 => 'seventy',
        80 => 'eighty',
        90 => 'ninety',
        100 => 'hundred',
        1000 => 'thousand',
        1000000 => 'million',
        1000000000 => 'billion',
        1000000000000 => 'trillion',
        1000000000000000 => 'quadrillion',
        1000000000000000000 => 'quintillion'
    ];

    if (!is_numeric($number)) {
        return false;
    }

    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // Overflow
        trigger_error(
            'convertNumberToWords only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }

    if ($number < 0) {
        return $negative . convertNumberToWords(abs($number));
    }

    $string = $fraction = null;

    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens = ((int) ($number / 10)) * 10;
            $units = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds = $number / 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . convertNumberToWords($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = convertNumberToWords($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convertNumberToWords($remainder);
            }
            break;
    }

    if (null !== $fraction && is_numeric($fraction)) {
        $string .= $decimal;
        $words = [];
        foreach (str_split((string) $fraction) as $number) {
            $words[] = $dictionary[$number];
        }
        $string .= implode(' ', $words);
    }

    return $string;
}

?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->


    <!-- Main content -->
    <section class="content">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Invoice</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                            <li class="breadcrumb-item active">Invoice</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">

            <?php
            // Check if there are selected order IDs in the session
            if (isset($_SESSION['selected_order_ids']) && !empty($_SESSION['selected_order_ids'])) {
                $selected_order_ids = $_SESSION['selected_order_ids'];
                // Fetch data for the selected order IDs from the database
                $ids = implode(",", array_map('intval', $selected_order_ids)); // Sanitize order IDs

                $sql = "SELECT o.order_date, o.transport_charges, o.balance, o.customer_name, o.customer_mobile, o.customer_address, o.order_id, oi.item_name, oi.quantity, oi.Price, im.unit_price, o.total_amount, o.advance_payment
                    FROM orders o
                    JOIN order_items oi ON o.order_id = oi.order_id
                    JOIN items_master im ON oi.item_id = im.item_id
                    WHERE o.order_id IN ($ids)";

                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    $counter = 1;
            ?>

                    <div class="col-12">
                        <!-- Main content -->
                        <div id="myDiv" class="invoice p-3 mb-3">

                            <div class="row align-items-center">
                                <div class="col-md-2 d-flex align-items-center">
                                    <img src="../assets/uploads/logos/AdminLTELogo.png" width="100" alt="Logo" class="brand-image" style="opacity: .8">
                                </div>
                                <div class="col-md-8 text-center">
                                    <h4 style="font-weight:bold; text-decoration:underline; margin:0;">
                                        Pre Bill Statement
                                    </h4>
                                </div>
                            </div>


                            <!-- title row -->
                            <hr>

                            <!-- info row -->
                            <div class="row invoice-info">
                                <!-- <div class="col-sm-4 invoice-col">
                                    From
                                    <address>
                                        <strong>Ankurrupvatika</strong><br>
                                        Mundwadi , Kannad<br>
                                        Phone: 78759 34040<br>
                                        Email: ankurropvatika111@gmail.com<br>
                                    </address>
                                </div> -->
                                <!-- /.col -->
                                <div class="col-sm-4 invoice-col">
                                    Bill To
                                    <address>
                                        <?php
                                        // Fetch the first row for customer details (since they are the same for all items in the order)
                                        $first_row = mysqli_fetch_assoc($result);
                                        ?>
                                        <strong><?= $first_row['customer_name']; ?></strong><br>
                                        Address : <?= $first_row['customer_address']; ?><br>
                                        Phone: <?= $first_row['customer_mobile']; ?><br>
                                    </address>
                                </div>
                                <!-- /.col -->
                                <div class="col-sm-3 invoice-col">
                                    <b>Order No : ARV<?= implode(', ARV', $_SESSION['selected_order_ids']); ?></b><br>
                                    <b>Bill Date:</b> <?= date("d-M-Y"); ?><br>
<?php
$date = DateTime::createFromFormat('Y-m-d', $first_row['order_date']);
?>
<b>Order Date:</b> <?= $date ? $date->format('d-M-Y') : 'Invalid Date'; ?><br>

                                    <!-- <b>Due Date:</b> <?= date('d-M-Y', strtotime('+3 days')); ?><br> -->
                                </div>

                            </div>
                            <!-- /.row -->

                            <!-- Table row -->
                            <div class="row">
                                <div class="col-12 table-responsive">
                                    <table class="table table-striped table-bordered text-center">
                                        <thead>
                                            <tr>
                                                <th>Sr no</th>
                                                <th>Variety Name</th>
                                                <th>Qty</th>
                                                <th>Rate</th>
                                                <th>Total</th>
                                                <th>Advance</th>
                                                <th>Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $total_sum = 0; // Initialize total sum for all items
                                            $advance_sum = 0; // Initialize sum of advance payment
                                            $balance_sum = 0; // Initialize sum of balance
                                            $grand_total_sum = 0; // Initialize sum of grand total amount
                                            $transport_charges = 0; // Initialize sum of grand total amount

                                            // Display the first row data
                                            $item_total = $first_row['Price'] * $first_row['quantity']; // Calculate total for first item
                                            $total_sum += $item_total; // Add to total sum
                                            $advance_sum += $first_row['advance_payment']; // Add to advance payment sum
                                            $balance_sum += $first_row['balance']; // Add to balance sum
                                            $grand_total_sum += $first_row['total_amount']; // Add to grand total sum
                                            $transport_charges += $first_row['transport_charges']; // Add to grand total sum

                                            // Display the first row data
                                            echo "<tr>
                                            <td>{$counter}</td>
                                            <td>{$first_row['item_name']}</td>
                                            <td>{$first_row['quantity']}</td>
                                            <td>{$first_row['Price']}</td>
                                            <td>{$item_total}</td>
                                            <td>{$first_row['advance_payment']}</td>
                                            <td>{$first_row['balance']}</td>
                                        </tr>";
                                            $counter++;

                                            // Loop through remaining rows
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                $item_total = $row['Price'] * $row['quantity']; // Calculate total for each item
                                                $total_sum += $item_total; // Add to total sum
                                                $advance_sum += $row['advance_payment']; // Add to advance payment sum
                                                $balance_sum += $row['balance']; // Add to balance sum
                                                $grand_total_sum += $row['total_amount']; // Add to grand total sum
                                                $transport_charges += $row['transport_charges']; // Add to grand total sum
                                                echo "<tr>
                                                        <td>{$counter}</td>
                                                        <td>{$row['item_name']}</td>
                                                        <td>{$row['quantity']}</td>
                                                        <td>{$row['Price']}</td>
                                                        <td>{$item_total}</td>
                                                        <td>{$row['advance_payment']}</td>
                                                        <td>{$row['balance']}</td>
                                                    </tr>";
                                                $counter++;
                                            }
                                            ?>
                                            <tr>
                                                <th colspan="3"></th>
                                                <th style="text-align:right;">Total : </th>
                                                <th><?= $total_sum; ?></th>
                                                <th><?= $advance_sum; ?></th>
                                                <th><?= $balance_sum; ?></th>
                                            </tr>
                                        </tbody>

                                        <tfoot>

                                            <tr>
                                                <!-- <th colspan="3"></th> -->
                                                <th colspan="4" style="text-align:right;">Transport Charges:</th>
                                                <th colspan="1" style=""><?= $transport_charges; ?></th>
                                                <th colspan="2"></th>
                                            </tr>
                                            <tr>
                                                <!-- <th colspan="3"></th> -->
                                                <th colspan="4" style="text-align:right;">Grand Total Amount:</th>
                                                <th colspan="1"><?= $total_sum + $transport_charges; ?></th>
                                                <th colspan="2"></th>
                                            </tr>
                                            <tr>
                                                <!-- <th colspan="1"></th> -->
                                                <th colspan="4" style="text-align:right;">Advance Payment:</th>
                                                <th colspan="1"><?= $advance_sum; ?></th>
                                                <th colspan="2"></th>
                                            </tr>
                                            <tr>
                                                <!-- <th>Amount in Words : </th>
                                                <th colspan="2"><?= ucfirst(convertNumberToWords($balance_sum)) . ' only /-'; ?></th> -->
                                                <th colspan="4" style="text-align:right;">Total Payable Amount:</th>
                                                <th colspan="1"><?= $balance_sum; ?></th>
                                                <th colspan="2"></th>
                                            </tr>

                                            <span>Note : <i>This pre-bill statement for account purpose only, Not For Customers!</i> </span>
                                        </tfoot>
                                    </table>



                                </div>

                            </div>

                            <!-- /.row -->

                            <!-- Additional content such as totals, payment instructions, etc. goes here -->

                            <!-- Print button -->
                            <div class="row no-print mb-3">
                                <div class="col-12">


                                    <button class="btn btn-primary  float-right" onclick="printDiv()"><i class="fas fa-print"></i> Print</button>
                                </div>
                            </div>

                        </div>
                    </div>

            <?php
                } else {
                    echo "No order details found for the selected orders.";
                }
            } else {
                echo "No orders selected for invoice generation.";
            }
            ?>

        </div>
    </section>






    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php require_once('includes/footer.php')  ?>
<script>
    setInterval(function() {
        location.reload();
    }, 60000); // 30 seconds
</script>
<script>
    $(function() {
        /* jQueryKnob */

        $('.knob').knob({
            /*change : function (value) {
            //console.log("change : " + value);
            },
            release : function (value) {
            console.log("release : " + value);
            },
            cancel : function () {
            console.log("cancel : " + this.value);
            },*/
            draw: function() {

                // "tron" case
                if (this.$.data('skin') == 'tron') {

                    var a = this.angle(this.cv) // Angle
                        ,
                        sa = this.startAngle // Previous start angle
                        ,
                        sat = this.startAngle // Start angle
                        ,
                        ea // Previous end angle
                        ,
                        eat = sat + a // End angle
                        ,
                        r = true

                    this.g.lineWidth = this.lineWidth

                    this.o.cursor &&
                        (sat = eat - 0.3) &&
                        (eat = eat + 0.3)

                    if (this.o.displayPrevious) {
                        ea = this.startAngle + this.angle(this.value)
                        this.o.cursor &&
                            (sa = ea - 0.3) &&
                            (ea = ea + 0.3)
                        this.g.beginPath()
                        this.g.strokeStyle = this.previousColor
                        this.g.arc(this.xy, this.xy, this.radius - this.lineWidth, sa, ea, false)
                        this.g.stroke()
                    }

                    this.g.beginPath()
                    this.g.strokeStyle = r ? this.o.fgColor : this.fgColor
                    this.g.arc(this.xy, this.xy, this.radius - this.lineWidth, sat, eat, false)
                    this.g.stroke()

                    this.g.lineWidth = 2
                    this.g.beginPath()
                    this.g.strokeStyle = this.o.fgColor
                    this.g.arc(this.xy, this.xy, this.radius - this.lineWidth + 1 + this.lineWidth * 2 /
                        3, 0, 2 * Math.PI, false)
                    this.g.stroke()

                    return false
                }
            }
        })
        /* END JQUERY KNOB */

        //INITIALIZE SPARKLINE CHARTS
        var sparkline1 = new Sparkline($('#sparkline-1')[0], {
            width: 240,
            height: 70,
            lineColor: '#92c1dc',
            endColor: '#92c1dc'
        })
        var sparkline2 = new Sparkline($('#sparkline-2')[0], {
            width: 240,
            height: 70,
            lineColor: '#f56954',
            endColor: '#f56954'
        })
        var sparkline3 = new Sparkline($('#sparkline-3')[0], {
            width: 240,
            height: 70,
            lineColor: '#3af221',
            endColor: '#3af221'
        })

        sparkline1.draw([1000, 1200, 920, 927, 931, 1027, 819, 930, 1021])
        sparkline2.draw([515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921])
        sparkline3.draw([15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21])

    })

    function printDiv() {
        var printContents = document.getElementById("myDiv").innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;
        window.print();

        // Restore the original contents after printing
        document.body.innerHTML = originalContents;
        window.location.reload(); // Reload the page to restore event listeners
    }
</script>