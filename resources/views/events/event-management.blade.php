@extends('layouts/layoutMaster')

@section('title', 'Events')

<!-- Vendor Styles -->
@section('vendor-style')
@vite([
'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
'resources/assets/vendor/libs/select2/select2.scss',
'resources/assets/vendor/libs/jquery-timepicker/jquery-timepicker.scss',
'resources/assets/vendor/libs/pickr/pickr-themes.scss',
'resources/assets/vendor/libs/animate-css/animate.scss',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
'resources/assets/vendor/libs/spinkit/spinkit.scss'
])
@endsection

<!-- Vendor Scripts -->
@section('vendor-script')
@vite([
'resources/assets/vendor/js/dropdown-hover.js',
'resources/assets/vendor/js/mega-dropdown.js',
'resources/assets/vendor/libs/cleavejs/cleave.js',
'resources/assets/vendor/libs/cleavejs/cleave-phone.js',
'resources/assets/vendor/libs/moment/moment.js',
'resources/assets/vendor/libs/flatpickr/flatpickr.js',
'resources/assets/vendor/libs/select2/select2.js',
'resources/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js',
'resources/assets/vendor/libs/pickr/pickr.js',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
'resources/assets/vendor/libs/block-ui/block-ui.js'
])
@endsection

@section('page-style')
<style>
  .form-mandatory:after {
    content: " *";
    color: red;
  }

  .custom-img-fit {
    max-width: 100%;
    height: auto;
    display: block;
  }
</style>
@endsection

@section('content')
<div class="row g-6">
  <div class="col-12">
    <div class="card">
      <nav class="navbar navbar-example navbar-expand-lg bg-light" style="z-index: 21">
        <div class="container-fluid">
          <a class="navbar-brand" href="{{ url('/events/events-manage/'.$event->id) }}">Event Details</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-ex-14">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbar-ex-14">
            <ul class="navbar-nav me-auto">
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false">Dropdown</a>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="javascript:void(0)">Form Data</a>
                  <a class="dropdown-item" href="javascript:void(0)">Manage Event</a>
                  <a class="dropdown-item" href="javascript:void(0)">Marketing & Campaigns</a>
                </div>
              </li>
              <li class="nav-item mega-dropdown">
                <a class="nav-link dropdown-toggle navbar-ex-14-mega-dropdown mega-dropdown" href="javascript:void(0);" aria-expanded="false" data-bs-toggle="mega-dropdown">Mega</a>
                <div class="dropdown-menu px-4 py-0">
                  <div class="row row-bordered">
                    <div class="col-sm-6 col-lg p-4">
                      <h6 class="m-2">Applications</h6>
                      <ul class="nav flex-column">
                        <li class="nav-item">
                          <a class="nav-link mega-dropdown-link" href="{{ url('events/' . $event->id .'/tickets/') }}"><i class="tf-icons bx bx-envelope"></i> Tickets</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link mega-dropdown-link" href="{{ url('events/' . $event->id .'/marketing/') }}"><i class="tf-icons bx bx-envelope"></i> Marketing Campaigns</a>
                        </li>
                      </ul>
                    </div>
                    <div class="col-sm-6 col-lg p-4">
                      <h6 class="m-2">Useful Links</h6>
                      <ul class="nav flex-column">
                        <li class="nav-item">
                          <a class="nav-link mega-dropdown-link" href="{{ url('events/' . $event->id .'/profession/') }}">Profession</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link mega-dropdown-link" href="{{ url('events/' . $event->id .'/session_timing/') }}">Session</a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </div>
  </div>
</div>
<div class="card mb-6">
  <h5 class="card-header">{{$event->eventName}} - Edit</h5>
  <form class="card-body form-block" id="eventupdatedata">
    @csrf
    <input type="hidden" name="_method" value="PUT"> <!-- Laravel recognizes this -->
    <input type="hidden" name="event_id" id="event_id" value="{{ $event->id }}">
    <div class="row g-6">
      <div class="col-md-6">
        <label class="form-label form-mandatory" for="event_name">Event Name</label>
        <input type="text" id="event_name" class="form-control" name="event_name" value="{{$event->eventName}}" />
      </div>
      <div class="col-md-6">
        <label class="form-label form-mandatory" for="email">Select your Email</label>
        <select id="email" name="email" class="select2 form-select" data-allow-clear="true">
          <option value="">Select</option>
          @foreach($users as $user)
          <option value="{{ $user->id }}" @if($event->eventEmail == $user->id) {{'selected'}} @endif >{{ $user->email }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label form-mandatory" for="event_start">Event Registrartion Start Date</label>
        <input type="text" id="event_start" name="event_start" class="form-control dob-picker" placeholder="YYYY-MM-DD" value="{{$event->startDate}}" />
      </div>
      <div class="col-md-2">
        <label class="form-label form-mandatory" for="event_end">Event Registrartion End Date</label>
        <input type="text" id="event_end" name="event_end" class="form-control dob-picker" placeholder="YYYY-MM-DD" value="{{$event->endDate}}" />
      </div>
      <div class="col-md-3">
        <?php
        $created = convertFromUTC($event->eventDateTime, $time_zone->label);
        ?>
        <label class="form-label form-mandatory" for="event_date_time">Event Date & Time</label>
        <input type="text" class="form-control flatpickr-input active" placeholder="YYYY-MM-DD HH:MM" id="event_date_time" name="event_date_time" readonly="readonly" value="{{$created}}">
      </div>
      <div class="col-md-5">
        <label class="form-label form-mandatory" for="timezone">TimeZone</label>
        <select id="timezone" name="timezone" class="select2 form-select" data-allow-clear="true">
          <option value="">Select</option>
          @foreach($timezones as $timezone)
          <option value="{{ $timezone->id }}" @if($event->timeZone == $timezone->id) {{'selected'}} @endif >{{ $timezone->label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label for="event_banner" class="form-label form-mandatory">Upload Event Banner (max size - 650*300, type - jpg, png)</label>
        <input class="form-control" type="file" id="event_banner" name="event_banner">
      </div>
      <div class="col-md-3">
        @if(isset($event->eventImage) && file_exists(storage_path('app/public/event_images/' . $event->eventImage)))
        <img src="{{ asset('storage/event_images/' . $event->eventImage) }}" class="custom-img-fit" alt="Event Image">
        @endif
      </div>
      <div class="col-md-6">
        <label class="form-label form-mandatory" for="event_venue">Venue</label>
        <input type="text" id="event_venue" class="form-control" name="event_venue" value="{{$event->venue}}" />
      </div>
      <div class="col-md-6">
        <label class="form-label" for="event_venue_embed">Embed Code (optional)</label>
        <textarea type="text" id="event_venue_embed" class="form-control" name="event_venue_embed"></textarea>
      </div>
      <div class="col-md-3">
        <label class="form-label form-mandatory" for="event_country">Country</label>
        <select id="event_country" name="event_country" class="select2 form-select" data-allow-clear="true">
          <option value="">Select</option>
          @foreach($countries as $country)
          <option value="{{ $country->id }}" @if($event->country == $country->id) {{'selected'}} @endif >{{ $country->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label form-mandatory" for="event_city">City</label>
        <input type="text" id="event_city" name="event_city" class="form-control" value="{{$event->city}}" />
      </div>
      <div class="col-md-3">
        <label class="form-label form-mandatory" for="event_website">Website</label>
        <input type="text" id="event_website" name="event_website" class="form-control" value="{{$event->website}}" />
      </div>
      <div class="col-md-3">
        <label class="form-label" for="colour_code">Colour Code</label>
        <input type="text" id="colour_code" name="colour_code" class="form-control" value="{{$event->colour_code}}" placeholder="eg - #435500" />
      </div>
      <div class="col-md-6">
        <label class="form-label form-mandatory" for="alert_type">Alert Type</label>
        <!-- <div class="col-md p-6"> -->
        <div class="form-check form-check-primary  mt-4">
          <input name="alert_type" class="form-check-input" type="radio" value="bootstrap" id="customRadioSuccess"  @if($event->alert_type == 'bootstrap') {{'checked'}} @endif>
          <label class="form-check-label" for="customRadioSuccess">Bootstrap</label>
        </div>
        <div class="form-check form-check-success">
          <input name="alert_type" class="form-check-input" type="radio" value="swal" id="customRadioPrimary" @if($event->alert_type == 'swal') {{'checked'}} @endif>
          <label class="form-check-label" for="customRadioPrimary">Swal</label>
        </div>

        <!-- </div> -->
      </div>
      <div class="col-md-6">
        <label class="form-label form-mandatory" for="event_status">Event Status</label>
        <!-- <div class="col-md p-6"> -->
        <div class="form-check form-check-primary mt-4">
          <input name="event_status" class="form-check-input" type="radio" value="1" id="customRadioPrimary" @if($event->eventStatus == 1) {{'checked'}} @endif>
          <label class="form-check-label" for="customRadioPrimary"> In-progress </label>
        </div>
        <div class="form-check form-check-success">
          <input name="event_status" class="form-check-input" type="radio" value="2" id="customRadioSuccess" @if($event->eventStatus == 2) {{'checked'}} @endif>
          <label class="form-check-label" for="customRadioSuccess"> Live </label>
        </div>
        <div class="form-check form-check-info">
          <input name="event_status" class="form-check-input" type="radio" value="3" id="customRadioInfo" @if($event->eventStatus == 3) {{'checked'}} @endif>
          <label class="form-check-label" for="customRadioInfo"> Approved & Live </label>
        </div>
        <div class="form-check form-check-warning">
          <input name="event_status" class="form-check-input" type="radio" value="4" id="customRadioWarning" @if($event->eventStatus == 4) {{'checked'}} @endif disabled>
          <label class="form-check-label" for="customRadioWarning"> Ended </label>
        </div>
        <!-- </div> -->
      </div>
      <div class="col-md-6" id="embedMaps">
        <iframe src = "https://www.google.com/maps?q={{$event->venue}}&output=embed",
        width= 300
        height= 250
        style= 'border:0;'
        allowfullscreen= ''
        loading= 'lazy'
        referrerpolicy= 'no-referrer-when-downgrade'></iframe>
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
    $('#eventupdatedata').on('submit', function(e) {
      e.preventDefault(); // Prevent default form submission

      let formSection = $('.form-block');
      let formData = new FormData(this); // Prepare form data
      let form = $(this);
      let eventId = $('#event_id').val();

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
        url: "{{ url('/events/update') }}/" + eventId, // Laravel route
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
          $('#embedMaps iframe').attr('src','https://www.google.com/maps?q={{$event->venue}}&output=embed')
          // Reset form after successful submission
          form[0].reset();
          formSection.unblock();
          // Show success message
          Swal.fire({
            title: 'Good job!',
            text: response.message || 'Event Updated!',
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
              window.location.href = "{{ url('/events/events-manage') }}/" + eventId; // Redirect to the desired page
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
              field.siblings('.select2-container').find('.select2-selection').addClass("is-invalid");
              field.parent().append(`<span class="text-danger error-message">${value[0]}</span>`);
            } else {
              // Regular input fields
              field.after(`<span class="text-danger error-message">${value[0]}</span>`);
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