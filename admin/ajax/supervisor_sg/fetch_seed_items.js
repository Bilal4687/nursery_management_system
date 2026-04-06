$(document).ready(function() {
    // Event listener for seed_category change event
    $('#seed_category').change(function() {
        var categoryId = $(this).val(); // Get the selected category ID
        $('#PacketsQty').val(0);
        // AJAX request to fetch seed items
        $.ajax({
            url: 'actions/supervisor_sg/get_seed_items.php', // PHP script to handle the request
            type: 'POST',
            data: { categoryId: categoryId }, // Send selected category ID as data
            success: function(response) {
              
                // Populate seed_item select element with fetched data
                var defaultOption = '<option value="">Select Seed Variety</option>';
                $('#seed_item').html(defaultOption + response);
                
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
});
