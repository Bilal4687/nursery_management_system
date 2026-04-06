$(document).ready(function() {
    // Event listener for seed_category change event
    $('#parent_category').change(function() {
        var pcategoryId = $(this).val(); // Get the selected category ID
        $('#PacketsQty').val(0);

        // AJAX request to fetch seed items
        $.ajax({
            url: 'actions/supervisor_sg/get_categories.php', // PHP script to handle the request
            type: 'POST',
            data: { pcategoryId: pcategoryId }, // Send selected category ID as data
            success: function(response) {
                // Populate seed_category select element with fetched data
                $('#seed_category').html(response);
                // Trigger change event for seed_category to fetch options for seed_variation
                $('#seed_category').trigger('change');
                
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
});
