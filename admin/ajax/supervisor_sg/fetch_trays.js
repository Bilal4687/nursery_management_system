$(document).ready(function () {
    // Event listener for tray_item change event
    $('#tray_item_id').change(function () {
        console.log("click this tray")
        var itemId = $(this).val(); // Get the selected tray item ID
        $('#TreyQty').val(0);

        // AJAX request
        $.ajax({
            url: 'actions/supervisor_sg/get_trays.php', // PHP script to handle the request
            type: 'POST',
            data: { itemId: itemId }, // Send selected tray item ID as data
            success: function (response) {
                // Populate TrayQtyStock select element with fetched data
                console.log(response);
                // Parse the JSON response into a JavaScript object
                var data = JSON.parse(response);

                // Populate TrayQtyStock select element with fetched options
                // $('#TrayQtyStock').html(data.options);

                // // Get the selected variation_id
                // var selectedVariationId = $('#TrayQtyStock').val();

                // Retrieve and display quantity in stock for the selected variation
                var quantityInStock = data.quantity_in_stock[0];
                var capacity = data.capacity[0];
                $('#TrayQtyStock').val(quantityInStock);
                $('#capacity').val(capacity);
                // Set the maximum value for the input field based on the quantity in stock
                $('#TreyQty').attr('max', quantityInStock);

            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
});
