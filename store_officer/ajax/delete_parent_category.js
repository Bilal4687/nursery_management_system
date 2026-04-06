$(document).ready(function() {
    // Attach a click event handler to the document and delegate it to the delete buttons with the "delete-parent-category" class
    $(document).on('click', '.delete-parent-category', function(e) {
        e.preventDefault();

        // Get the record ID and name from the data attributes
        const categoryId = $(this).data('id');
        const categoryName = $(this).data('name');

        // Show a SweetAlert confirmation
        Swal.fire({
            title: 'Delete Parent Category?',
            text: "Are you sure you want to permanently delete the parent category '" + categoryName + "' and all its associated subcategories? This action cannot be reversed.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // User confirmed, perform the delete action
                deleteParentCategory(categoryId);
            }
        });
    });

    // Function to delete the parent category using Ajax
    function deleteParentCategory(categoryId) {
        $.ajax({
            url: 'actions/delete_parent_category.php', // Replace with the actual URL to delete the parent category
            type: 'POST',
            data: { id: categoryId },
            success: function(response) {
                // Handle the success response
                if (response === 'success') {
                    // Reload the page on success
                    location.reload();
                } else {
                    Swal.fire('Error', 'Failed to delete the parent category', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to delete the parent category', 'error');
            }
        });
    }

    // Attach a click event handler to the delete buttons with the "delete-category" class
    $('.delete-category').click(function(e) {
        e.preventDefault();

        // Get the category ID and name from the data attributes
        const categoryId = $(this).data('id');
        const categoryName = $(this).data('name');

        // Show a SweetAlert confirmation
        Swal.fire({
            title: 'Delete Category?',
            text: "Are you sure you want to permanently delete the category '" + categoryName + "'? This action cannot be reversed.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // User confirmed, perform the delete action
                deleteCategory(categoryId);
            }
        });
    });

    // Function to delete the category using Ajax
    function deleteCategory(categoryId) {
        $.ajax({
            url: 'actions/delete_category.php', // Replace with the actual URL to delete the category
            type: 'POST',
            data: { id: categoryId },
            success: function(response) {
                // Handle the success response
                if (response === 'success') {
                    // Reload the page on success
                    location.reload();
                } else {
                    Swal.fire('Error', 'Failed to delete the category', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to delete the category', 'error');
            }
        });
    }

     // Attach a click event handler to the delete buttons with the "delete-variation" class
     $(document).on('click', '.delete-variation', function(e) {
        e.preventDefault();

        // Get the variation ID and name from the data attributes
        const variationId = $(this).data('id');
        const variationName = $(this).data('name');

        // Show a SweetAlert confirmation
        Swal.fire({
            title: 'Delete Variation?',
            text: "Are you sure you want to permanently delete the variation '" + variationName + "'? This action cannot be reversed.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // User confirmed, perform the delete action
                deleteVariation(variationId);
            }
        });
    });

    // Function to delete the variation using Ajax
    function deleteVariation(variationId) {
        $.ajax({
            url: 'actions/delete_variation.php', // Replace with the actual URL to delete the variation
            type: 'POST',
            data: { id: variationId },
            success: function(response) {
                // Handle the success response
                if (response === 'success') {
                    // Reload the page on success or perform any other desired action
                    
                    location.reload();
                } else {
                    Swal.fire('Error', 'Failed to delete the variation', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to delete the variation', 'error');
            }
        });
    }
});
