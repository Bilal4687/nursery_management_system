// <!-- Script For Item Used Entry Into request Table Started  -->

$(document).ready(function () {
  //   When the "Raise Request" button is clicked
  $(".material_use_btn").click(function () {
    // Disable the button to prevent multiple submissions
    $(this).prop("disabled", true);

    // Get the value of the entered material quantity
    var itemUsed = $("#item_used").val();
 // Get the value of the entered material quantity
    var itemUsed = $("#item_used").val();

    // Get the remaining quantity from the hidden input field
    var remainingQuantity = $("#item_remaining").val();

    // Validate the entered material quantity
    if (itemUsed.trim() == "") {
      $("#item_used_error").text("Please enter the material quantity").css("color", "red");
      $(this).prop("disabled", false);
      return false; // Prevent form submission
    } else if (isNaN(itemUsed)) {
      $("#item_used_error").text("Please enter a valid number.");
      $(this).prop("disabled", false);
      return false; // Prevent form submission
    } else if (parseInt(itemUsed) <= 0) {
      $("#item_used_error").text("Material quantity must be greater than zero.");
      $(this).prop("disabled", false);
      return false; // Prevent form submission
    } else if (parseInt(itemUsed) > parseInt(remainingQuantity)) {
      $("#item_used_error")
        .text("Material quantity cannot exceed remaining quantity.")
        .css("color", "red");
      $(this).prop("disabled", false);
      return false; // Prevent form submission
    }

    // Clear any previous error messages
    $("#item_used_error").text("");

    // Create a FormData object from the form
    var formData = new FormData($("#useMaterial")[0]);

    // Send an AJAX request to store the data in the request table
    $.ajax({
      url: "actions/supervisor_gcs/request_material/use_material.php",
      type: "POST",
      data: formData,
      processData: false, // Prevent jQuery from automatically processing the data
      contentType: false, // Prevent jQuery from setting the content type
      dataType: "json",
      success: function (response) {
        // Handle the response from the server
        console.log("response", response);
        if (response.success) {
          // Display a success message using Swal
          Swal.fire({
            title: "Success!",
            text: "Item Used Successfully",
            icon: "success",
            showConfirmButton: false,
          });
          setTimeout(() => {
            // Reset the form
            $("#useMaterial")[0].reset();
            // Optionally, you can close the modal or redirect the user
            // For example, close modal:
            $("#ManageMaterialModal").modal("hide");
            location.reload();
          }, 500);
        } else {
          // Display an error message or handle any errors
          Swal.fire({
            title: "Error!",
            text: "Failed to raise request. Please try again.",
            icon: "error",
            showConfirmButton: false,
          });
        }
      },
      error: function (xhr, status, error) {
        console.error(xhr.responseText);
        // Display an error message or handle any errors
        Swal.fire({
          title: "Error!",
          text: "Failed to raise request. Please try again.",
          icon: "error",
          showConfirmButton: false,
        });
      },
      complete: function () {
        // Enable the button after request completes (whether success or failure)
        $(".material_use_btn").prop("disabled", false);
      },
    });

    // Prevent default form submission
    return false;
  });
});

// <!-- Script For Item Used Entry Into request Table Ended  -->
// <!-- Script For Item Return Entry Into request Table Started  -->
$(document).ready(function () {
  $(".material_return_btn").click(function () {
    // Display a confirmation dialog using SweetAlert2
    Swal.fire({
      title: "Are you sure?",
      text: "Do you want to return the material?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes, return it!",
    }).then((result) => {
      if (result.isConfirmed) {
        // If the user confirms, proceed with the AJAX request
        returnMaterial();
      }
    });
  });

  function returnMaterial() {
    // Get the request ID and remaining quantity from the form
    var requestId = $("#request_id").val();
    var remainingQuantity = $("#item_remaining").val();

    // Validate the entered material quantity
    if (remainingQuantity.trim() == "") {
      $("#item_used_error").text("Please enter the material quantity").css("color", "red");
      $(this).prop("disabled", false);
      return false; // Prevent form submission
    } else if (isNaN(remainingQuantity)) {
      $("#item_used_error").text("Please enter a valid number.");
      $(this).prop("disabled", false);
      return false; // Prevent form submission
    } else if (parseInt(remainingQuantity) <= 0) {
      $("#item_used_error").text("Material quantity must be greater than zero.");
      $(this).prop("disabled", false);
      return false; // Prevent form submission
    } else if (parseInt(remainingQuantity) > parseInt(remainingQuantity)) {
      $("#item_used_error")
        .text("Material quantity cannot exceed remaining quantity.")
        .css("color", "red");
      $(this).prop("disabled", false);
      return false; // Prevent form submission
    }

    // Clear any previous error messages
    $("#item_used_error").text("");





    // Send AJAX request to update the record
    $.ajax({
      url: "actions/supervisor_gcs/request_material/return_material.php",
      type: "POST",
      data: {
        request_id: requestId,
        remaining_quantity: remainingQuantity,
      },
      dataType: "json",
      success: function (response) {
        console.log("response", response);
        if (response.success) {
          // Show success message
          Swal.fire({
            title: "Success!",
            text: "Request For Material Return Raised Successfully...",
            icon: "success",
          });
          setTimeout(() => {
            location.reload();
          }, 1000);
        } else {
          // Show error message
          Swal.fire({
            title: "Error!",
            text: "Failed to return material. Please try again.",
            icon: "error",
            confirmButtonColor: "#3085d6",
            confirmButtonText: "OK",
          });
        }
      },
      error: function (xhr, status, error) {
        // Show error message
        Swal.fire({
          title: "Error!",
          text: "Failed to return material. Please try again.",
          icon: "error",
          confirmButtonColor: "#3085d6",
          confirmButtonText: "OK",
        });
      },
    });
  }
});
// <!-- Script For Item Return Entry Into request Table Started  -->
