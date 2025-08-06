@extends('layouts/layoutMaster')

@section('title', 'Events')

<!-- Vendor Styles -->
@section('vendor-style')
    @vite(['resources/assets/vendor/libs/flatpickr/flatpickr.scss', 'resources/assets/vendor/libs/select2/select2.scss', 'resources/assets/vendor/libs/jquery-timepicker/jquery-timepicker.scss', 'resources/assets/vendor/libs/pickr/pickr-themes.scss', 'resources/assets/vendor/libs/animate-css/animate.scss', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss', 'resources/assets/vendor/libs/spinkit/spinkit.scss'])

@endsection

<!-- Vendor Scripts -->
@section('vendor-script')
    @vite(['resources/assets/vendor/js/dropdown-hover.js', 'resources/assets/vendor/js/mega-dropdown.js', 'resources/assets/vendor/libs/cleavejs/cleave.js', 'resources/assets/vendor/libs/cleavejs/cleave-phone.js', 'resources/assets/vendor/libs/moment/moment.js', 'resources/assets/vendor/libs/flatpickr/flatpickr.js', 'resources/assets/vendor/libs/select2/select2.js', 'resources/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js', 'resources/assets/vendor/libs/pickr/pickr.js', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.js', 'resources/assets/vendor/libs/block-ui/block-ui.js'])
@endsection

@section('page-style')
    <style>
        .form-mandatory:after {
            content: " *";
            color: red;
        }
    </style>
@endsection

@section('content')

    <div class="card mb-6">
        <h5 class="card-header">Fill up Event Details - Create</h5>
        <form class="card-body form-block" id="eventcreatedata">
            @csrf
            <div class="row g-6">
                <div class="col-md-6">
                    <label class="form-label form-mandatory" for="event_name">Event Name</label>
                    <input type="text" id="event_name" class="form-control" name="event_name" />
                </div>
                <div class="col-md-6">
                    <label class="form-label form-mandatory" for="email">Select your Email</label>
                    <select id="email" name="email" class="select2 form-select" data-allow-clear="true">
                        <option value="">Select</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->email }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label form-mandatory" for="event_start">Event Registrartion Start Date</label>
                    <input type="text" id="event_start" name="event_start" class="form-control dob-picker"
                        placeholder="YYYY-MM-DD" />
                </div>
                <div class="col-md-2">
                    <label class="form-label form-mandatory" for="event_end">Event Registrartion End Date</label>
                    <input type="text" id="event_end" name="event_end" class="form-control dob-picker"
                        placeholder="YYYY-MM-DD" />
                </div>
                <div class="col-md-3">
                    <label class="form-label form-mandatory" for="event_date_time">Event Date & Time</label>
                    <input type="text" class="form-control flatpickr-input active" placeholder="YYYY-MM-DD HH:MM"
                        id="event_date_time" name="event_date_time" readonly="readonly">
                </div>
                <div class="col-md-5">
                    <label class="form-label form-mandatory" for="timezone">TimeZone</label>
                    <select id="timezone" name="timezone" class="select2 form-select" data-allow-clear="true">
                        <option value="">Select</option>
                        @foreach ($timezones as $timezone)
                            <option value="{{ $timezone->id }}">{{ $timezone->label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="event_banner" class="form-label form-mandatory">Upload Event Banner (max size - 650*300,
                        type - jpg, png)</label>
                    <input class="form-control" type="file" id="event_banner" name="event_banner">
                </div>
                <div class="col-md-6">
                    <label class="form-label form-mandatory" for="event_venue">Venue</label>
                    <input type="text" id="event_venue" class="form-control" name="event_venue" />
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="event_venue_embed">Embed Code (optional)</label>
                    <textarea type="text" id="event_venue_embed" class="form-control" name="event_venue_embed"></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label form-mandatory" for="event_country">Country</label>
                    <select id="event_country" name="event_country" class="select2 form-select" data-allow-clear="true">
                        <option value="">Select</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label form-mandatory" for="event_city">City</label>
                    <input type="text" id="event_city" name="event_city" class="form-control" />
                </div>
                <div class="col-md-3">
                    <label class="form-label form-mandatory" for="event_website">Website</label>
                    <input type="text" id="event_website" name="event_website" class="form-control" />
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="colour_code">Colour Code</label>
                    <input type="text" id="colour_code" name="colour_code" class="form-control"
                        placeholder="eg - #435500" />
                </div>
                <div class="col-md-6">
                    <label class="form-label form-mandatory" for="alert_type">Alert Type</label>
                    <!-- <div class="col-md p-6"> -->
                    <div class="form-check form-check-primary  mt-4">
                        <input name="alert_type" class="form-check-input" type="radio" value="bootstrap"
                            id="customRadioSuccess" checked>
                        <label class="form-check-label" for="customRadioSuccess">Bootstrap</label>
                    </div>
                    <div class="form-check form-check-success">
                        <input name="alert_type" class="form-check-input" type="radio" value="swal"
                            id="customRadioPrimary">
                        <label class="form-check-label" for="customRadioPrimary">Swal</label>
                    </div>

                    <!-- </div> -->
                </div>
                <div class="col-md-6">
                    <label class="form-label form-mandatory" for="event_status">Event Status</label>
                    <!-- <div class="col-md p-6"> -->
                    <div class="form-check form-check-primary mt-4">
                        <input name="event_status" class="form-check-input" type="radio" value="1"
                            id="customRadioPrimary" checked>
                        <label class="form-check-label" for="customRadioPrimary"> In-progress </label>
                    </div>
                    <div class="form-check form-check-success">
                        <input name="event_status" class="form-check-input" type="radio" value="2"
                            id="customRadioSuccess">
                        <label class="form-check-label" for="customRadioSuccess"> Live </label>
                    </div>
                    <div class="form-check form-check-info">
                        <input name="event_status" class="form-check-input" type="radio" value="3"
                            id="customRadioInfo">
                        <label class="form-check-label" for="customRadioInfo"> Approved & Live </label>
                    </div>
                    <div class="form-check form-check-warning">
                        <input name="event_status" class="form-check-input" type="radio" value="4"
                            id="customRadioWarning" disabled>
                        <label class="form-check-label" for="customRadioWarning"> Ended </label>
                    </div>
                    <!-- </div> -->
                </div>
                <div class="col-md-6" id="embedMaps">
                </div>
            </div>
            <div class="pt-6">
                <button type="submit" class="btn btn-primary me-3">Submit</button>
                <a href="{{ url('/events') }}" class="btn btn-label-secondary">Back</a>
            </div>
        </form>
    </div>



    <!-- </div> -->
    <!--/ Card layout -->
@endsection

@section('page-script')
    @vite(['resources/assets/js/form-layouts.js'])
    @vite(['resources/assets/js/ui-navbar.js'])
    @vite(['resources/assets/js/forms-pickers.js'])

    <script type="module">
        $(document).ready(function() {
            $('#eventcreatedata').on('submit', function(e) {
                e.preventDefault(); // Prevent default form submission

                let formSection = $('.form-block');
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
                    url: "{{ url('/events/store') }}", // Laravel route
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        // Clear previous errors
                        $('.is-invalid').removeClass('is-invalid');
                        $('.error-message').remove();
                    },
                    success: function(response) {
                        const location = $('#event_venue').val();
                        const $iframe = $('<iframe>', {
                            src: `https://www.google.com/maps?q=${location}&output=embed`,
                            width: 600,
                            height: 450,
                            style: 'border:0;',
                            allowfullscreen: '',
                            loading: 'lazy',
                            referrerpolicy: 'no-referrer-when-downgrade'
                        });

                        $('#embedMaps').html($iframe);

                        form[0].reset();
                        formSection.unblock();
                        Swal.fire({
                            title: 'Good job!',
                            text: response.message || 'Event Created!',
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
                                window.location.href =
                                    "{{ url('/events') }}"; // Redirect to the desired page
                            }
                        });
                        // Reset Select2 fields properly
                        $('.select2-hidden-accessible').val(null).trigger('change');
                    },
                    error: function(xhr) {
                        formSection.unblock();
                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function(key, value) {
                            let field = $('#' + key);

                            // Add "is-invalid" class to highlight the field
                            field.addClass("is-invalid");

                            if (field.hasClass("select2-hidden-accessible")) {
                                // For Select2 fields, add error message below Select2
                                field.siblings('.select2-container').find(
                                    '.select2-selection').addClass("is-invalid");
                                field.parent().append(
                                    `<span class="text-danger error-message">${value[0]}</span>`
                                );
                            } else {
                                // Regular input fields
                                field.after(
                                    `<span class="text-danger error-message">${value[0]}</span>`
                                );
                            }
                        });
                    }
                });
            });

            $(document).on('input change', 'input, select, textarea', function() {
                $(this).removeClass("is-invalid").next(".error-message").remove();
            });
            $(document).on("change", ".select2-hidden-accessible", function() {
                $(this).siblings('.select2-container').find('.select2-selection').removeClass("is-invalid");
                $(this).parent().find(".error-message").remove();
            });


        });
    </script>
@endsection
