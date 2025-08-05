@extends('layouts/layoutMaster')

@section('title', 'Marketing')


<!-- Vendor Styles -->
@section('vendor-style')
@vite([
'resources/assets/vendor/libs/select2/select2.scss',
'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss',
'resources/assets/vendor/libs/spinkit/spinkit.scss',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
'resources/assets/vendor/libs/flatpickr/flatpickr.scss'
])

@endsection

<!-- Vendor Scripts -->
@section('vendor-script')
@vite([
'resources/assets/vendor/libs/select2/select2.js',
'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js',
'resources/assets/vendor/libs/block-ui/block-ui.js',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
'resources/assets/vendor/libs/flatpickr/flatpickr.js'
])
@endsection

@section('page-style')
<style>
  .form-mandatory:after {
    content: " *";
    color: red;
  }

  .is-invalid {
    border-width: 2px;
    border-color: #ff3e1d !important;
  }

  .position-relative {
    margin-top: 1rem !important;
  }
</style>
@endsection
@section('content')

<!-- <div class="row"> -->
<div class="card">

  <h5 class="card-header">Schedule Campaign</h5>
  <form class="card-body form-block">
    <div class="row g-6">

      <div class="col-12 col-sm-12 col-md-4 col-lg-4">
        <span class="pb-1"><b>Campaign Name :</b> {{@$event_campaign->campaign_name}}
        </span>
      </div>
      <div class="col-12 col-sm-12 col-md-3 col-lg-3">
        <span class="pb-1"><b>Schedule Campaign :</b> <?php if (@$event_campaign->type == 1) {
                                                        echo 'SMS';
                                                      } else if (@$event_campaign->type == 2) {
                                                        echo 'Email';
                                                      } else if (@$event_campaign->type == 3) {
                                                        echo 'WhatsApp';
                                                      } ?>
        </span>

      </div>
      <div class="col-12 col-sm-12 col-md-5 col-lg-5">
        <span class="pb-1"><b>Schedule Campaign :</b> {{@$event_campaign->campaign_description}}
        </span>
      </div>
      <div class="col-12 col-sm-12 col-md-7 col-lg-7">
        <div class="row mb-4">
          <div class="col-12 col-sm-12 col-md-5 col-lg-5">
            <label class="form-label form-mandatory" for="status">Select Status</label>
            <select name="recipients_value" class="select2 form-select recipients_value" id="recipients_value" data-allow-clear="true">
              <option value="">Select</option>
              <option value="allconfirmedattendees" @if($event_campaign->receipient_status_type == 'allconfirmedattendees') {{'selected'}} @endif>Confirmed / Not Check-In Attendees</option>
              <option value="allincompleteattendees" @if($event_campaign->receipient_status_type == 'allincompleteattendees') {{'selected'}} @endif>Incomplete Attendees</option>
              <option value="allsubmittedattendees" @if($event_campaign->receipient_status_type == 'allsubmittedattendees') {{'selected'}} @endif>Pending Attendees</option>
              <option value="allcheckinattendees" @if($event_campaign->receipient_status_type == 'allcheckinattendees') {{'selected'}} @endif>Check In Attendees</option>
              <option value="allcanceledattendees" @if($event_campaign->receipient_status_type == 'allcanceledattendees') {{'selected'}} @endif>Canceled Attendees</option>
              <option value="allrejectedattendees" @if($event_campaign->receipient_status_type == 'allrejectedattendees') {{'selected'}} @endif>Regret Attendees</option>
            </select>
          </div>
          <div class="col-12 col-sm-12 col-md-7 col-lg-7">
            <label class="form-label form-mandatory" for="status">Select Ticket</label>
            <div class="demo-vertical-spacing">
              <!-- <label class="switch switch-square">
                  <input type="checkbox" class="switch-input" value="1" />
                  <span class="switch-toggle-slider">
                    <span class="switch-on">
                      <i class="bx bx-check"></i>
                    </span>
                    <span class="switch-off">
                      <i class="bx bx-x"></i>
                    </span>
                  </span>
                  <span class="switch-label">All</span>
                </label> -->
              <?php @$ticket_ids = json_decode(@$event_campaign->recipient_ticket_ids, true); ?>
              @foreach($tickets as $ticket)
              <label class="switch switch-square">
                <input type="checkbox" class="switch-input bulk-check" name="recipientsTickets[]" value="{{$ticket->id}}" <?php if ($ticket_ids && in_array(@$ticket->id, @$ticket_ids)) {
                                                                                                                            echo 'checked';
                                                                                                                          } ?> />
                <span class="switch-toggle-slider">
                  <span class="switch-on">
                    <i class="bx bx-check"></i>
                  </span>
                  <span class="switch-off">
                    <i class="bx bx-x"></i>
                  </span>
                </span>
                <span class="switch-label">{{$ticket->ticket_name}}</span>
              </label>
              @endforeach
            </div>

          </div>
        </div>
        <div class="row mt-2 mb-2">
          <?php if (@$event_campaign->type == 2) { ?>
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
              <div class="demo-inline-spacing">
                <label class="switch switch-primary" id="pass_1_attach" style="<?php if (@$event_campaign->add_pass_attachment == 0) {
                                                                                  echo 'display: none;';
                                                                                } ?>">
                  <input type="checkbox" class="switch-input pass_1" name="attach_pass" id="attach_pass" <?php if (@$event_campaign->add_pass_attachment == 1) {
                                                                                                            echo 'checked';
                                                                                                          } ?>>
                  <span class="switch-toggle-slider">
                    <span class="switch-on">
                      <i class="icon-base bx bx-check"></i>
                    </span>
                    <span class="switch-off">
                      <i class="icon-base bx bx-x"></i>
                    </span>
                  </span>
                  <span class="switch-label">Add Pass Attachment</span>
                </label>
                <?php if (!empty($event_campaign->email_custom_attachment_filename) && !empty($event_campaign->email_custom_attachment)) { ?>
                  <label class="switch switch-secondary">
                    <input type="checkbox" class="switch-input" name="attach_custom_pass" id="attach_custom_pass" <?php if ($event_campaign->add_custom_attachment == 1) {
                                                                                                                    echo 'checked';
                                                                                                                  } ?>>
                    <span class="switch-toggle-slider">
                      <span class="switch-on">
                        <i class="icon-base bx bx-check"></i>
                      </span>
                      <span class="switch-off">
                        <i class="icon-base bx bx-x"></i>
                      </span>
                    </span>
                    <span class="switch-label">Add Custom Attachment</span>
                  </label>
                <?php } ?>
              </div>
            </div>
          <?php } ?>
          <div class="col-12 col-sm-12 col-md-12 col-lg-12 mt-2 mb-2">
            <div class="demo-inline-spacing">
              <label class="switch">
                <input type="radio" class="switch-input" id="select_duration" name="select_duration" checked="" value="send_now" <?php if ($event_campaign->delivery_schedule_type == 'send_now') {
                                                                                                                                    echo 'checked';
                                                                                                                                  } ?>>
                <span class="switch-toggle-slider">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
                <span class="switch-label">Send Now</span>
              </label>

              <label class="switch">
                <input type="radio" class="switch-input" id="select_duration" name="select_duration" value="send_later" <?php if ($event_campaign->delivery_schedule_type == 'send_later') {
                                                                                                                          echo 'checked';
                                                                                                                        } ?>>
                <span class="switch-toggle-slider">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
                <span class="switch-label">Send Later</span>
              </label>
            </div>
          </div>
          <div class="col-12 col-sm-12 col-md-12 col-lg-12 mt-2 mb-2 send_later_div" style="display: none;">
            <label class="form-label form-mandatory" for="send_later_date_time">Date & Time</label>
            <input type="text" class="form-control flatpickr-input active send_later_date_time" placeholder="YYYY-MM-DD HH:MM" id="send_later_date_time" name="send_later_date_time" readonly="readonly">
          </div>

        </div>
      </div>
      <div class="col-12 col-sm-12 col-md-5 col-lg-5">
        <button type="button" class="btn btn-label-info mt-2 me-2 preview_count" id="preview_count">Preview Delegates</button>
        <button type="button" class="btn btn-label-warning mt-2 me-2 test_campaign" id="test_campaign">Test Campaign</button>

        <div class="form-entries-table"></div>
        <div class="card-datatable table-responsive preview_table" style="display: none;">
          <table id="example" class="display form-data table border-top" width="100%">
            <thead>
              <tr>
                <th width="20%">Serial No</th>
                <th width="50%">Email</th>
                <th width="30%">Mobile</th>
              </tr>
            </thead>
          </table>
        </div>
        <div class="card-body test_campaign_div" style="display: none;">
          <div class="row test_campaign_form_block">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
              <label class="form-label form-mandatory" for="status">Select an option</label>
              <select name="test_campaign_data[]" class="select2 form-select test_campaign_data" id="test_campaign_data" multiple>
              </select>
            </div>
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
              <div class="mt-4 mb-4 pt-6 text-center">
                <button type="button" class="btn rounded-pill btn-success me-3 send_test_campaign" id="send_test_campaign">Send Test Campaign</button>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
    <div class=" mt-4 mb-4 pt-6 text-center">
      <?php if (@$event_campaign->status == 2) { ?>
        This Campaign is already sent. Please Create New Campaign
      <?php } else { ?>
        <input type="hidden" id="campaign_id" name="campaign_id" value="{{$event_campaign->id}}">
        <input type="hidden" id="event_id" name="event_id" value="{{$event_id}}">
        <input type="hidden" id="campaign_type" name="campaign_type" value="{{$event_campaign->type}}">
        <button type="button" class="btn rounded-pill btn-success me-3" id="schedule">Send</button>

      <?php } ?>
      <a href="{{ url('/events/' . $event_id . '/marketing') }}" type="button" class="btn rounded-pill btn-secondary me-2">Back</a>
    </div>
  </form>
</div>
<!-- </div> -->






<!-- </div> -->
<!--/ Card layout -->
@endsection

@section('page-script')
<script type="module">
  $(document).ready(function() {
    const datetime = document.querySelector('#send_later_date_time');
    if (datetime) {
      datetime.flatpickr({
        enableTime: true,
        dateFormat: 'Y-m-d H:i'
      });
    }

    // $('#pass_1_attach').hide();

    var select2 = $('.select2');
    if (select2.length) {
      select2.each(function() {
        var $this = $(this);
        $this.wrap('<div class="position-relative"></div>').select2({
          placeholder: 'Select value',
          dropdownParent: $this.parent()
        });
      });
    }

    $('input[name="select_duration"]').on('change', function() {
      $('#send_later_date_time').val('');
      if ($(this).val() == 'send_later') {
        $('.send_later_div').show();
      } else {
        $('.send_later_div').hide();
      }
    });

    $('.recipients_value').on('change', function() {
      $('.pass_1').prop('checked', false);
      let recipients_value = this.value;
      if (recipients_value == 'allconfirmedattendees') {
        $('#pass_1_attach').show();
      } else {
        $('#pass_1_attach').hide();
      }
    });


    var campaign_type = $('#campaign_type').val();
    if (campaign_type == 1 || campaign_type == 3) {
      let type = 'Mobile Number';
    } else if (campaign_type == 2) {
      let type = 'Email ID';
    }

    $('.preview_count').on('click', function() {

      $('.test_campaign_div').hide();
      $('.is-invalid').removeClass('is-invalid');
      $('.error-message').remove();
      var recipients_value = $('#recipients_value').val();
      var event_id = $('#event_id').val();
      const tickets = [];
      $('.bulk-check:checkbox:checked').each(function() {
        tickets.push($(this).val());
      });
      if (validateFields() == true) {
        $.ajax({
          url: "/events/" + event_id + "/marketing/preview_emails",
          type: 'POST',
          dataType: "json",
          data: {
            "recipients_value": recipients_value,
            "ticket_id": tickets,
            "event_id": event_id,
            "_token": "{{ csrf_token() }}",
          },
          beforeSend: function() {
            // $(".tooltip").removeClass('show');
            // $(".tooltip").addClass('hide');
            $('.form-entries-table').html('<div class="progress1 text-center col-md-12"><div class="loader"></div><div class="pt-1">Loading...</div></div>');
          },
          success: function(response) {
            $(".preview_table").css("display", "block")
            $('.form-entries-table').html('');
            $('#example').DataTable().destroy();
            $('#example').dataTable({
              "aaData": response,
              "columns": [{
                  "data": "serial_no"
                },
                {
                  "data": "email"
                },
                {
                  "data": "phone"
                }
              ]
            })
          }
        });
      }
    });


    $('.test_campaign').on('click', function() {
      $('.preview_table').hide();
      $('.is-invalid').removeClass('is-invalid');
      $('.error-message').remove();
      var recipients_value = $('#recipients_value').val();
      var event_id = $('#event_id').val();
      const tickets = [];
      $('.bulk-check:checkbox:checked').each(function() {
        tickets.push($(this).val());
      });
      if (validateFields() == true) {
        $.ajax({
          url: "/events/" + event_id + "/marketing/get_test_campaign_data",
          type: 'POST',
          dataType: "json",
          data: {
            "recipients_value": recipients_value,
            "ticket_id": tickets,
            "event_id": event_id,
            "campaign_type": campaign_type,
            "_token": "{{ csrf_token() }}",
          },
          beforeSend: function() {
            // $(".tooltip").removeClass('show');
            // $(".tooltip").addClass('hide');
            $('.form-entries-table').html('<div class="progress1 text-center col-md-12"><div class="loader"></div><div class="pt-1">Loading...</div></div>');
          },
          success: function(response) {
            $(".test_campaign_div").css("display", "block")
            $('.form-entries-table').html('');
            $('.test_campaign_data').empty();
            $.each(response, function(key, val) {
              if (campaign_type == 1 || campaign_type == 3) {
                $('#test_campaign_data').append(
                  $('<option>', {
                    value: val.id,
                    text: val.phone
                  })
                );
              } else if (campaign_type == 2) {
                $('#test_campaign_data').append(
                  $('<option>', {
                    value: val.id,
                    text: val.email
                  })
                );
              }
            });
          }
        });
      }
    });

    $('#schedule').on('click', function() {
      $('.is-invalid').removeClass('is-invalid');
      $('.error-message').remove();
      var recipients_value = $('#recipients_value').val();
      var event_id = $('#event_id').val();
      const tickets = [];
      $('.bulk-check:checkbox:checked').each(function() {
        tickets.push($(this).val());
      });
      if (validateFields() == true) {
        let formSection = $('.form-block');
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
        // alert('hi')
        $.ajax({
          url: "/events/" + event_id + "/marketing/send_campaign", // Laravel route
          type: 'POST',
          dataType: "json",
          data: {
            "recipients_value": recipients_value,
            "ticket_id": tickets,
            "event_id": event_id,
            "campaign_type": campaign_type,
            "select_duration": $('input[name="select_duration"]:checked').val(),
            "send_later_date_time": $('.send_later_date_time').val(),
            "campaign_id": $('#campaign_id').val(),
            "attach_pass": $('#attach_pass').is(':checked') ? 1 : 0,
            "attach_custom_pass": $('#attach_custom_pass').is(':checked') ? 1 : 0,
            "_token": "{{ csrf_token() }}",
          },
          beforeSend: function() {
            // Clear previous errors
            $('.is-invalid').removeClass('is-invalid');
            $('.error-message').remove();
          },
          success: function(response) {

            formSection.unblock();
            // Show success message
            Swal.fire({
              title: 'Good job!',
              text: response.message || 'Campaign Scheduled!',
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
                window.location.href = "/events/" + event_id + "/marketing/"; // Redirect to the desired page
              }
            });
            // Reset Select2 fields properly
            $('.select2-hidden-accessible').val(null).trigger('change');
          },
          error: function(xhr) {
            formSection.unblock();
            if (xhr.status === 500) {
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
      }
    });

    $('#send_test_campaign').on('click', function() {
      // alert($('#attach_pass').is(':checked') ? 1 : 0)
      $('.is-invalid').removeClass('is-invalid');
      $('.error-message').remove();
      var recipients_value = $('#recipients_value').val();
      var event_id = $('#event_id').val();
      const tickets = [];
      $('.bulk-check:checkbox:checked').each(function() {
        tickets.push($(this).val());
      });
      let selected_datas = $('#test_campaign_data').val();

      if (!selected_datas || selected_datas.length === 0) {
        $('.test_campaign_data').addClass("is-invalid");
        $('.test_campaign_data').siblings('.select2-container').find('.select2-selection').addClass("is-invalid");
        $('.test_campaign_data').parent().append(`<span class="text-danger error-message">Please Select at least one.</span>`);
        return false;
      }
      if (validateFields() == true) {
        let formSection = $('.test_campaign_form_block');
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
        // alert('hi')
        $.ajax({
          url: "/events/" + event_id + "/marketing/send_test_campaign", // Laravel route
          type: 'POST',
          dataType: "json",
          data: {
            "recipients_value": recipients_value,
            "ticket_id": tickets,
            "event_id": event_id,
            "campaign_type": campaign_type,
            "select_duration": 'test_campaign',
            "attach_pass": $('#attach_pass').is(':checked') ? 1 : 0,
            "attach_custom_pass": $('#attach_custom_pass').is(':checked') ? 1 : 0,
            "ids": $('#test_campaign_data').val(),
            "campaign_id": $('#campaign_id').val(),
            "_token": "{{ csrf_token() }}",
          },
          beforeSend: function() {
            // Clear previous errors
            $('.is-invalid').removeClass('is-invalid');
            $('.error-message').remove();
          },
          success: function(response) {

            formSection.unblock();
            // Show success message
            Swal.fire({
              title: 'Good job!',
              text: response.message || 'Test Campaign Sent!',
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
                $('.test_campaign_data').empty();
                $(".test_campaign_div").hide()
              }
            });
            // Reset Select2 fields properly
            $('.select2-hidden-accessible').val(null).trigger('change');
          },
          error: function(xhr) {
            formSection.unblock();
            if (xhr.status === 500) {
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
      }
    });

    function validateFields() {
      let isValid = true;
      var recipients_value = $('#recipients_value').val();
      var event_id = $('#event_id').val();
      const tickets = [];
      $('.bulk-check:checkbox:checked').each(function() {
        tickets.push($(this).val());
      });
      if (recipients_value == "") {
        isValid = false;
        let field = $('#recipients_value');
        field.addClass("is-invalid");
        field.siblings('.select2-container').find('.select2-selection').addClass("is-invalid");
        field.parent().append(`<span class="text-danger error-message">Please Select Status</span>`);
      }
      if (tickets.length == 0) {
        isValid = false;
        let field = $('.demo-vertical-spacing');
        $('.bulk-check').addClass("is-invalid");
        field.after(`<span class="text-danger error-message">Please Select Ticket</span>`);
      }
      return isValid;
    }
  });
</script>
@endsection