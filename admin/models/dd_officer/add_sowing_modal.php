<!-- Bootstrap Modal -->
<div class="modal fade bd-example-modal-lg Project" id="add_sowing_model" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content card card-outline card-primary card-outline curve-card">
            <div class="modal-header card-header text-center">
                <h5 class="modal-title" id="assignHMModalLabel"> <i class="nav-icon  fas fa-plus m-1"></i>Add New Sowing
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="card-body">
                <form action="actions/dd_officer/save_sowings.php" method="post" enctype="multipart/form-data">

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label for="">Batch No</label>
                                    <input type="text" class="form-control" name="BatchNo" id="BatchNo" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">

                            <div class="col-md-3 mb-5">
                                <label> Seed</label>
                                <div class="input-group m-1">
                                    <select id="Crop" name="Crop" class="select2 form-control" required>
                                        <option disabled selected>Select Seed</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label> Seed Variety</label>
                                <div class="input-group m-1">
                                    <select id="variety" name="variety" class="select2 form-control" required>
                                        <option disabled selected>Select Seed Variety</option>
                                    </select>
                                </div>
                            </div>



                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Seed Packets Size</label>
                                    <input type="text" class="form-control" name="PacketsSize" id="PacketsSize" required>
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Seed Packets Qty</label>
                                    <input type="number" class="form-control" name="PacketsQty" id="PacketsQty" required>
                                </div>
                            </div>

                            <!-- <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Trey Cup Size</label>
                                    <input type="text" class="form-control" name="TreySize" id="TreySize" required>
                                </div>
                            </div> -->

                            <div class="col-md-4 mb-3">
                                <label for="">Trey Cup Size</label>
                                <div class="input-group m-1">
                                    <select id="TreySize" name="TreySize" class="select2 form-control" required>
                                        <option disabled selected>Select Size</option>
                                        <option>126 Big</option>
                                        <option>126 Small</option>
                                        <option>70 Cup</option>
                                        <option>60 Cup</option>
                                        <option>40 Cup</option>
                                        <option>104 Cup</option>
                                        <option>102 Cup</option>
                                        <option>150 Cup</option>
                                        <option>10 Cup</option>


                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Trey Qty</label>
                                    <input type="number" class="form-control" name="TreyQty" id="TreyQty" required>
                                </div>
                            </div>

                            <!-- <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Delivery From</label>
                                    <input type="date" class="form-control" name="DeliveryFrom" required>
                                </div>
                            </div> -->

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Sowing Date</label>
                                    <input type="date" class="form-control" name="SowingDate" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">Producation Qty</label>
                                    <input type="number" class="form-control" name="ProducationQty" id="ProducationQty" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Delivery Date:</label>

                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control float-right" id="reservation">
                                </div>
                                <!-- /.input group -->
                            </div>



                        </div>



                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn my-btn-primary-color curve-card">Submit</button>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    // Mock data for crops and varieties
    var crops = {
        'Rice': ['Variety A', 'Variety B', 'Variety C'],
        'Wheat': ['Variety X', 'Variety Y', 'Variety Z'],
        'Corn': ['Variety P', 'Variety Q', 'Variety R']
    };

    // Function to populate the varieties based on the selected crop
    function populateVarieties(selectedCrop) {
        var varietySelect = $('#variety');
        varietySelect.empty(); // Clear existing options

        // Add default disabled option
        varietySelect.append('<option disabled selected>Select Variety</option>');

        // Add options based on the selected crop
        if (selectedCrop in crops) {
            var varieties = crops[selectedCrop];
            varieties.forEach(function(variety) {
                varietySelect.append('<option value="' + variety + '">' + variety + '</option>');
            });
        }

        // Trigger Select2 to update the UI
        varietySelect.select2();
    }

    // jQuery document ready function
    $(document).ready(function() {
        // Populate the crops dropdown
        var cropSelect = $('#Crop');
        cropSelect.append('');

        // Add crops to the dropdown
        Object.keys(crops).forEach(function(crop) {
            cropSelect.append('<option value="' + crop + '">' + crop + '</option>');
        });

        // Initialize Select2 for the Crop dropdown
        cropSelect.select2();

        // Event listener for changes in the Crop dropdown
        cropSelect.on('change', function() {
            var selectedCrop = $(this).val();
            populateVarieties(selectedCrop);
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Initialize Select2 within the modal
        $('#variety').select2({
            dropdownParent: $('#add_sowing_model')
        });
        $('#variety').select2({
            dropdownParent: $('#add_sowing_model')
        });
        $('#Crop').select2({
            dropdownParent: $('#add_sowing_model')
        });
        $('#TreySize').select2({
            dropdownParent: $('#add_sowing_model')
        });
    });

    //Date range picker
    $('#reservation').daterangepicker()
</script>