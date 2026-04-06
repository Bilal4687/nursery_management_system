$(document).ready(function () {
    // Define the fields to validate
    var fieldsToValidate = [
        { selector: '#date_of_movement_crop', message: 'Date of Movement Crop is required.' },
        { selector: '#transfered_to_shed', message: 'Transferred to Shed Section is required.' },
        { selector: '#tray_size', message: 'Tray Size is required.' },
        { selector: '#tray_qty', message: 'Tray Qty is required.' },
        { selector: '#qty_moved_on_bed', message: 'Qty.Moved on Bed is required.' },
        { selector: '#lot_status', message: 'Lot Status is required.' }
    ];

    // Attach input event listener to each field to remove validation class
    fieldsToValidate.forEach(function(field) {
        $(field.selector).on('input', function() {
            $(this).removeClass('is-invalid');
        });
    });

    $('#moveForGrowingBtn').click(function (e) {
        e.preventDefault(); // Prevent default form submission behavior

       // Reset previous validation
        $('.is-invalid').removeClass('is-invalid');

        // Perform validation for each field
        var isValid = true;
        fieldsToValidate.forEach(function(field) {
            var value = $(field.selector).val().trim();
            if (!value) {
                $(field.selector).addClass('is-invalid');
                isValid = false;
            }
        });

        // Prevent form submission if any field is invalid
        if (!isValid) {
            return false;
        }
        // Disable the submit button and show loading state
        $("#moveForGrowingBtn").prop("disabled", true);
        $("#moveForGrowingText").addClass("d-none");
        $("#moveForGrowingLoader").removeClass("d-none");

        // Create a FormData object from the form
        var formData = new FormData($('#move_for_growing_form')[0]);
          // Append workerNames array to formData
          
        formData.append('workerNames', JSON.stringify(workerNames));
        console.log('workerNames', workerNames);
        
        $.ajax({
            type: "POST",
            url: "actions/supervisor_gcs/growing/move_for_growing.php", // Adjust the path to your PHP file
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                // Handle the response (e.g., show a success message)
                console.log(response);

                // Enable the submit button and hide loading state
                $("#moveForGrowingBtn").prop("disabled", false);
                $("#moveForGrowingLoader").addClass("d-none");
                $("#moveForGrowingText").removeClass("d-none");

                // Handle the response (e.g., show a success message)
                if (response === "success") {
                    // Reset the form
                    $('#move_for_growing_form')[0].reset();

                    Swal.fire({
                        icon: "success",
                        title: "Success!",
                        text: "Lot Moved For Growing!",
                    });

                    setTimeout(() => {
                        window.location.href = "supervisor_gcs_growing_caring.php";
                    }, 500);
                } else {
                    // Show error alert
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: response,
                    });
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error("AJAX Error: " + textStatus, errorThrown);

                // Enable the submit button and hide loading state
                $("#moveForGrowingBtn").prop("disabled", false);
                $("#moveForGrowingLoader").addClass("d-none");
                $("#moveForGrowingText").removeClass("d-none");

                // Show error alert
                Swal.fire({
                    icon: "error",
                    title: "Error!",
                    text: "An error occurred while adding the member.",
                });
            },
        });
    });
});
