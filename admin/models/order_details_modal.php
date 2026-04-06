<div class="modal fade bd-example-modal-lg order_details_modal" id="order_details_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row justify-content-center">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-md-9">
                                                <h2 class=""><span><i class="fas fa-shopping-cart m-1"></i></span>Order Details</h2>
                                            </div>
                                            <div class="col-md-3 text-right">
                                                <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="50" height="50" class="mr-2">
                                                <!-- <span class="text-muted">icon.jpg</span> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <strong>Order Date :</strong>
                                                <p class="text-muted order_date"></p>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Order ID:</strong><br>
                                                <span class="text-muted">ARV</span><span class="text-muted order_id"></span>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Customer Name:</strong>
                                                <p class="text-muted customer_name"></p>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Customer Mobile:</strong>
                                                <p class="text-muted customer_mobile"></p>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Order Status:</strong><br>
                                                <p class="order_status"><span class="badge" style="background-color : #7ED348; color: white;"></span></p>
                                                <br>
                                                <span id="cancelReasonLabel"><strong>Cancel Reason:</strong> </span><span id="reason"></span>
                                            </div>

                                            <div class="col-md-4">
                                                <strong>Customer Address:</strong>
                                                <p class="text-muted customer_address"></p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <table class="table table-bordered">
                                                <thead>

                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Type Of Plant (रोपांचे प्रकार) :</td>
                                                        <td class="imName"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Plant Family (रोपांची जात) :</td>
                                                        <td class="category_name"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Order Date (ऑर्डर दिनांक) :</td>
                                                        <td class="order_date"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Delivery Date (डिलिव्हरी दिनांक) :</td>
                                                        <td class="del_date"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Plants Quantity (रोपांची संख्या)</td>
                                                        <td class="qty"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Price (मूल्य)</td>
                                                        <td> <span class="price"></span></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Transport Charges (वाहतूक शुल्क)</td>
                                                        <td> <span class="transport_charges"></span></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Total Amount (एकूण रक्कम) :</td>
                                                        <td> <span class="total_amount"></span>(<span class="delivery_mode"></span>)</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Advanced (ऍडव्हान्स)</td>
                                                        <td class="adv_amnt"></td>
                                                    </tr>
                                                    <tr class="view_utr-field" id="view_utr-field" style="display: none;">
                                                        <td>UTR / Cheque No :</td>
                                                        <td class="viewUtrNo"></td>
                                                    </tr>

                                                    <tr class="view_cheque-field" id="view_cheque-field" style="display: none;">
                                                        <td>UTR / Cheque No :</td>
                                                        <td class="viewChequeNo"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Balance (शिल्लक) :</td>
                                                        <td class="balance"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Alloted lot Nos :</td>
                                                        <td class="lot_nos"></td>
                                                    </tr>

                                                </tbody>
                                            </table>

                                        </div>


                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                    <a href="#" rel="noopener" target="_blank" class="curve-card btn btn-default generate_invoice"><i class="fas fa-print"></i> Print</a>
                    <!-- <button type="button" class="btn btn-success curve-card" id="OrderClosed">Order Closed</button> -->


                </div>
            </div>
        </div>
    </div>
</div>