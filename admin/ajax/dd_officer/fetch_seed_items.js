$(document).ready(function() {
    // Event listener for seed_category change event
    $('#seed_category').change(function() {
        var categoryId = $(this).val(); // Get the selected category ID

        // AJAX request to fetch seed items
        $.ajax({
            url: 'actions/dd_officer/get_seed_items.php', // PHP script to handle the request
            type: 'POST',
            data: { categoryId: categoryId }, // Send selected category ID as data
            success: function(response) {
                // Populate seed_item select element with fetched data
                $('#seed_item').html(response);
                // Trigger change event for seed_item to fetch options for seed_variation
                $('#seed_item').trigger('change');
                
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
});
