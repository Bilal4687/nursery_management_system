$(document).ready(function() {
    // Delete item
    $('.delete_item_master').click(function(e) {
        e.preventDefault();
        
        var item_id = $(this).data('id');
        
        // Confirmation dialog using SweetAlert
        Swal.fire({
            title: 'Are you sure?',
            text: 'You will not be able to recover this item!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // AJAX request to delete the item
                $.ajax({
                    url: 'actions/sale/delete_item_master.php',
                    type: 'POST',
                    data: { item_id: item_id },
                    success: function(response) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'The item has been deleted.',
                            icon: 'success'
                        }).then((result) => {
                            // Reload the page or update the item list
                            location.reload(); // Reload the page
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error deleting item:', error);
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while deleting the item.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    });



       // Delete purchase history record
       $('.delete-purchase').click(function(e) {
        e.preventDefault();
        
        var purchaseId = $(this).data('id');
        
        // Confirmation dialog using SweetAlert
        Swal.fire({
            title: 'Are you sure?',
            text: 'You will not be able to recover this purchase record!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // AJAX request to delete the purchase record
                $.ajax({
                    url: 'actions/sale/delete_purchase.php', // Change to your PHP script that handles deletion
                    type: 'POST',
                    data: { purchase_id: purchaseId },
                    success: function(response) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'The purchase record has been deleted.',
                            icon: 'success'
                        }).then((result) => {
                            // Reload the page or update the purchase history list
                            location.reload(); // Reload the page
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error deleting purchase record:', error);
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while deleting the purchase record.',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    });
});