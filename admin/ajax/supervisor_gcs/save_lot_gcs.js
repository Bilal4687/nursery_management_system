$(document).ready(function () {
    // Define the fields to validate
    var fieldsToValidate = [
        { selector: '#date_of_movement_crop', message: 'Date of Movement Crop is required.' },
        { selector: '#transfered_to_shed', message: 'Transferred to Shed Section is required.' }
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

        // Perform validation for each field except qty_moved_on_bed
        var isValid = true;
        fieldsToValidate.forEach(function(field) {
            var value = $(field.selector).val().trim();
            if (!value) {
                $(field.selector).addClass('is-invalid');
                isValid = false;
            }
        });
        var bed_count = JSON.stringify(bedDetails);
        
        // Check if the total quantity of bedDetails matches tray_qty
        var totalBedDetailsQuantity = bedDetails.reduce((total, bed) => total + parseInt(bed.qtyMoved), 0);
        var trayQty = parseInt($('#tray_qty').val()); // Assuming you have an input field with id "tray_qty"

        if (totalBedDetailsQuantity !== trayQty) {
            isValid = false;
            Swal.fire({
                icon: "warning",
                title: "warning..!",
                text: "The total quantity moved on beds should be equal to the tray quantity.",
                // text: "बेडवर हलवलेले एकूण प्रमाण ट्रेच्या प्रमाणात असावे",
            });
            return; // Stop further execution
        }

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
          
        formData.append('workerNames', JSON.stringify(workers));
        formData.append('bedDetails', JSON.stringify(bedDetails));
        console.log('bedDetails', bedDetails);
   
        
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
