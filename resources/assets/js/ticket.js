/**
 * Form Picker
 */

'use strict';

(function () {
  $(document).ready(function () {
    $('#ticketcreatedata').on('submit', function (e) {
      e.preventDefault(); // Prevent default form submission

      var event_id = $('.event_id').val();
      let formSection = $('.ticket-form-block');
      let formData = new FormData(this); // Prepare form data
      let form = $(this);

      formSection.block({
        message: '<div class="d-flex justify-content-center align-items-center"><p class="mb-0">Please wait...</p> <div class="sk-wave m-0"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div> </div>',
        css: {
          backgroundColor: 'transparent',
          color: '#fff',
          border: '0'
        },
        overlayCSS: {
          opacity: 0.5
        }
      });

      $.ajax({
        url: "/events/" + event_id + "/tickets/store", // Laravel route
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
          // Clear previous errors
          $('.is-invalid').removeClass('is-invalid');
          $('.error-message').remove();
        },
        success: function (response) {

          // Reset form after successful submission
          form[0].reset();
          formSection.unblock();
          // Show success message
          Swal.fire({
            title: 'Good job!',
            text: response.message || 'Ticket Created!',
            icon: 'success',
            showClass: {
              popup: 'animate__animated animate__bounceIn'
            },
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false,
            allowOutsideClick: false, // Prevent clicking outside
            allowEscapeKey: false, // Prevent ESC key
            allowEnterKey: false, // Prevent Enter key
            confirmButtonText: "OK"
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
            }
          });
          // Reset Select2 fields properly
          $('.select2-hidden-accessible').val(null).trigger('change');
        },
        error: function (xhr) {
          formSection.unblock();
          let errors = xhr.responseJSON.errors;
          if (xhr.status === 422) {
          $.each(errors, function (key, value) {
            let field = $('#' + key);

            // Add "is-invalid" class to highlight the field
            field.addClass("is-invalid");

            if (field.hasClass("select2-hidden-accessible")) {
              // For Select2 fields, add error message below Select2
              field.siblings('.select2-container').find('.select2-selection').addClass("is-invalid");
              field.parent().append(`<span class="text-danger error-message">${value[0]}</span>`);
            } else {
              // Regular input fields
              field.after(`<span class="text-danger error-message">${value[0]}</span>`);
            }
          });
          } else if (xhr.status === 500) {
            Swal.fire({
              title: 'Error!',
              text: "Server Error:\n" + (xhr.responseJSON?.message || "Something went wrong!"),
              icon: 'error',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {
            Swal.fire({
              title: 'Error!',
              text: "Error (" + xhr.status + "):\n" + (xhr.responseText || "Unknown error occurred, Please Refresh try again or Contact Event Organizer"),
              icon: 'error',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          }
        }
      });
    });
    $('#ticketeditdata').on('submit', function (e) {
      e.preventDefault(); // Prevent default form submission

      var event_id = $('.event_id').val();
      var ticket_id = $('.ticket_id').val();
      let formSection = $('.edit-ticket-form-block');
      let formData = new FormData(this); // Prepare form data
      let form = $(this);

      formSection.block({
        message: '<div class="d-flex justify-content-center align-items-center"><p class="mb-0">Please wait...</p> <div class="sk-wave m-0"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div> </div>',
        css: {
          backgroundColor: 'transparent',
          color: '#fff',
          border: '0'
        },
        overlayCSS: {
          opacity: 0.5
        }
      });

      $.ajax({
        url: "/events/" + event_id + "/tickets/update/" + ticket_id, // Laravel route
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
          // Clear previous errors
          $('.is-invalid').removeClass('is-invalid');
          $('.error-message').remove();
        },
        success: function (response) {

          // Reset form after successful submission
          form[0].reset();
          formSection.unblock();
          // Show success message
          Swal.fire({
            title: 'Good job!',
            text: response.message || 'Ticket Updated!',
            icon: 'success',
            showClass: {
              popup: 'animate__animated animate__bounceIn'
            },
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false,
            allowOutsideClick: false, // Prevent clicking outside
            allowEscapeKey: false, // Prevent ESC key
            allowEnterKey: false, // Prevent Enter key
            confirmButtonText: "OK"
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
            }
          });
          // Reset Select2 fields properly
          $('.select2-hidden-accessible').val(null).trigger('change');
        },
        error: function (xhr) {
          formSection.unblock();
          let errors = xhr.responseJSON.errors;

          if (xhr.status === 422) {
          $.each(errors, function (key, value) {
            let field = $('#' + key);

            // Add "is-invalid" class to highlight the field
            field.addClass("is-invalid");

            if (field.hasClass("select2-hidden-accessible")) {
              // For Select2 fields, add error message below Select2
              field.siblings('.select2-container').find('.select2-selection').addClass("is-invalid");
              field.parent().append(`<span class="text-danger error-message">${value[0]}</span>`);
            } else {
              // Regular input fields
              field.after(`<span class="text-danger error-message">${value[0]}</span>`);
            }
          });
          } else if (xhr.status === 500) {
            Swal.fire({
              title: 'Error!',
              text: "Server Error:\n" + (xhr.responseJSON?.message || "Something went wrong!"),
              icon: 'error',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {
            Swal.fire({
              title: 'Error!',
              text: "Error (" + xhr.status + "):\n" + (xhr.responseText || "Unknown error occurred, Please Refresh try again or Contact Event Organizer"),
              icon: 'error',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          }
        }
      });
    });

    $(document).on('input change', 'input, select, textarea', function () {
      $(this).removeClass("is-invalid").next(".error-message").remove();
    });
    $(document).on("change", ".select2-hidden-accessible", function () {
      $(this).siblings('.select2-container').find('.select2-selection').removeClass("is-invalid");
      $(this).parent().find(".error-message").remove();
    });

    // $('.ack_row, .con_row, .reg_row').show().find(':input').prop('checked', false).prop('disabled', true);
    $('input[name="ticket_type"]').on('change', function () {
      // alert('hi')
      const selectedValue = $(this).val();
      if (selectedValue === "1") {
        // Waitlist selected
        $('.con_row, .reg_row').show().find(':input').prop('checked', false).prop('disabled', false);
        $('.ack_row').hide().find(':input').prop('checked', false).prop('disabled', true);

        // $('.free-row').hide().find(':input').prop('disabled', true);
      } else if (selectedValue === "2") {
        // Free selected
        $('.ack_row, .con_row, .reg_row').show().find(':input').prop('checked', false).prop('disabled', false);
      }
    });

  });
})();
