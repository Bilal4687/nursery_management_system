<?php
$current_page = "Order Booking";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">
                        <a href="javascript:void(0);" onclick="history.back();" class="text-dark btn btn-md add-button  curve-card">Back</a>
                        <!-- New reload button -->
                        <a href="javascript:void(0);" onclick="location.reload();" class="curve-card btn btn-default generate_invoice"><i class="fas fa-print"></i></a>
                    </h1>
                </div>
            </div>
        </div>
    </div>


    <div class="col-md-12">
        <div class="row justify-content-center">
            <?php
            if (isset($_GET['id']) && !empty($_GET['id'])) {
                $order_id = $_GET['id'];

                $sql = "SELECT o.order_id, o.payment_mode, o.UTRNo, o.cheque_no, o.created_date, o.customer_name, o.customer_mobile, o.delivery_mode, o.customer_address, o.order_date, o.delivery_date, o.transport_charges, o.total_amount, o.advance_payment, o.balance, o.order_status, oi.order_item_id, oi.item_id, im.item_name, im.category_id, ic.category_name, oi.quantity, oi.price 
                FROM orders o 
                INNER JOIN order_items oi ON o.order_id = oi.order_id 
                JOIN items_master im ON oi.item_id = im.item_id 
                JOIN items_categories ic ON im.category_id = ic.category_id 
                WHERE o.order_id = $order_id";

                // Execute the query
                $result = $conn->query($sql);

                // Check if there are any rows returned
                if ($result->num_rows > 0) {
                    // Output data of each row
                    while ($row = $result->fetch_assoc()) {
                        // Echo the HTML structure with dynamically populated data
            ?>
                        <div id="print-area">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row invoice-info justify-content-center align-items-center">
                                        <div class="col-8 invoice-col">
                                            <address>
                                                <strong><i class="fa-solid fa-location-dot"></i> अंकुर रोप वाटीका, मुंडवाडी, ता. कन्नड, जि.छ. संभाजीनगर. </strong><br>
                                                <strong><i class="fa-solid fa-envelope"></i> ankurropvatika111@gmail.com</strong><br>
                                                <strong><i class="fa-solid fa-phone-volume"></i> 78759 34040</strong><br>
                                            </address>
                                        </div>
                                        <div class="col-2 invoice-col">
                                            <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="100" class="mr-2">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td><strong>Order Date:</strong></td>
                                                        <td><?= $row["order_date"] ?></td>
                                                        <td><strong>Order ID:</strong></td>
                                                        <td><?= 'ARV' . $row["order_id"] ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Customer Name:</strong></td>
                                                        <td><?= $row["customer_name"] ?></td>
                                                        <td><strong>Customer Mobile:</strong></td>
                                                        <td><?= $row["customer_mobile"] ?></td>
                                                    </tr>
                                                    <!-- <tr>
                                                <td><strong>Order Status:</strong></td>
                                                <td colspan="3"><?= $row["order_status"] ?></td>
                                            </tr> -->
                                                    <tr>
                                                        <td><strong>Customer Address:</strong></td>
                                                        <td colspan="3"><?= $row["customer_address"] ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <table class="table table-bordered table-sm">
                                            <tbody>
                                                <tr>
                                                    <td>Type Of Plant (रोपांचे प्रकार)</td>
                                                    <td class="imName"><?= $row["category_name"] ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Plant Family (रोपांची जात) :</td>
                                                    <td class="category_name"><?= $row["item_name"] ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Order Date (ऑर्डर दिनांक)</td>
                                                    <td class="order_date"><?= date('d-M-Y', strtotime($row["order_date"])) ?></td>
                                                </tr>
                                                <tr>
                                                    <?php
                                                    // Assuming $row["delivery_date"] contains the date range in text format "04/26/2024 - 04/26/2024"
                                                    $date_range = $row["delivery_date"];
                                                    // Explode the date range string to separate the start and end dates
                                                    $date_parts = explode(" - ", $date_range);
                                                    $start_date = $date_parts[0];
                                                    $end_date = $date_parts[1];

                                                    // Convert start date to desired format
                                                    $start_date_formatted = date('d-M-Y', strtotime($start_date));
                                                    // Convert end date to desired format
                                                    $end_date_formatted = date('d-M-Y', strtotime($end_date));

                                                    // Concatenate formatted dates back together with hyphen
                                                    $formatted_date_range = $start_date_formatted . ' - ' . $end_date_formatted;

                                                    // Output the formatted date range
                                                    ?>
                                                    <td>Delivery Date (डिलिव्हरी दिनांक) :</td>
                                                    <td class="del_date"><?= $formatted_date_range; ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Plants Quantity (रोपांची संख्याया) :</td>
                                                    <td class="qty"><?= $row["quantity"] ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Price (मूल्य) :</td>
                                                    <td class="price"><?= $row["price"] ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Transport Charges (वातूक शुल्क) :</td>
                                                    <td class="transport_charges"><?= $row["transport_charges"] ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Total Amount (एकूण रक्कम) :</td>
                                                    <td class="total_amount"><?= $row["total_amount"] ?>(<?= ($row["delivery_mode"] == "With Delivery") ? "With Delivery (पाहोच)" : (($row["delivery_mode"] == "Without Delivery") ? "Without Delivery (जागेवर)" : "") ?>)</td>
                                                </tr>
                                                <tr>
                                                    <td>Advanced (अ‍ॅडव्हान्स) :</td>
                                                    <td class="adv_amnt"><?= $row["advance_payment"] ?><span>( <?= $row['payment_mode'] ?>)</span></td>
                                                </tr>
                                                <?php if($row['payment_mode'] != 'Cash'){
                                                    ?>
                                                   <tr>
                                                    <td>UTR / Cheque No :</td>
                                                    <td class="">
                                                        <?php
                                                        if ($row['payment_mode'] == 'UPI') {
                                                            echo $row['UTRNo'];
                                                        } else if ($row['payment_mode'] == 'Cheque' || $row['payment_mode'] == 'NetBanking') {
                                                            echo $row['cheque_no'];
                                                        } else {
                                                            echo 'N/A';
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php
                                                }
                                                ?>
                                             
                                                <tr>
                                                    <td>Balance (शिल्ल) :</td>
                                                    <td class="balance"><?= $row["balance"] ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                            <?php
                        }
                    } else {
                        echo "No order found with the given ID.";
                    }
                } else {
                    echo "No order ID provided.";
                }
                            ?>
                                    </div>
                                </div>
                                <div class="card-footer">

                                    <!-- Note -->
                                    <p>
                                    <div style="font-size: 12px;">
                                        <b>नियम व अटी</b>
                                        <br>
                                        १) रोपे बुकींग करतानी पुर्ण नाव व पत्ता सांगणे आवश्यक आहे. हायटेक नर्सरी अंकुर
                                        <br>
                                        २) रोपे घेऊन जातांना ज्या नावाने बुकींग केलेली आहे, तेच नाव सांगणे आवश्यक आहे.
                                        <br>
                                        ३) बुकींग केलेली रोपे फोन वरून कमी जास्त होणार नाही.
                                      <br>
                                      	४) रोपे बुकींग केल्यानंतर काही कारणास्तव रोपे देण्यासाठी तारखेत २ ते ५ दिवस मागे पुढे होऊ शकते.
                                      <br>
                                        ५) दिलेल्या रोपांची बुकींग कोणत्याही परिस्थितीत कॅन्सल होणार नाही, कॅन्सल केल्यास रोपांचे अ‍ॅडव्हान्स परत मिळणार नाही.
                                      <br>
                                        ६) बुकींग झालेल्या रोपांचे वाहन फक्त एकाच ठिकाणी खाली होईल.
                                      <br>
                                        ७) बुकींग केलेली रोपे नेण्याचा अवधी ४ दिवसासाठीच मर्यादित राहील.
                                      <br>
                                        ८) जर ४ दिवसात रोपे नेले नाहीत तर बुकींग कॅन्सल आहे असे समजले जाईल.
                                      <br>
                                        ९) वरील नियम व अटी या, चांगली सव्हींस व सशक्त रोपे देण्यासाठी महत्वाचे आहे याची सर्व शेतकरी बांधवांनी नोंद घ्यावी हि नम्र विनंती.
                         
                                    </div>
                                    </p>
                                </div>
                            </div>
                            <?php
                            ?>
                        </div>


        </div>
        <!-- JavaScript -->
        <script>
            window.onload = function() {
                var printContents = document.getElementById("print-area").innerHTML;
                var originalContents = document.body.innerHTML;
                document.body.innerHTML = printContents;
                document.title = "Order Details";
                window.print();
                document.body.innerHTML = originalContents;
            }
        </script>

        </body>

        </html>