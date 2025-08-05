@extends('layouts/layoutMaster')

@section('title', 'DataTables - Advanced Tables')

<!-- Vendor Styles -->
@section('vendor-style')
@vite([
'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss',
'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
'resources/assets/vendor/libs/animate-css/animate.scss',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
'resources/assets/vendor/libs/spinkit/spinkit.scss',
'resources/assets/vendor/libs/select2/select2.scss',
'resources/assets/vendor/libs/bootstrap-select/bootstrap-select.scss',
])
@endsection

<!-- Vendor Scripts -->
@section('vendor-script')
@vite([
'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js',
'resources/assets/vendor/libs/moment/moment.js',
'resources/assets/vendor/libs/flatpickr/flatpickr.js',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
'resources/assets/vendor/libs/block-ui/block-ui.js',
'resources/assets/vendor/libs/select2/select2.js',
'resources/assets/vendor/libs/bootstrap-select/bootstrap-select.js',
])
@endsection
@section('page-style')
<style>
  /* .card-body {
    position: sticky;
    top: 78px;
    z-index: 20;
    background: #fff;
    padding: 0.5rem !important;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
  } */

  div.dataTables_wrapper div.dataTables_length,
  div.dataTables_wrapper .dataTables_filter {
    margin-top: 0.5rem;
    margin-bottom: 0.5rem;
  }
</style>
@endsection

@section('content')
<!-- Responsive Datatable -->
<div class="card">
  <div class="card-body">
    <div class="d-flex align-items-center gap-3">
      <h5 class="mb-0">Form Data</h5>

      <div class="btn-group">
        <button type="button" class="btn btn-label-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          Status Filter
        </button>

        <ul class="dropdown-menu p-3" style="max-height: 300px; overflow-y: auto;">
          <li><label class="form-check">
              <input class="form-check-input status-filter" type="checkbox" value="4">
              <span class="form-check-label">Cancelled</span>
            </label></li>

          <li><label class="form-check">
              <input class="form-check-input status-filter" type="checkbox" value="5">
              <span class="form-check-label">CheckedIn</span>
            </label></li>

          <li><label class="form-check">
              <input class="form-check-input status-filter" type="checkbox" value="6">
              <span class="form-check-label">Checkout</span>
            </label></li>

          <li><label class="form-check">
              <input class="form-check-input status-filter" type="checkbox" value="2">
              <span class="form-check-label">Confirmed</span>
            </label></li>

          <li><label class="form-check">
              <input class="form-check-input status-filter" type="checkbox" value="0">
              <span class="form-check-label">InComplete</span>
            </label></li>

          <li><label class="form-check">
              <input class="form-check-input status-filter" type="checkbox" value="1">
              <span class="form-check-label">Pending</span>
            </label></li>

          <li><label class="form-check">
              <input class="form-check-input status-filter" type="checkbox" value="3">
              <span class="form-check-label">Rejected</span>
            </label></li>

          <li><label class="form-check">
              <input class="form-check-input status-filter" type="checkbox" value="7">
              <span class="form-check-label">Blocked</span>
            </label></li>
        </ul>
      </div>
      <div class="btn-group">
        <button type="button" class="btn btn-label-secondary dropdown-toggle action_button" data-bs-toggle="dropdown" aria-expanded="false">Action</button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item action" href="javascript:void(0);" data-action="approve" data-label="Approve">Approve</a></li>
          <li><a class="dropdown-item action" href="javascript:void(0);" data-action="reject" data-label="Reject">Reject</a></li>
          <li><a class="dropdown-item action" href="javascript:void(0);" data-action="resend-notification" data-label="Resend Notification">Resend Notification</a></li>
          <li><a class="dropdown-item action" href="javascript:void(0);" data-action="delete" data-label="Delete">Delete</a></li>
          <li><a class="dropdown-item action" href="javascript:void(0);" data-action="regenerate-ticket-pass" data-label="Regenerate Ticket Pass">Regenerate Ticket Pass</a></li>
          <li><a class="dropdown-item action" href="javascript:void(0);" data-action="bulk-download-pass2" data-label="Bulk Download Pass2">Bulk Download Pass2</a></li>
        </ul>
      </div>
      <div class="btn-group">
        <button type="button" class="btn btn-label-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Tickets</button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="javascript:void(0);">Action</a></li>
          <li><a class="dropdown-item" href="javascript:void(0);">Another action</a></li>
          <li><a class="dropdown-item" href="javascript:void(0);">Something else here</a></li>
        </ul>
      </div>
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <table class="form-data table border-top">
      <thead>
        <tr>
          <th></th>
          <th>S No.</th>
          <th>Name</th>
          <th>Email</th>
          <th>Designation</th>
          <th>Organization</th>
          <th>Profession</th>
          <th>Session</th>
          <th>Mobile</th>
          <th>Address</th>
          <th>City</th>
          <th>Country</th>
          <th>PinCode</th>
          <th></th>
        </tr>
      </thead>
      <tfoot>
        <tr>
          <th></th>
          <th>Serial No.</th>
          <th>Name</th>
          <th>Email</th>
          <th>Designation</th>
          <th>Organization</th>
          <th>Profession</th>
          <th>Session</th>
          <th>Mobile</th>
          <th>Address</th>
          <th>City</th>
          <th>Country</th>
          <th>PinCode</th>
          <th></th>
        </tr>
      </tfoot>
    </table>
  </div>
  <div class="modal fade action-modal" id="action-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content action-form">
        <div class="modal-header">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <h5 class="text-center" id="action-header"></h5>
            <p class="text-center" id="action-count"></p>
            <p class="text-center" id="action-message"></p>
          </div>
          <div class="row" id="action-checkbox">
            <div class="col-12 col-sm-12 col-md-4 h-100 d-flex align-items-center justify-content-center">
              <input type="checkbox" class="ml-2 data" id="sendSMS" value="send_sms" autocomplete="off">&nbsp; <label for="sendSMS">Send SMS (1.82)</label>
            </div>
            <div class="col-12 col-sm-12 col-md-4 h-100 d-flex align-items-center justify-content-center">
              <input type="checkbox" class="ml-2 data" id="sendEmail" value="send_email" autocomplete="off">&nbsp; <label for="sendEmail">Send Email</label>
            </div>
            <div class="col-12 col-sm-12 col-md-4 h-100 d-flex align-items-center justify-content-center">
              <input type="checkbox" class="ml-2 data" id="sendWhatsapp" value="send_whatsapp" autocomplete="off">&nbsp; <label for="sendWhatsapp">Send Whatsapp (0.29)</label>
            </div>
          </div>
        </div>
        <div class="modal-footer h-100 d-flex align-items-center justify-content-center">
          <input type="hidden" id="action-status-value" class="action-status-value">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary action-yes" id="action-yes">Yes</button>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="edit_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel4">Edit Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form class="form_step_2" id="form_step_2">
            <div class="row g-6">
              <div class="col-12 col-sm-12 col-md-2 col-lg-2">
                <label class="form-label" for="title">Title</label>
                <select class="title-select2 select_tag_required" name="title" field_name="Title" id="title">
                  <option value="" selected disabled>Select Title</option>
                  <option value="Mr.">Mr.</option>
                  <option value="Mrs.">Mrs.</option>
                  <option value="Ms.">Ms.</option>
                  <option value="Dr.">Dr.</option>
                  <option value="Prof.">Prof.</option>
                </select>
              </div>
              <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                <label class="form-label" for="first-name">First Name</label>
                <input type="text" id="first-name" class="form-control text_required" field_name="First Name" name="first-name" placeholder="Enter First Name" />
              </div>
              <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                <label class="form-label" for="last-name">Last Name</label>
                <input type="text" id="last-name" class="form-control text_required" field_name="Last Name" name="last-name" placeholder="Enter Last Name" />
              </div>
              <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                <label class="form-label" for="designation">Designation</label>
                <input type="text" id="designation" class="form-control text_required" field_name="Designation" name="designation" placeholder="Enter Designation" />
              </div>
              <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                <label class="form-label" for="organization">Organization</label>
                <input type="text" id="organization" class="form-control text_required" field_name="Organization" name="organization" placeholder="Enter Organization" />
              </div>
              <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                <label class="form-label" for="address">Address</label>
                <input type="text" id="address" class="form-control text_required" field_name="Address" name="address" placeholder="Enter Address" />
              </div>
              <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                <label class="form-label" for="city">City</label>
                <input type="text" id="city" class="form-control text_required" field_name="City" name="city" placeholder="Doe" />
              </div>

              <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                <label class="form-label" for="country">Country</label>
                <select class="country select_tag_required" field_name="Country" id="country" name="country">
                  <option value="" selected disabled>Select Country</option>
                  @foreach($country as $row)
                  <option value="{{ $row->id }}" telephone_code="{{ $row->telephone_code }}">{{ $row->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                <label class="form-label" for="pincode">Pin Code</label>
                <input type="text" id="pincode" class="form-control text_required" field_name="Pin Code" name="pincode" placeholder="Enter Pin Code" />
              </div>
              <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                <label class="form-label" for="landline">Landline</label>
                <input type="text" id="landline" class="form-control text_required" field_name="Landline" name="landline" placeholder="Enter Landline" />
              </div>
              <div class="col-12 col-sm-12 col-md-7 col-lg-7">
                <label class="form-label" for="telephone_code">Mobile Number</label>
                <div class="row g-2 align-items-start">
                  <div class="col-12 col-md-4">
                    <select class="telephone_code select_tag_required" name="telephone_code" field_name="Country Code" id="telephone_code">
                      <option value="" selected disabled>Select Telephone Code</option>
                      @foreach($country as $row)
                      <option value="{{ $row->telephone_code }}">{{ $row->telephone_code . ' ' . $row->name }}</option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Mobile Number -->
                  <div class="col-12 col-md-8">
                    <input type="text" id="mobile_number" class="form-control text_required mobile_no" field_name="Mobile Number" name="mobile_number" placeholder="Enter Mobile Number" />
                  </div>
                </div>
              </div>

              <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                <label class="form-label" for="website">Website</label>
                <input type="text" id="website" class="form-control text_required" field_name="Website" name="website" placeholder="Enter Website" />
              </div>
              <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                <label class="form-label" for="profession">Profession</label>
                <select class="profession select_tag_required" field_name="Profession" id="profession" name="profession">
                  <option value="" selected disabled>Select Profession</option>
                  @foreach($professions as $profession)
                  <option value="{{ @$profession->id }}">{{ @$profession->name }}</option>
                  @endforeach
                  <option value="Other">Others</option>
                </select>
                <div class="other_option_div d-none">
                  <input type="text" name="other_profession" field_name="Profession" class="form-control other_profession mt-2" placeholder="Other profession">
                </div>
              </div>
              <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                <label class="form-label" for="session">Session</label>
                <select class="session select_tag_required" field_name="Session" id="session" name="session">
                  <option value="" selected disabled>Select Session</option>
                  @foreach($session_timings as $session_timing)
                  <option value="{{ @$session_timing->id }}">{{ @$session_timing->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                <input type="hidden" name="user_form_id" id="user_form_id">
                <input type="hidden" name="step_status" id="step_status" value="step_2">
                <button type="submit" class="btn btn-primary">Save changes</button>
              </div>
            </div>
          </form>
        </div>
        <!-- <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel4">Modal title</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col mb-6">
              <label for="nameExLarge" class="form-label">Name</label>
              <input type="text" id="nameExLarge" class="form-control" placeholder="Enter Name">
            </div>
          </div>
          <div class="row g-6">
            <div class="col mb-0">
              <label for="emailExLarge" class="form-label">Email</label>
              <input type="email" id="emailExLarge" class="form-control" placeholder="xxxx@xxx.xx">
            </div>
            <div class="col mb-0">
              <label for="dobExLarge" class="form-label">DOB</label>
              <input type="date" id="dobExLarge" class="form-control">
            </div>
          </div>
        </div>

      </div> -->
      </div>
    </div>
  </div>
  <div class="modal fade" id="view_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel4">View Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <form class="form_step_3" id="form_step_3">
            <div class="row g-6">
              <table class="table border">
                <tbody>
                  <tr>
                    <th scope="row">Title</th>
                    <td><span class="p_title" id="p_title"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">First Name</th>
                    <td><span class="p_first_name" id="p_first_name"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">Last Name</th>
                    <td><span class="p_last_name" id="p_last_name"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">Designation</th>
                    <td><span class="p_designation" id="p_designation"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">Organization</th>
                    <td><span class="p_organization" id="p_organization"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">Address</th>
                    <td><span class="p_address" id="p_address"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">City</th>
                    <td><span class="p_city" id="p_city"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">Country</th>
                    <td><span class="p_country" id="p_country"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">Pin Code</th>
                    <td><span class="p_pincode" id="p_pincode"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">Landline</th>
                    <td><span class="p_landline" id="p_landline"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">Mobile Number</th>
                    <td><span class="p_mobile" id="p_mobile"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">Website</th>
                    <td><span class="p_website" id="p_website"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">Profession</th>
                    <td><span class="p_profession" id="p_profession"></span></td>
                  </tr>
                  <tr>
                    <th scope="row">Session</th>
                    <td><span class="p_session" id="p_session"></span></td>
                  </tr>
                </tbody>

              </table>
              <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="notification_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <h5 class="text-center">Notification Status Report</h5>
          </div>
          <div class="row mt-2">
            <div class="col-12 col-sm-12 col-md-4 text-center">
              <b>Name: </b><span id="notification_name"></span>
            </div>
            <div class="col-12 col-sm-12 col-md-4 text-center">
              <b>Email: </b><span id="notification_email"></span>
            </div>
            <div class="col-12 col-sm-12 col-md-4 text-center">
              <b>Mobile: </b><span id="notification_mobile"></span>
            </div>
          </div>
          <div class="row mt-4">
            <div class="notification_modal_body d-flex justify-content-center align-items-center flex-column text-center" id="notification_modal_body">

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<!--/ Responsive Datatable -->
@endsection
<!-- Page Scripts -->
@section('page-script')
<script type="module">
  $(document).ready(function() {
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
      country.each(function() {
        var $this = $(this);
        $this.wrap('<div class="position-relative"></div>');
        $this.select2({
          placeholder: 'Select value',
          dropdownParent: $this.parent()
        });
      });
    }
    if (title_select2.length) {
      title_select2.each(function() {
        var $this = $(this);
        $this.wrap('<div class="position-relative"></div>');
        $this.select2({
          placeholder: 'Select value',
          dropdownParent: $this.parent()
        });
      });
    }
    if (telephone_code.length) {
      telephone_code.each(function() {
        var $this = $(this);
        $this.wrap('<div class="position-relative"></div>');
        $this.select2({
          placeholder: 'Select value',
          dropdownParent: $this.parent()
        });
      });
    }
    if (profession.length) {
      profession.each(function() {
        var $this = $(this);
        $this.wrap('<div class="position-relative"></div>');
        $this.select2({
          placeholder: 'Select value',
          dropdownParent: $this.parent()
        });
      });
    }
    if (session.length) {
      session.each(function() {
        var $this = $(this);
        $this.wrap('<div class="position-relative"></div>');
        $this.select2({
          placeholder: 'Select value',
          dropdownParent: $this.parent()
        });
      });
    }
    $(document).on("change", '.country', function(e) {
      var element = $("option:selected", this);
      var telephone = element.attr("telephone_code");
      $(".telephone_code").val(telephone).change();
    });
    $(document).on("change", '.profession', function() {
      if (this.value == "Other") {
        $(".other_profession").val('');
        $(".other_option_div").removeClass('d-none');
        $(".other_profession").addClass('text_required');
      } else {
        $(".other_profession").val('');
        $(".other_option_div").addClass('d-none');
        $(".other_profession").removeClass('text_required');
      }
    });
    let eventId = "{{ $event_id }}";
    let table = $('.form-data').DataTable({
      processing: true,
      serverSide: true,
      // scrollX: true,
      // fixedHeader: true,
      // scrollY: '500px',
      scrollCollapse: true,
      paging: true,
      pageLength: 50,
      lengthMenu: [50, 200, 500, 1000],
      ajax: {
        url: "{{ url('/events/formdata') }}/" + eventId + "/get-data",
        type: 'POST',
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: function(d) {
          d.event_id = eventId;
          let selectedStatuses = [];
          $('.status-filter:checked').each(function() {
            selectedStatuses.push($(this).val());
          });
          d.statuses = selectedStatuses;
        }
      },
      select: {
        style: 'multi'
      },
      columns: [{
          data: null,
          orderable: false, // To prevent sorting on the serial number column
          searchable: false,
          render: function(data, type, row, meta) {
            return meta.row + 1; // meta.row gives the row index
          }
        },
        {
          data: 'serial_no',
          name: 'serial_no',
          render: function(data, type, row) {
            let color = '';

            switch (row.status) {
              case 1:
                color = '#ffeda8';
                break;
              case 2:
                color = '#b8ffb7';
                break;
              case 3:
                color = '#ffa29b';
                break;
              case 5:
                color = '#ffc296';
                break;
              default:
                color = '#e7e7e7';
            }

            return `<span class="badge notification_button" id="` + row.id + `" style="background-color: ${color}; font-weight: bold; color: black;">${data}</span><br>
            <span class="badge badge-dot bg-primary me-1"></span><span class="badge badge-dot bg-success me-1"></span><span class="badge badge-dot bg-danger me-1"></span>`;
          }
        },
        {
          data: 'full_name',
          orderable: false
        },
        {
          data: 'email',
          name: 'email'
        },
        {
          data: 'designation',
          name: 'designation'
        },
        {
          data: 'organization',
          name: 'organization'
        },
        {
          data: 'profession_name',
          name: 'profession_name'
        },
        {
          data: 'session_name',
          name: 'session_name'
        },
        {
          data: 'phone',
          name: 'phone'
        },
        {
          data: 'address',
          name: 'address'
        },
        {
          data: 'city',
          name: 'city'
        },
        {
          data: 'country',
          name: 'country'
        },
        {
          data: 'pincode',
          name: 'pincode'
        },
        {
          data: 'action',
          orderable: false,
          searchable: false
        }
      ],
      createdRow: function(row, data, dataIndex) {
        $(row).attr('data-id', data.id);
        $(row).addClass('text-truncate');
      }
    });
    $('.status-filter').on('change', function() {
      table.draw(); // Redraw DataTable when any checkbox changes
    });
    // table.on('click', 'tbody tr', function(e) {
    //   $(".action_button").click();
    // });
    $(document).on("click", '.notification_button', function(e) {
      // $('#notification_name').append('');
      // $('#notification_email').append('');
      // $('#notification_mobile').append('');
      let id = this.id;
      // let name = this.name;
      // let email = this.email;
      // let phone = this.phone;
      // alert(this.id);
      $.ajax({
        url: "{{ url('/events/formdata/get_report') }}", // Laravel route
        type: "POST",
        data: {
          'user_id': id,
        },
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          $('#notification_modal').modal('show');
          $('#notification_name').html(response.user.first_name + ' ' + response.user.last_name);
          $('#notification_email').html(response.user.email);
          $('#notification_mobile').html(response.user.phone);
          var row = '<tr>';
          $.each(response.reports, function(j, e) {
            var notification_type = '';
            if (e.notification_type == 1) {
              var notification_type = '<button class="btn btn-success btn-sm" type="button" data-toggle="tooltip" data-placement="bottom" title="Confirmation">C</button>'; //Confirmation
            } else if (e.notification_type == 2) {
              var notification_type = '<button class="btn btn-warning btn-sm" type="button" data-toggle="tooltip" data-placement="bottom" title="Acknowledgment">A</button>'; //Acknowledgment
            } else if (e.notification_type == 3) {
              var notification_type = '<button class="btn btn-danger btn-sm" type="button" data-toggle="tooltip" data-placement="bottom" title="Reject">R</button>'; //Reject
            } else if (e.notification_type == 4) {
              var notification_type = '<button class="btn btn-primary btn-sm" type="button" data-toggle="tooltip" data-placement="bottom" title="Marketing">M</button>'; //Marketing
            } else if (e.notification_type == 5) {
              var notification_type = '<button class="btn btn-danger btn-sm" type="button" data-toggle="tooltip" data-placement="bottom" title="Welcome">W</button>'; //Welcome
            } else if (e.notification_type == 6) {
              var notification_type = '<button class="btn btn-danger btn-sm" type="button" data-toggle="tooltip" data-placement="bottom" title="OTP">O</button>'; //OTP
            }
            var channel_name = '';
            if (e.channel == 1) {
              var channel_name = 'SMS';
            } else if (e.channel == 2) {
              var channel_name = 'Email';
            } else if (e.channel == 3) {
              var channel_name = 'WhatsApp';
            }
            var message_status = '-NA-';
            if (e.message_status == 'success' || e.message_status == 'sent' || e.message_status == 'read' || e.message_status == 'Success' || (e.message_status == 'delivered' && e.open_count == 0 || e.open_count == '') || (e.message_status == 'Delivered' && e.open_count == 0 || e.open_count == '')) {
              var message_status = '<button class="btn btn-success btn-sm" type="button">' + e.message_status + '</button>';
            } else if (e.message_status == 'Delivered' || e.message_status == 'delivered' && e.open_count >= '1') {
              var message_status = '<button class="btn btn-primary btn-sm" type="button">' + e.message_status + '</button>';
            } else if (e.message_status == 'pending' || e.message_status == 'Accepted' || e.message_status == 'queued') {
              var message_status = '<button class="btn btn-warning btn-sm" type="button">' + e.message_status + '</button>';
            } else if (e.message_status == 'not_delivered' || e.message_status == 'undelivered' || e.message_status == 'failed') {
              var message_status = '<button class="btn btn-danger btn-sm" type="button">' + e.message_status + '</button>';
            }
            var open_count = '-NA-'
            if (e.open_count != null) {
              var open_count = e.open_count;
            }
            var click_count = '-NA-'
            if (e.click_count != null) {
              var click_count = e.click_count;
            }
            var d = moment(e.created_at).format('DD/MM/YYYY HH:mm:ss');
            row += '<td>' + notification_type + '</td><td>' + channel_name + '</td><td>' + message_status + '</td><td>' + open_count + '</td><td>' + click_count + '</td><td>' + e.cron_run_times + '</td><td>' + d + '</td>';
            row += '</tr>';

          });

          let tableContent = `
                <table class="table table-bordered text-center">
                <tr>
                    <th style="width: 12%;">Notification Type</th>
                    <th style="width: 12%;">Channel</th>
                    <th style="width: 12%;">Status</th>
                    <th style="width: 7%;">O_c</th>
                    <th style="width: 7%;">C_c</th>
                    <th style="width: 7%;">CRT</th>
                    <th style="width: 20%;">Date and Time</th>
                </tr>
                ` + row + `
                </table><br>`;
          var content = tableContent;
          // console.log(content)
          $('#notification_modal_body').html(content);
        }
      });
    });
    $('.action').on('click', function() {
      var action_name = $(this).data("action");
      var action_label = $(this).data("label");
      let selectedIds = table.rows({
        selected: true
      }).nodes().toArray().map(function(row) {
        return $(row).data('id');
      });
      //console.log(selectedIds.length);
      if (selectedIds.length == 0) {
        Swal.fire({
          title: 'Warning!',
          text: 'Please Select the row to proceed with Actions!',
          icon: 'warning',
          customClass: {
            confirmButton: 'btn btn-primary'
          },
          buttonsStyling: false
        });
      } else {
        $('#action-header').text(action_label);
        $('#action-count').text(selectedIds.length + ' row selected');
        $('#action-message').text('Are you sure you want to ' + action_label + ' those entries?');
        $('#action-status-value').val(action_name);
        if (action_name == 'delete' || action_name == 'regenerate-ticket-pass' || action_name == 'bulk-download-pass2') {
          $('#action-checkbox').hide();
        }
        $('#action-modal').modal('show');
      }
    });
    $('#action-yes').on('click', function() {
      let formSection = $('.action-form');
      var sendSMS = $("#sendSMS").prop("checked");
      var sendWhatsapp = $("#sendWhatsapp").prop("checked");
      var sendEmail = $("#sendEmail").prop("checked");
      let selectedIds = table.rows({
        selected: true
      }).nodes().toArray().map(function(row) {
        return $(row).data('id');
      });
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
        url: "{{ url('/events/formdata/actions') }}", // Laravel route
        type: "POST",
        data: {
          'event_id': eventId,
          'ids': selectedIds,
          "sendSMS": sendSMS,
          "sendWhatsapp": sendWhatsapp,
          "sendEmail": sendEmail,
          'action_status': $('#action-status-value').val()
        },
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          formSection.unblock();
          // Show success message
          Swal.fire({
            title: 'Good job!',
            text: response.message || 'Action Updated Successfully!',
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
              $('#action-modal').modal('hide');
              window.location.href = window.location.href;
            }
          });
        },
        error: function(xhr) {
          formSection.unblock();
          let errors = xhr.responseJSON.errors;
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
      });
    });
    $(document).on('click', '.edit_delegate', function() { // edit delegate, get data
      let userId = $(this).attr('id'); // or: let userId = this.id;
      // alert('Clicked user ID: ' + userId);
      $.ajax({
        url: "{{ url('/events/formdata/get-delegate-data') }}", // Laravel route
        type: "POST",
        data: {
          'event_id': eventId,
          'form_data_id': userId,
          "get_delegate_data_status": 'edit',
        },
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          // console.log(response.form_data);
          $('#title').val(response.form_data.title).change();
          $('#first-name').val(response.form_data.first_name);
          $('#last-name').val(response.form_data.last_name);
          $('#designation').val(response.form_data.designation);
          $('#organization').val(response.form_data.organization);
          $('#address').val(response.form_data.address);
          $('#city').val(response.form_data.city);
          $('#country').val(response.form_data.country).change();
          $('#pincode').val(response.form_data.pincode);
          $('#landline').val(response.form_data.landline);
          if (response.form_data.phone) {
            var arr = response.form_data.phone.split(' ');
            $('#telephone_code').val(arr[0]).change();
            $('#mobile_number').val(arr[1]);
          }
          $('#website').val(response.form_data.website);

          if (response.form_data.profession) {
            $('#profession').val(response.form_data.profession).change();
          } else {
            $('#profession').val('Other').change();
            $(".other_option_div").removeClass('d-none');
            $(".other_profession").addClass('text_required');
            $(".other_profession").val(response.form_data.profession_custom);
          }

          $('#session').val(response.form_data.session).change();
          $('#user_form_id').val(response.form_data.id);
          $('#edit_modal').modal('show');
        },
        error: function(xhr) {
          let errors = xhr.responseJSON.errors;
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
      });
    });
    $(document).on('click', '.view_delegate', function() { // view delegate, get data
      let userId = $(this).attr('id'); // or: let userId = this.id;
      // alert('Clicked user ID: ' + userId);
      $.ajax({
        url: "{{ url('/events/formdata/get-delegate-data') }}", // Laravel route
        type: "POST",
        data: {
          'event_id': eventId,
          'form_data_id': userId,
          "get_delegate_data_status": 'view',
        },
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          // console.log(response.form_data);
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
          $('.p_profession').html(response.form_data.profession_relation.name);
          $('.p_session').html(response.form_data.session_timing.name);
          $('#view_modal').modal('show');
        },
        error: function(xhr) {
          let errors = xhr.responseJSON.errors;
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
      });
    });
    $('#form_step_2').on('submit', function(e) { //form2
      e.preventDefault();
      let formData = new FormData(this); // Prepare form data
      let form = $(this);
      let formSection = $('.form_step_2');
      // console.log(formData);
      if (validateFormFields() == true) {
        formBlock(formSection);
        // alert('Form submitted!');
        // console.log('Before AJAX call');
        $.ajax({
          url: "{{ url('/events/formdata/update-delegate-data') }}", // Laravel route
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
            formUnBlock(formSection);
            $('#edit_modal').modal('hide');
            table.draw();
            if (response.status == 'updated') {
              sweetAlert('success', 'Success!', "Delegate Updated Successfully");
            } else {
              sweetAlert('warning', 'Failed!', "Not Updated");
            }


          },
          error: function(xhr) {
            formUnBlock(formSection);
            let errors = xhr.responseJSON.errors;
            if (xhr.status === 422) {
              $.each(errors, function(key, value) {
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

    function formBlock(formSection) {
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
    }

    function formUnBlock(formSection) {
      formSection.unblock();
    }

    function validateFormFields() {
      let isValid = true;
      $('.is-invalid').removeClass('is-invalid');
      $('.error-message').remove();
      // alert('hi')
      $('.select_tag_required').each(function() { // Select tag validation

        let element = $(this);
        var field_name = $(this).attr('field_name') + ' field is required';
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
      $('.text_required').each(function() { //input type Text tag validation
        // alert('hi')
        let element = $(this);
        var field_name = $(this).attr('field_name') + ' field is required';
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
              element.addClass("is-invalid");
              element.after(`<span class="text-danger error-message">Mobile Number should be in the range of 6-11 in length.</span>`);
              isValid = false;
            } else if (regex.test(field_val) == false) {
              element.addClass("is-invalid");
              element.after(`<span class="text-danger error-message">Mobile Number should be numeric and not start with 0 and be in the range of 6-11.</span>`);
              isValid = false;
            }
          }
        }

      });
      return isValid;
    }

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
  });
</script>
@endsection