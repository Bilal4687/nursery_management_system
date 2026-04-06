$(document).ready(function () {
    // Event listener for tray_item change event
    //$('#coco_item_id').on('change', function() {
      $('body').on('change', '#coco_item_id', function(e) {
        console.log("click this tray")
        var cocoitemId = $(this).val(); // Get the selected tray item ID
        $('#coco_quantity_requested').val(0);

        // AJAX request
        $.ajax({
            url: 'actions/supervisor_sg/get_coco.php', // PHP script to handle the request
            type: 'POST',
            data: { cocoitemId: cocoitemId }, // Send selected tray item ID as data
            success: function (response) {
                // Populate cocoQtyStock select element with fetched data
                console.log(response);
                // Parse the JSON response into a JavaScript object
                var data = JSON.parse(response);

                // Populate cocoQtyStock select element with fetched options
                // $('#cocoQtyStock').html(data.options);

                // // Get the selected variation_id
                // var selectedVariationId = $('#cocoQtyStock').val();

                // Retrieve and display quantity in stock for the selected variation
                var quantityInStock = data.quantity_in_stock[0];
                var cococapacity = data.cococapacity[0];
                console.log("coco"+ quantityInStock + cococapacity);
                $('#cocoQtyStock').val(quantityInStock);
                $('#cococapacity').val(cococapacity);
                // Set the maximum value for the input field based on the quantity in stock
                $('#coco_quantity_requested').attr('max', quantityInStock);

            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
});
