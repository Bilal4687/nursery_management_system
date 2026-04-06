<div class="modal fade" id="helpModal" tabindex="-1" role="dialog" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="helpModalLabel">Order and Stock Status Help</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Card with First Table: Order Status -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title p-2 text-center float-none">Know Order Status</h5>
                        <table class="table table-hover table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Meaning</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="badge badge-primary">New Order</span></td>
                                    <td>Freshly Added Order  (ताजी नवीन ऑर्डर आहे)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge badge-warning">Processing-S&G</span></td>
                                    <td>Order is under Sowing & Germination Process (ऑर्डर पेरणी आणि उगवण प्रक्रियेअंतर्गत आहे)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge" style="background-color: #ffa213;">Processing-G&C</span></td>
                                    <td>Order is under Growing & Caring,Sorting Process (ऑर्डर वाढणे आणि काळजी घेणे, वर्गीकरण प्रक्रियेत आहे)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge" style="background-color: #97E7E5; color: black;">Dispatched</span></td>
                                    <td>Order Mapped with Lot No. and Out for delivery (लॉट क्रमांकासह ऑर्डर मॅप केलेली आणि वितरणासाठी तयार आहे)</td>
                               
                                </tr>
                                <tr>
                                    <td><span class="badge badge-success" style="background-color: #009DD1; color: white;">Delivered</span></td>
                                    <td>Order sucessfuly Reached at Farmers Location (ऑर्डर शेतकऱ्यांच्या स्थानावर यशस्वीरित्या पोहोचली आहे)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge badge-success" style="background-color: #7ED348; color: white;">Completed</span></td>
                                    <td>fulfilled the order from payment to delivery. (पेमेंट पासून डिलिव्हरी पर्यंत ऑर्डर पूर्ण केली आहे.)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge badge-danger">Cancelled</span></td>
                                    <td>Order Rejected with specific Reason (विशिष्ट कारणास्तव ऑर्डर नाकारली आहे)</td>
                                </tr>
                                <tr>
                                    <td>Delivery Mode (पोहोच/जागेवर) :</td>
                                    <td>पोहोच = With Delivery , <br>
                                        जागेवर = Without Delivery <br>
                                        considered farmer will transport order by his own expense or He may decide during the time of order delivery <br> (विचारात घेतले की, शेतकरी स्वत:च्या खर्चाने ऑर्डरची वाहतूक करेल किंवा ऑर्डर वितरणाच्या वेळी तो ठरवू शकेल)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Card with Second Table: Stock Status -->
                <div class="card">
                    <div class="card-body">
                    <h5 class="card-title p-2 text-center float-none">Know Stock Status</h5>

                        <table class="table table-hover table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Meaning</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="badge badge-success">Sowing Done</span></td>
                                    <td>Mentioned Variety of Seed Sowing Done <br> (उल्लेखित बियाणे पेरणी प्रक्रिया पूर्ण झाली आहे.)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge" style="background-color : #a8cf45; color : #fff">Germinated</span></td>
                                    <td>Mentioned Variety of Seed is Germinated since <br> (उल्लेखित बियाणे हायलाइट केलेल्या कालावधीपासून अंकुरित आहेत.)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge" style="background-color : #a8cf45; color : #fff">Growing In Progress</span></td>
                                    <td>Variety Trey shifted from Sowing unit  placed for growing on Mentioned Unit & Bed No. <br> (उल्लेखित व्हरायटी ट्रे पेरणी युनिटमधून स्थलांतरित केले आणि उल्लेखित युनिट आणि बेड क्रमांकावर वाढीच्या प्रक्रियेसाठी ठेवली आहे)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge badge-warning">Ready For Sorting</span></td>
                                    <td>Growing Done and Ready to move for Sorting activity <br> (उल्लेखित व्हरायटी वाढीची  प्रक्रिया पूर्ण झाली असुन सॉर्टींग प्रक्रियेसाठी हलवण्यास तयार आहे)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge badge-primary">Sorting In Progress</span></td>
                                    <td>Mentioned lot no. of Varierty taken for Sorting activity & its under Sorting Process <br> (उल्लेखित लॉट क्र. व्हरायटी ट्रे सॉर्टिंगसाठी घेतले आहेत आणि सध्या ते क्रमवारी प्रक्रिये अंतर्गत आहे)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge" style="background-color : #a8cf45; color : #fff">Ready To Dispatch</span></td>
                                     
                                    <td>Mentioned lot no. of Varierty Sorting Process completed and Moved to Stock for Disptach activity <br> (उल्लेखित लॉट क्र. व्हरायटी ट्रे सॉर्टिंग प्रक्रिया पूर्ण झाली आहे आणि ऑर्डर मॅपिंगसाठी डिस्पॅच अँड डिलेव्हरी विभागात स्टॉकमध्ये एन्ट्री झाली आहे.)</td>
                                </tr>
                                <tr>
                                    <td><spanExpired class="badge badge-danger">Expired<span></td>
                                    <td>Mentioned lot no. of Varierty is Expired & disposed with specific reason <br> (उल्लेखित  व्हरायटी लॉट क्र. हायलाइट केलेल्या कालावधीपासून कालबाह्य झाली आहे. कारवाई करा आणि कालबाह्य कारण नमूद करा)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>