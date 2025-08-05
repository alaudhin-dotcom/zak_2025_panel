/**
 * Selects & Tags
 */

'use strict';

$(function () {
    $(document).ready(function () {
        var event_id = $('#event_id').val();
        const select2 = $('.select2');
        // Default
        if (select2.length) {
            select2.each(function () {
                var $this = $(this);
                $this.wrap('<div class="position-relative"></div>').select2({
                    placeholder: 'Select value',
                    dropdownParent: $this.parent()
                });
            });
        }

        function initializeSummernote() {
            $('.summernote').summernote({
                placeholder: 'Write something...',
                tabsize: 2,
                height: 200,
                callbacks: {
                    onPaste: function (e) {
                        // Prevent default paste behavior
                        e.preventDefault();

                        // Get clipboard data as plain text
                        let clipboardData = (e.originalEvent || e).clipboardData || window.clipboardData;
                        let plainText = clipboardData.getData('text/plain');
                        plainText = plainText.replace(/[^\x20-\x7E]/g, '');

                        // Insert plain text into the editor
                        document.execCommand('insertText', false, plainText);
                    }
                },
                dialogsInBody: true, // ✅ Force popups to be inside <body>
                popover: {
                    image: [],
                    link: [],
                    air: []
                }
            });
        }

        // Initialize Summernote for the first visible tab
        initializeSummernote();


        const GSM_7_BASIC = "@£$¥èéùìòÇ\nØø\rÅåΔ_ΦΓΛΩΠΨΣΘΞÆæßÉ !\"#¤%&'()*+,-./0123456789:;<=>?¡ABCDEFGHIJKLMNOPQRSTUVWXYZÄÖÑÜ§¿abcdefghijklmnopqrstuvwxyzäöñüà";
        const GSM_7_EXTENDED = "^{}\\[~]|€";

        function isGsm7Char(char) {
            return GSM_7_BASIC.includes(char) || GSM_7_EXTENDED.includes(char);
        }

        function isUnicode(str) {
            for (let i = 0; i < str.length; i++) {
                if (!isGsm7Char(str[i])) {
                    return true; // Not GSM-7 → must be Unicode
                }
            }
            return false;
        }

        function calculateCharCount(str, usesUnicode) {
            if (usesUnicode) return str.length;

            let count = 0;
            for (let char of str) {
                count += GSM_7_EXTENDED.includes(char) ? 2 : 1;
            }
            return count;
        }

        function mark_updateSmsCounter() {
            const $textarea = $('#marketing_sms_body');
            if (!$textarea.length) return;

            const text = $textarea.val() || '';
            const usesUnicode = isUnicode(text);
            const charCount = calculateCharCount(text, usesUnicode);

            const limit = usesUnicode ? 70 : 160;
            const perPart = usesUnicode ? 67 : 153;

            let smsParts = 1;
            let remaining = limit;

            if (charCount > limit) {
                smsParts = Math.ceil(charCount / perPart);
                remaining = (smsParts * perPart) - charCount;
            } else {
                remaining = limit - charCount;
            }

            $('#marketing_charCount').text(charCount);
            $('#marketing_smsParts').text(smsParts);
            $('#marketing_remaining').text(remaining);
            $('#marketing_encoding').text(usesUnicode ? 'Unicode (UCS-2)' : 'GSM-7');
        }

        // Bind input event
        $(document).on('input', '#marketing_sms_body', mark_updateSmsCounter);
        $(document).ready(mark_updateSmsCounter); // On page load

        $('.campaign_div').hide();
        $('input[name="channel_type"]').on('change', function () {
            const selectedVal = $(this).val();

            // Hide all
            $('.campaign_div').hide();

            // Show based on value
            if (selectedVal === '1') {
                $('#sms_campaign').show();
            } else if (selectedVal === '2') {
                $('#email_campaign').show();
            } else if (selectedVal === '3') {
                $('#whatsapp_campaign').show();
            }
        });

        $('#campaign-createdata').on('submit', function (e) {  // Acknowledgement email
            e.preventDefault(); // Prevent default form submission
            let formSection = $('.marketing-form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id)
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
                url: "/events/" + event_id + "/marketing/store", // Laravel route
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    // Clear previous errors
                    $('.note-editor').css('border-color', '').css('border-width', '');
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
                        text: response.message,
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
                            window.location.href = "/events/" + event_id + "/marketing"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
                            console.log(key)
                            let field = $('#' + key);

                            // Add "is-invalid" class to highlight the field
                            field.addClass("is-invalid");

                            if (field.hasClass("summernote")) {
                                // For summernote fields, add error message below summernote
                                field.next('.note-editor').css('border-color', '#ff3e1d').css('border-width', '2px');
                                field.next().after(`<span class="text-danger error-message">${value[0]}</span>`);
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
        // if ($('input[name="ticket_type"]:checked').val() == 1) {
        //     $('.ack_row').hide().find(':input').prop('checked', false).prop('disabled', true);
        //   }
    });
});
