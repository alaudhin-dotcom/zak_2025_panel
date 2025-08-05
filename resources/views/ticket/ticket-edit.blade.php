@php
$configData = Helper::appClasses();
@endphp
@extends('layouts/layoutMaster')

@section('title', 'Tickets')

<!-- Vendor Styles -->
@section('vendor-style')
@vite([
'resources/assets/vendor/libs/animate-css/animate.scss',
'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
'resources/assets/vendor/libs/select2/select2.scss',
'resources/assets/vendor/libs/jquery-timepicker/jquery-timepicker.scss',
'resources/assets/vendor/libs/pickr/pickr-themes.scss',
'resources/assets/vendor/libs/select2/select2.scss',
'resources/assets/vendor/libs/spinkit/spinkit.scss',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
])
@endsection

<!-- Page Scripts -->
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
'resources/assets/vendor/libs/select2/select2.js',
'resources/assets/vendor/libs/block-ui/block-ui.js',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
])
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
  <h5 class="card-header">Edit Ticket</h5>
  <form class="card-body edit-ticket-form-block" id="ticketeditdata">
    @csrf
    <div class="row mb-2 g-6">

      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="ticket_name" class="form-label form-mandatory">Enter Ticket Name</label>
        <input type="text" id="ticket_name" class="form-control" name="ticket_name" value="{{$ticket->ticket_name}}" placeholder="Enter Ticket Name">
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="form_template_id" class="form-label form-mandatory">Select Form Template</label>
        <select id="form_template_id" class="select2 form-select form-select-lg form_template_id" name="form_template_id" data-allow-clear="true">
          <option disabled selected>Select value</option>
          @foreach($templates as $template)
          <option value="{{ $template->id }}" @if($ticket->form_template_id == $template->id) {{'selected'}} @endif>{{ $template->language_name }} - {{$template->language_code }} - {{ $template->form_name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-12 col-sm-12 col-md-3 col-lg-3 mb-0">
        <label for="tixket_type_label" class="form-label form-mandatory">Select Ticket Type</label>
        <div class="switches-stacked mt-2" id="ticket_type">
          <label class="switch">
            <input type="radio" class="switch-input" name="ticket_type" value="1" @if($ticket->ticket_type == 1) {{'checked'}} @endif/>
            <span class="switch-toggle-slider">
              <span class="switch-on"></span>
              <span class="switch-off"></span>
            </span>
            <span class="switch-label">Free</span>
          </label>
          <label class="switch">
            <input type="radio" class="switch-input" name="ticket_type" value="2" @if($ticket->ticket_type == 2) {{'checked'}} @endif/>
            <span class="switch-toggle-slider">
              <span class="switch-on"></span>
              <span class="switch-off"></span>
            </span>
            <span class="switch-label">Waitlist</span>
          </label>
          <label class="switch">
            <input type="radio" class="switch-input" name="ticket_type" value="3" @if($ticket->ticket_type == 3) {{'checked'}} @endif />
            <span class="switch-toggle-slider">
              <span class="switch-on"></span>
              <span class="switch-off"></span>
            </span>
            <span class="switch-label">Paid</span>
          </label>

        </div>
      </div>
      <div class="col-12 col-sm-12 col-md-9 col-lg-9 mb-0">
        <div class="row mt-2 mb-4 ack_row">
          <label for="tixket_type_label" class="form-label">Acknowlegedment :</label>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="A1" {{ in_array('A1', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">SMS</span>
            </label>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="A2" {{ in_array('A2', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">Email</span>
            </label>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="A3" {{ in_array('A3', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">Whatsapp</span>
            </label>
          </div>
        </div>
        <hr>
        <div class="row mt-2 mb-4 con_row">
          <label for="tixket_type_label" class="form-label">Confirmation :</label>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="C1" {{ in_array('C1', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">SMS</span>
            </label>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="C2" {{ in_array('C2', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">Email</span>
            </label>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="C3" {{ in_array('C3', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">Whatsapp</span>
            </label>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="C4" {{ in_array('C4', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">Pass 1</span>
            </label>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="C5" {{ in_array('C5', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">Pass 2</span>
            </label>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="C6" {{ in_array('C6', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">Pass 3</span>
            </label>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="C7" {{ in_array('C7', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">Apple Wallet</span>
            </label>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="C8" {{ in_array('C8', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">Google Wallet</span>
            </label>
          </div>
        </div>
        <hr>
        <div class="row mt-2 mb-4 reg_row">
          <label for="tixket_type_label" class="form-label">Regret :</label>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="R1" {{ in_array('R1', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">SMS</span>
            </label>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="R2" {{ in_array('R2', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">Email</span>
            </label>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 mt-2">
            <label class="switch switch-square">
              <input type="checkbox" class="switch-input" name="permissions[]" value="R3" {{ in_array('R3', $ticket_permission_array) ? 'checked' : '' }} />
              <span class="switch-toggle-slider">
                <span class="switch-on"><i class="bx bx-check"></i></span>
                <span class="switch-off"><i class="bx bx-x"></i></span>
              </span>
              <span class="switch-label">Whatsapp</span>
            </label>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-12 col-md-4 col-lg-4 mb-0">
        <label for="ticket_category_label" class="form-label form-mandatory">Select Ticket Category</label><br>
        <div id="ticket_category">
          <div class="form-check form-check-inline mt-2">
            <input class="form-check-input" type="radio" name="ticket_category" id="inlineRadio1" value="1" @if($ticket->ticket_category == 1) {{'checked'}} @endif>
            <label class="form-check-label" for="inlineRadio1">Visitor</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="ticket_category" id="inlineRadio2" value="2" @if($ticket->ticket_category == 2) {{'checked'}} @endif>
            <label class="form-check-label" for="inlineRadio2">Exhibitor</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="ticket_category" id="inlineRadio3" value="3" @if($ticket->ticket_category == 3) {{'checked'}} @endif>
            <label class="form-check-label" for="inlineRadio3">VIP</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="ticket_category" id="inlineRadio4" value="4" @if($ticket->ticket_category == 4) {{'checked'}} @endif>
            <label class="form-check-label" for="inlineRadio4">Temp</label>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-12 col-md-2 col-lg-2 mb-0">
        <label for="sender_id" class="form-label form-mandatory">SMS Sender Id</label><br>
        <input type="text" class="form-control" name="sender_id" id="sender_id" placeholder="Enter Sender ID" value="<?php if (!empty(@$ticket->sms_sender_id)) {
                                                                                                                        echo @$ticket->sms_sender_id;
                                                                                                                      } else {
                                                                                                                        echo 'ZAKWOF';
                                                                                                                      } ?>">
      </div>

      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="ticket_from_email" class="form-label form-mandatory">Enter From Email</label>
        <input type="email" id="ticket_from_email" class="form-control" name="ticket_from_email" placeholder="xxxx@xxx.xx" value="{{$ticket->from_email}}">
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="ticket_from_name" class="form-label form-mandatory">Enter From Name</label>
        <input type="text" id="ticket_from_name" class="form-control" name="ticket_from_name" placeholder="Enter Name" value="{{$ticket->from_name}}">
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="ticket_cc_email" class="form-label form-mandatory">Enter cc Email</label>
        <input type="email" id="ticket_cc_email" class="form-control" name="ticket_cc_email" placeholder="xxxx@xxx.xx" value="{{$ticket->cc_email}}">
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="ticket_cc_name" class="form-label form-mandatory">Enter cc Name</label>
        <input type="text" id="ticket_cc_name" class="form-control" name="ticket_cc_name" placeholder="Enter Name" value="{{$ticket->cc_name}}">
      </div>
      <div class="col-12 col-sm-12 col-md-3 col-lg-3 mb-0">
        <label for="ticket_start_date_time" class="form-label form-mandatory">Ticket Issue Start Date & Time</label>
        <input type="email" id="ticket_start_date_time" class="form-control flatpickr-input active" name="ticket_start_date_time" value="{{$converted_start_datetime}}" placeholder="YYYY-MM-DD HH:MM">
      </div>
      <div class="col-12 col-sm-12 col-md-3 col-lg-3 mb-0">
        <label for="ticket_end_date_time" class="form-label form-mandatory">Ticket Issue End Date & Time</label>
        <input type="text" id="ticket_end_date_time" class="form-control flatpickr-input active" name="ticket_end_date_time" value="{{$converted_end_datetime}}" placeholder="YYYY-MM-DD HH:MM">
      </div>

      <div class="pt-6">
        <input type="hidden" id="ticket_timezone" class="form-control" name="ticket_timezone" placeholder="Enter Name" value="{{@$time_zone->id}}">
        <input type="hidden" id="event_id" class="event_id" value="{{$event_id}}" name="event_id">
        <input type="hidden" id="ticket_id" class="ticket_id" value="{{$ticket_id}}" name="ticket_id">
        <button type="submit" class="btn btn-primary me-3" id="ticket_edit_submit">Submit</button>
        <a href="{{ url('/events/' . $event_id . '/tickets') }}" class="btn btn-label-secondary">Back</a>
      </div>
    </div>
  </form>
</div>

@endsection

@section('page-script')
@vite(['resources/assets/js/forms-pickers.js'])
@vite(['resources/assets/js/forms-selects.js'])
@vite(['resources/assets/js/ticket.js'])

@endsection