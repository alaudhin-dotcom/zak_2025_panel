/**
 * Form Picker
 */

'use strict';

(function () {
    $(document).ready(function () {
        var event_id = $('#event_id').val();
        var ticket_id = $('#ticket_id').val();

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

        // Handle nested tabs and reinitialize Summernote when switching tabs
        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            let target = $(e.target).attr("href"); // Get target tab ID
            $(target).find('.summernote').each(function () {
                $(this).summernote('destroy'); // Destroy the existing instance
                $(this).summernote({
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
                    dialogsInBody: true, // ✅ Ensure popups work
                    popover: {
                        image: [],
                        link: [],
                        air: []
                    }
                });
            });
        });

        // function ack_updateCounts(text) {
        //     // Character count
        //     $('#ack_charCount').text(text.length);

        //     // Word count
        //     let ack_wordCount = $.trim(text).split(/\s+/).filter(function (word) {
        //         return word.length > 0;
        //     }).length;

        //     $('#ack_wordCount').text(ack_wordCount);
        // }

        // // On input
        // $('#ack_sms_body').on('input', function () {
        //     ack_updateCounts($(this).val());
        // });

        // // On page load (initial value)
        // ack_updateCounts($('#ack_sms_body').val());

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

        function ack_updateSmsCounter() {
            const $textarea = $('#ack_sms_body');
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

            $('#ack_charCount').text(charCount);
            $('#ack_smsParts').text(smsParts);
            $('#ack_remaining').text(remaining);
            $('#ack_encoding').text(usesUnicode ? 'Unicode (UCS-2)' : 'GSM-7');
        }

        // Bind input event
        $(document).on('input', '#ack_sms_body', ack_updateSmsCounter);
        $(document).ready(ack_updateSmsCounter); // On page load

        function con_updateSmsCounter() {
            const $textarea = $('#con_sms_body');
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

            $('#con_charCount').text(charCount);
            $('#con_smsParts').text(smsParts);
            $('#con_remaining').text(remaining);
            $('#con_encoding').text(usesUnicode ? 'Unicode (UCS-2)' : 'GSM-7');
        }

        // Bind input event
        $(document).on('input', '#con_sms_body', con_updateSmsCounter);
        $(document).ready(con_updateSmsCounter); // On page load

        function reg_updateSmsCounter() {
            const $textarea = $('#reg_sms_body');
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

            $('#reg_charCount').text(charCount);
            $('#reg_smsParts').text(smsParts);
            $('#reg_remaining').text(remaining);
            $('#reg_encoding').text(usesUnicode ? 'Unicode (UCS-2)' : 'GSM-7');
        }

        // Bind input event
        $(document).on('input', '#reg_sms_body', reg_updateSmsCounter);
        $(document).ready(reg_updateSmsCounter); // On page load

        $('#ack_sms').on('submit', function (e) {  // Acknowledgement sms
            e.preventDefault(); // Prevent default form submission
            let formSection = $('.form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id)
            formData.append('ticket_id', ticket_id)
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
                url: "/events/" + event_id + "/tickets/template/" + ticket_id + "/store-template", // Laravel route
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
                            window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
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

        $('#ack_email').on('submit', function (e) {  // Acknowledgement email
            e.preventDefault(); // Prevent default form submission
            let formSection = $('.form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id)
            formData.append('ticket_id', ticket_id)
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
                url: "/events/" + event_id + "/tickets/template/" + ticket_id + "/store-template", // Laravel route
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
                            window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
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
        $('#ack_whatsapp').on('submit', function (e) {  // Acknowledgement whatsapp
            e.preventDefault(); // Prevent default form submission
            let formSection = $('.form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id)
            formData.append('ticket_id', ticket_id)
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
                url: "/events/" + event_id + "/tickets/template/" + ticket_id + "/store-template", // Laravel route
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
                            window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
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
        $('#con_sms').on('submit', function (e) {  // Confirmation sms
            e.preventDefault(); // Prevent default form submission
            let formSection = $('.form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id)
            formData.append('ticket_id', ticket_id)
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
                url: "/events/" + event_id + "/tickets/template/" + ticket_id + "/store-template", // Laravel route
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
                            window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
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
        $('#con_email').on('submit', function (e) {  // Confirmation email
            e.preventDefault(); // Prevent default form submission
            let formSection = $('.form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id)
            formData.append('ticket_id', ticket_id)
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
                url: "/events/" + event_id + "/tickets/template/" + ticket_id + "/store-template", // Laravel route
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
                            window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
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
        $('#con_whatsapp').on('submit', function (e) {  // Confirmation whatsapp
            e.preventDefault(); // Prevent default form submission
            let formSection = $('.form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id)
            formData.append('ticket_id', ticket_id)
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
                url: "/events/" + event_id + "/tickets/template/" + ticket_id + "/store-template", // Laravel route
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
                            window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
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
        $('#reg_sms').on('submit', function (e) {  // Regret sms
            e.preventDefault(); // Prevent default form submission
            let formSection = $('.form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id)
            formData.append('ticket_id', ticket_id)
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
                url: "/events/" + event_id + "/tickets/template/" + ticket_id + "/store-template", // Laravel route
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
                            window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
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
        $('#reg_email').on('submit', function (e) {  // Regret email
            e.preventDefault(); // Prevent default form submission
            let formSection = $('.form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id)
            formData.append('ticket_id', ticket_id)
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
                url: "/events/" + event_id + "/tickets/template/" + ticket_id + "/store-template", // Laravel route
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
                            window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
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
        $('#reg_whatsapp').on('submit', function (e) {  // Regret whatsapp
            e.preventDefault(); // Prevent default form submission
            let formSection = $('.form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id)
            formData.append('ticket_id', ticket_id)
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
                url: "/events/" + event_id + "/tickets/template/" + ticket_id + "/store-template", // Laravel route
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
                            window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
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
        $('#ticket_pass_1').on('submit', function (e) {  // pass1
            e.preventDefault(); // Prevent default form submission
            let formSection = $('.form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id)
            formData.append('ticket_id', ticket_id)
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
                url: "/events/" + event_id + "/tickets/template/" + ticket_id + "/store-template", // Laravel route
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
                            window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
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
        $('#apple_wallet').on('submit', function (e) {  // apple wallet
            e.preventDefault(); // Prevent default form submission

            let formSection = $('.form-block');
            let formData = new FormData(this); // Prepare form data
            let form = $(this);
            formData.append('event_id', event_id);
            formData.append('ticket_id', ticket_id);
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
                url: "/events/" + event_id + "/tickets/template/" + ticket_id + "/store-wallet-template", // Laravel route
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
                            window.location.href = "/events/" + event_id + "/tickets/"; // Redirect to the desired page
                        }
                    });
                },
                error: function (xhr) {
                    formSection.unblock();
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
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
    });
})();
