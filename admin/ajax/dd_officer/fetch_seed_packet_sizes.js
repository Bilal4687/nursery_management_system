$(document).ready(function () {
    // Event listener for seed_item change event
    $('#seed_item').change(function () {
        console.log("click this second")
        var itemId = $(this).val(); // Get the selected seed item ID

        // AJAX request
        $.ajax({
            url: 'actions/dd_officer/get_seed_packet_sizes.php', // PHP script to handle the request
            type: 'POST',
            data: { itemId: itemId }, // Send selected seed item ID as data
            success: function (response) {
                // Populate seed_variation select element with fetched data
                console.log(response);
                // Parse the JSON response into a JavaScript object
                var data = JSON.parse(response);

                // Populate seed_variation select element with fetched options
                $('#seed_variation').html(data.options);

                // Get the selected variation_id
                var selectedVariationId = $('#seed_variation').val();

                // Retrieve and display quantity in stock for the selected variation
                var quantityInStock = data.quantity_in_stock[selectedVariationId];
                $('#qty').val(quantityInStock);
                // Set the maximum value for the input field based on the quantity in stock
                $('#PacketsQty').attr('max', quantityInStock);

            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
});
