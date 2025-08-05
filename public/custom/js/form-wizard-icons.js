/**
 *  Form Wizard
 */


$(function () {
    const country = $('.country'),
        telephone_code = $('.telephone_code'),
        profession = $('.profession'),
        session = $('.session'),
        selectPicker = $('.selectpicker'),
        title_select2 = $('.title-select2');
    // Bootstrap select
    if (selectPicker.length) {
        selectPicker.selectpicker();
    }

    // select2
    if (country.length) {
        country.each(function () {
            var $this = $(this);
            $this.wrap('<div class="position-relative"></div>');
            $this.select2({
                dropdownParent: $this.parent()
            });
        });
    }
    if (title_select2.length) {
        title_select2.each(function () {
            var $this = $(this);
            $this.wrap('<div class="position-relative"></div>');
            $this.select2({
                dropdownParent: $this.parent()
            });
        });
    }
    if (telephone_code.length) {
        telephone_code.each(function () {
            var $this = $(this);
            $this.wrap('<div class="position-relative"></div>');
            $this.select2({
                dropdownParent: $this.parent()
            });
        });
    }
    if (profession.length) {
        profession.each(function () {
            var $this = $(this);
            $this.wrap('<div class="position-relative"></div>');
            $this.select2({
                dropdownParent: $this.parent()
            });
        });
    }
    if (session.length) {
        session.each(function () {
            var $this = $(this);
            $this.wrap('<div class="position-relative"></div>');
            $this.select2({
                dropdownParent: $this.parent()
            });
        });
    }
});
$(document).on("change", '.profession', function () {
    // var field_id = $(this).attr('field_id');
    if (this.value == "Other") {
        $(".other_profession").val('');
        $(".other_option_div").removeClass('d-none');
        $(".other_profession").addClass('text_required');
        // $(".other_profession input").prop('required', true);
    } else {
        $(".other_profession").val('');
        $(".other_option_div").addClass('d-none');
        $(".other_profession").removeClass('text_required');
        // $(".other_profession input").removeAttr('required');
    }
});
$(document).on("change", '.country', function (e) {
    var element = $("option:selected", this);
    var telephone = element.attr("telephone_code");
    $(".telephone_code").val(telephone).change();
});
$(document).on("keypress", '.mobile_no', function (e) {
    var mobile = $(this).val();
    if (String.fromCharCode(e.keyCode).match(/[^0-9]/g))
        return false;
});
let countdownTimer;
function validate(input) {
    if (/^\s*$/.test(input.value))
        input.value = '';
}
function displayTimer() {
    $('.reg-timer').show();
    const countDownDate = new Date().getTime() + (15 * 60 * 1000);

    // Update the countdown every 1 second
    countdownTimer = setInterval(function () {
        const now = new Date().getTime();
        const distance = countDownDate - now;

        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("minutes").innerHTML = minutes.toString().padStart(2, '0');
        document.getElementById("seconds").innerHTML = seconds.toString().padStart(2, '0');

        if (distance < 0) {
            clearInterval(countdownTimer);
            $("#minutes").text("00");
            $("#seconds").text("00");
            Swal.fire({
                title: 'Session Expired',
                text: 'Please click OK to refresh.',
                icon: 'warning',
                allowOutsideClick: false,  // Prevent clicking outside
                allowEscapeKey: false,     // Prevent pressing Esc
                allowEnterKey: false,      // Prevent Enter key
                showConfirmButton: true,
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {
                    location.reload(); // Refresh the page
                }
            });
        }
    }, 1000);
}

function resetTimer() {
    clearInterval(countdownTimer);
    $("#minutes").text("15");
    $("#seconds").text("00");
}
$(document).ready(function () {

    $(".email").keypress(function (event) {
        var keycode = (event.keyCode ? event.keyCode : event.which);
        if (keycode == '13') {
            // alert('hi')
            $(".btn_next_1").trigger("click");
            return false;
        }
    });

    $('#form_step_1').on('submit', function (e) {   //form1
        e.preventDefault();
        // alert('hi')
        var email = $('[name="email"]').val();
        let formData = new FormData(this); // Prepare form data
        let form = $(this);
        let formSection = $('.form_step_1');
        formBlock(formSection)
        // console.log(formData);
        if (!email) {
            $('.is-invalid').removeClass('is-invalid');
            $('.error-message').remove();
            let field = $('.email');
            let val_empty = field.data('empty');
            // Regular input fields
            field.addClass("is-invalid");
            field.after(`<span class="text-danger error-message">` + val_empty + `</span>`);
            formUnBlock(formSection)
            return false;
        }
        if (validateEmail(email) == 'notvalid') {
            $('.is-invalid').removeClass('is-invalid');
            $('.error-message').remove();
            let field = $('.email');
            let invalid = field.data('invalid');
            // Regular input fields
            field.addClass("is-invalid");
            field.after(`<span class="text-danger error-message">` + invalid + `</span>`);
            formUnBlock(formSection)
            return false;
        }
        $.ajax({
            url: "https://reg.zak.glass/api/check-email", // Laravel route
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                // Clear previous errors
                $('.is-invalid').removeClass('is-invalid');
                $('.error-message').remove();
            },
            success: function (response) {
                formUnBlock(formSection)
                // console.log(response.status);
                if (response.status == 'registered') {
                    form[0].reset();
                    let field = $('.email');
                    let validation_3 = field.data('exist');
                    sweetAlert('warning', 'Warning!', validation_3);
                } else if (response.status == 'incomplete') {
                    window.registrationToken = response.token;
                    goToNext(2);
                    displayTimer();
                    // $('.reg_id').val(response.form_data.id);
                    if (response.pre_form_data) {
                        $('#title').val(response.pre_form_data.title).change();
                        $('#first-name').val(response.pre_form_data.first_name);
                        $('#last-name').val(response.pre_form_data.last_name);
                        $('#designation').val(response.pre_form_data.designation);
                        $('#organization').val(response.pre_form_data.organization);
                        $('#address').val(response.pre_form_data.address);
                        $('#city').val(response.pre_form_data.city);
                        $('#country').val(response.pre_form_data.country).change();
                        $('#pincode').val(response.pre_form_data.pincode);
                        $('#landline').val(response.pre_form_data.landline);
                        $('#website').val(response.pre_form_data.website);
                        // $('#profession').val(response.pre_form_data.profession).change();
                        if (response.pre_form_data.profession) {
                            $('#profession').val(response.pre_form_data.profession).change();
                        } else if (response.pre_form_data.profession == null && response.pre_form_data.profession_custom == null) {
                            $('#profession').val('').change();
                        } else {
                            $('#profession').val('Other').change();
                            $(".other_option_div").removeClass('d-none');
                            $(".other_profession").addClass('text_required');
                            $(".other_profession").val(response.pre_form_data.profession_custom);
                        }
                        $('#session').val(response.pre_form_data.session).change();
                    }
                } else if (response.status == 'new') {
                    window.registrationToken = response.token;
                    goToNext(2);
                    displayTimer();
                    // $('.reg_id').val(response.form_data.id);
                    if (response.pre_form_data) {
                        $('#title').val(response.pre_form_data.title).change();
                        $('#first-name').val(response.pre_form_data.first_name);
                        $('#last-name').val(response.pre_form_data.last_name);
                        $('#designation').val(response.pre_form_data.designation);
                        $('#organization').val(response.pre_form_data.organization);
                        $('#address').val(response.pre_form_data.address);
                        $('#city').val(response.pre_form_data.city);
                        $('#country').val(response.pre_form_data.country).change();
                        $('#pincode').val(response.pre_form_data.pincode);
                        $('#landline').val(response.pre_form_data.landline);
                        $('#website').val(response.pre_form_data.website);
                        // $('#profession').val(response.pre_form_data.profession).change();
                        if (response.pre_form_data.profession) {
                            $('#profession').val(response.pre_form_data.profession).change();
                        } else {
                            $('#profession').val('Other').change();
                            $(".other_option_div").removeClass('d-none');
                            $(".other_profession").addClass('text_required');
                            $(".other_profession").val(response.pre_form_data.profession_custom);
                        }
                        $('#session').val(response.pre_form_data.session).change();
                    }
                }

            },
            error: function (xhr) {
                formUnBlock(formSection)
                let errors = xhr.responseJSON.errors;
                if (xhr.status === 422) {
                    $.each(errors, function (key, value) {
                        let field = $('#' + key);
                        // Regular input fields
                        field.addClass("is-invalid");
                        field.after(`<span class="text-danger error-message">${value[0]}</span>`);
                    });
                } else if (xhr.status === 500) {
                    sweetAlert('Error', 'Error!', "Server Error:\n" + (xhr.responseJSON?.message || "Something went wrong!"));
                } else {
                    sweetAlert('Error', 'Error!', "Error (" + xhr.status + "):\n" + (xhr.responseText || "Unknown error occurred, Please Refresh try again or Contact Event Organizer"));
                }
            }
        });
    });

    $('#form_step_2').on('submit', function (e) {   //form2
        e.preventDefault();
        // alert('hi')
        var email = $('[name="email"]').val();
        let formData = new FormData(this); // Prepare form data
        formData.append('token', window.registrationToken);
        let form = $(this);
        let formSection = $('.form_step_2');
        // console.log(formData);
        if (validateFormFields() == true) {
            formBlock(formSection);
            // alert('Form submitted!');
            // console.log('Before AJAX call');
            $.ajax({
                url: "https://reg.zak.glass/api/save_user_details", // Laravel route
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    // Clear previous errors
                    $('.is-invalid').removeClass('is-invalid');
                    $('.error-message').remove();
                },
                success: function (response) {
                    formUnBlock(formSection);
                    // console.log(response.status);
                    if (response.status == 'updated') {
                        goToNext(3);
                        $('.p_title').html(response.form_data.title);
                        $('.p_first_name').html(response.form_data.first_name);
                        $('.p_last_name').html(response.form_data.last_name);
                        $('.p_designation').html(response.form_data.designation);
                        $('.p_organization').html(response.form_data.organization);
                        $('.p_address').html(response.form_data.address);
                        $('.p_city').html(response.form_data.city);
                        $('.p_country').html(response.form_data.country);
                        $('.p_pincode').html(response.form_data.pincode);
                        $('.p_landline').html(response.form_data.phone);
                        $('.p_mobile').html(response.form_data.landline);
                        $('.p_website').html(response.form_data.website);
                        if (response.profession_name) {
                            $('.p_profession').html(response.profession_name);
                        } else {
                            $('.p_profession').html(response.form_data.profession_custom);
                        }
                        // if (response.session_name) {
                        $('.p_session').html(response.session_name);
                        // } else {
                        //     $('.p_session').html(response.form_data.session);
                        // }
                        // form[0].reset();
                        // alert('The given Email address has already taken')
                    } else if (response.status == 'unauthorized') {
                        sweetAlert('Error', 'Error!', "Unauthorized");
                    }

                },
                error: function (xhr) {
                    formUnBlock(formSection);
                    let errors = xhr.responseJSON.errors;
                    if (xhr.status === 422) {
                        $.each(errors, function (key, value) {
                            let field = $('[name="' + key + '"]');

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
                        sweetAlert('Error', 'Error!', "Server Error:\n" + (xhr.responseJSON?.message || "Something went wrong!"));
                    } else {
                        sweetAlert('Error', 'Error!', "Error (" + xhr.status + "):\n" + (xhr.responseText || "Unknown error occurred, Please Refresh try again or Contact Event Organizer"));
                    }
                }
            });
        }
    });
    $('#form_step_3').on('submit', function (e) {   //form3
        e.preventDefault();
        let formSection = $('.form_step_3');
        formBlock(formSection);
        // console.log(formData);
        // alert('Form submitted!');
        // console.log('Before AJAX call');

        $.ajax({
            url: "https://reg.zak.glass/api/final_save_details", // Laravel route
            type: "POST",
            data: {
                token: window.registrationToken
            },
            beforeSend: function () {
                // Clear previous errors
                $('.is-invalid').removeClass('is-invalid');
                $('.error-message').remove();
            },
            success: function (response) {
                formUnBlock(formSection);
                // console.log(response.status);
                if (response.status == 'submitted') {
                    let alert_message = $('#alert_message').data('message');
                    $('#form_step_1')[0].reset();
                    $('#form_step_2')[0].reset();
                    $('#form_step_3')[0].reset();
                    clearInterval(countdownTimer);
                    $("#minutes").text("00");
                    $("#seconds").text("00");
                    $('.reg-timer').hide();
                    // sweetAlert('success', 'Good job!', "Data Stored Successfully");
                    Swal.fire({
                        text: alert_message,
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
                            location.reload();
                        }
                    });
                    // alert('The given Email address has already taken')
                } else if (response.status == 'unauthorized') {
                    sweetAlert('error', 'Error!', "Form not found or already submitted");
                }

            },
            error: function (xhr) {
                formUnBlock(formSection);
                if (xhr.status === 403) {
                    sweetAlert('error', 'Unauthorized!', xhr.responseJSON?.error || "Something went wrong!");
                } else if (xhr.status === 500) {
                    sweetAlert('error', 'Error!', "Server Error:\n" + (xhr.responseJSON?.message || "Something went wrong!"));
                } else {
                    sweetAlert('error', 'Error!', "Error (" + xhr.status + "):\n" + (xhr.responseText || "Unknown error occurred, Please Refresh try again or Contact Event Organizer"));
                }
            }
        });
    });
    $('#prev_2').on('click', function () {
        goToPrev(2);
    });
    $('#prev_3').on('click', function () {
        goToPrev(3);
    });

    function sweetAlert(icon, title, msg) {
        Swal.fire({
            title: title,
            text: msg,
            icon: icon,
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
        });
    }
    function formBlock(formSection) {
        let message = $('#loading_message').data('message');
        formSection.block({
            message: '<div class="d-flex justify-content-center align-items-center"><p class="mb-0">' + message + '</p> <div class="sk-wave m-0"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div> </div>',
            css: {
                backgroundColor: 'transparent',
                color: '#fff',
                border: '0'
            },
            overlayCSS: {
                opacity: 0.5
            }
        });
    }
    function formUnBlock(formSection) {
        formSection.unblock();
    }
    function goToPrev(stepNumber) {
        $('.div_step').removeClass('active');
        let prev_step = stepNumber - 1;
        $('#div_step_' + prev_step).addClass('active');

        $('#step_' + prev_step).removeClass('active');
        if (prev_step == 1) {
            resetTimer();
            $('.reg-timer').hide();

        }
    }
    function goToNext(stepNumber) {
        $('.div_step').removeClass('active');
        $('#div_step_' + stepNumber).addClass('active');
        let step = stepNumber - 1;
        $('#step_' + step).addClass('active');
    }

    // $btnPrev.on('click', function () {
    //     stepper.previous();
    // });
    // function validateform() {
    //     return false;
    // }
    // text_required, select_tag_required
    // $(document).on('change', '.select_tag_required', function () {
    //     let name = $(this).attr('name') || $(this).attr('id');  // You can get name or id
    //     let value = $(this).val();
    //     console.log('Select2 changed:', name, value);
    // });
    // $(document).on('blur', '.text_required', function () {
    //     let name = $(this).attr('name');
    //     let value = $(this).val();
    //     let element = $(this);
    //     var field_name = $(this).attr('field_name') + ' field is required';
    //     $(this).removeClass('is-invalid');
    //     $(this).next('.error-message').remove();
    //     if (value.trim() === "") {
    //         element.addClass("is-invalid");
    //         element.after(`<span class="text-danger error-message">` + field_name + `</span>`);
    //         // return false;
    //     } else if (value.trim() !== "") {
    //         $.ajax({
    //             url: "https://reg.zak.glass/api/auto_save", // Laravel route
    //             type: "POST",
    //             data: {
    //                 reg_id: $('.reg_id').val(),
    //                 field: name,
    //                 value: value
    //             },
    //             success: function (response) {
    //                 $(this).removeClass('is-invalid');
    //                 $(this).next('.error-message').remove();
    //             },
    //         });
    //     }

    //     // console.log(name);
    // });
    function validateEmail(email_id) {
        const regex_pattern = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;

        if (regex_pattern.test(email_id)) {
            return 'valid';
        } else {
            return 'notvalid';
        }
    }
    function validateFormFields() {
        let isValid = true;
        $('.is-invalid').removeClass('is-invalid');
        $('.error-message').remove();
        // alert('hi')
        $('.select_tag_required').each(function () { // Select tag validation

            let element = $(this);
            var field_name = $(this).attr('field_name');
            if (element.val() === null) {
                // alert('hi')
                isValid = false;
                element.addClass("is-invalid");
                if (element.hasClass("select2-hidden-accessible")) {
                    // For Select2 fields, add error message below Select2
                    element.siblings('.select2-container').find('.select2-selection').addClass("is-invalid");
                    element.parent().append(`<span class="text-danger error-message">` + field_name + `</span>`);
                }
            }
        });
        $('.text_required').each(function () { //input type Text tag validation
            // alert('hi')
            let element = $(this);
            var field_name = $(this).attr('field_name');
            if (element.val().trim() === '') {
                isValid = false;
                element.addClass("is-invalid");
                element.after(`<span class="text-danger error-message">` + field_name + `</span>`);
            }
            if ($(this).hasClass("mobile_no")) {
                var field_val = $(this).val();

                //var regex = /^\+[1-9]{1,3}[0-9]{6,12}$/;
                var regex = /^[1-9]{1}[0-9]{5,10}$/;
                if (field_val != '') {
                    if (field_val.length > 11 || field_val.length < 6) {
                        let validation_2 = $(this).data('validation_2');
                        element.addClass("is-invalid");
                        element.after(`<span class="text-danger error-message">` + validation_2 + `</span>`);
                        isValid = false;
                    } else if (regex.test(field_val) == false) {
                        let validation_3 = $(this).data('validation_3')
                        element.addClass("is-invalid");
                        element.after(`<span class="text-danger error-message">` + validation_3 + `</span>`);
                        isValid = false;
                    }
                }
            }

        });

        $('.text_max').each(function () { //input type Text tag validation
            // alert('hi')
            let element = $(this);
            var field_max = $(this).attr('field_max');
            let val = $(this).val();
            if (val.length > 50) {
                isValid = false;
                element.addClass("is-invalid");
                element.after(`<span class="text-danger error-message">` + field_max + `</span>`);
            }

        });
        return isValid;
    }


});
