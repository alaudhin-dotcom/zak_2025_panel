@extends('layouts/layoutMaster')

@section('title', 'Edit Campaign')


<!-- Vendor Styles -->
@section('vendor-style')
@vite([
'resources/assets/vendor/libs/animate-css/animate.scss',
'resources/assets/vendor/libs/select2/select2.scss',
'resources/assets/vendor/libs/spinkit/spinkit.scss',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
])
@endsection

<!-- Page Scripts -->
@section('vendor-script')
@vite([
'resources/assets/vendor/libs/select2/select2.js',
'resources/assets/vendor/libs/block-ui/block-ui.js',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
])
@endsection
@section('page-style')
<link href="{{ asset('vendor/summernote/dist/summernote-bs5.min.css') }}" rel="stylesheet">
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
<!-- Examples -->
<style>

</style>

<div class="card mb-6">
  <h5 class="card-header">Edit Campaign</h5>
  <form class="card-body marketing-form-block-edit" id="campaign-editdata">
    @csrf
    <div class="row mb-2 g-6">
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="campaign_name" class="form-label form-mandatory">Enter Campaign Name</label>
        <input type="text" id="campaign_name" class="form-control" name="campaign_name" placeholder="Enter Campaign Name" value="{{$event_campaign->campaign_name}}">
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="campaign_description" class="form-label form-mandatory">Enter Campaign Description</label>
        <textarea id="campaign_description" name="campaign_description" class="form-control" placeholder="Enter Campaign Description"><?php if (!empty($event_campaign->campaign_description)) {
                                                                                                                                        echo trim($event_campaign->campaign_description);
                                                                                                                                      } ?></textarea>
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="tixket_type_label" class="form-label form-mandatory">Select Channel Type</label>
        <div class="switches-stacked d-flex gap-3 mt-2 flex-wrap mt-2" id="channel_type">
          <label class="switch">
            <input type="radio" class="switch-input" name="channel_type" value="1" @if($event_campaign->type == 1) {{'checked'}} @else {{'disabled'}} @endif/>
            <span class="switch-toggle-slider">
              <span class="switch-on"></span>
              <span class="switch-off"></span>
            </span>
            <span class="switch-label">SMS Campaign</span>
          </label>

          <label class="switch">
            <input type="radio" class="switch-input" name="channel_type" value="2" @if($event_campaign->type == 2) {{'checked'}} @else {{'disabled'}} @endif/>
            <span class="switch-toggle-slider">
              <span class="switch-on"></span>
              <span class="switch-off"></span>
            </span>
            <span class="switch-label">Email Campaign</span>
          </label>
          <label class="switch" style="margin-bottom: 0.75rem !important;">
            <input type="radio" class="switch-input" name="channel_type" value="3" @if($event_campaign->type == 3) {{'checked'}} @else {{'disabled'}} @endif/>
            <span class="switch-toggle-slider">
              <span class="switch-on"></span>
              <span class="switch-off"></span>
            </span>
            <span class="switch-label">WhatsApp Campaign</span>
          </label>
        </div>
      </div>
    </div>
    <div class="row mb-2 g-6 campaign_div" id="sms_campaign">
      <div class="col-12 col-sm-12 col-md-4 col-lg-4">
        <label for="sender_id" class="form-label form-mandatory">SMS Sender Id</label><br>
        <input type="text" class="form-control" name="sender_id" id="sender_id" placeholder='eg : ZAKWOF' value="{{@$event_campaign->sms_sender_id}}">
      </div>
      <div class="col-12 col-sm-12 col-md-12 col-lg-12">
        <label for="marketing_sms_body" class="form-label form-mandatory">Message Body</label>
        <textarea id="marketing_sms_body" name="marketing_sms_body" rows="10" class="form-control" placeholder="Start typing..."><?php if (!empty($event_campaign->sms_body)) {
                                                                                                                                    echo trim($event_campaign->sms_body);
                                                                                                                                  } ?></textarea>

        <div class="mt-2 mb-2 small">
          <!-- <strong>Characters:</strong> <span id="marketing_charCount">0</span>
                        &nbsp;|&nbsp;
                        <strong>Words:</strong> <span id="marketing_wordCount">0</span> -->
          <strong>Characters:</strong> <span id="marketing_charCount">0</span> |
          <strong>SMS Parts:</strong> <span id="marketing_smsParts">0</span> |
          <strong>Remaining:</strong> <span id="marketing_remaining">160</span> |
          <strong>Encoding:</strong> <span id="marketing_encoding">160</span>
        </div>
      </div>
    </div>
    <div class="row mb-2 g-6 campaign_div" id="email_campaign">
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="marketing_from_email" class="form-label form-mandatory">Enter From Email</label>
        <input type="email" id="marketing_from_email" class="form-control" name="marketing_from_email" placeholder="xxxx@xxx.xx" value="{{@$event_campaign->from_email}}">
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="marketing_from_name" class="form-label form-mandatory">Enter From Name</label>
        <input type="text" id="marketing_from_name" class="form-control" name="marketing_from_name" placeholder="Enter Name" value="{{@$event_campaign->from_name}}">
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="marketing_cc_email" class="form-label form-mandatory">Enter cc Email</label>
        <input type="email" id="marketing_cc_email" class="form-control" name="marketing_cc_email" placeholder="xxxx@xxx.xx" value="{{@$event_campaign->cc_email}}">
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-0">
        <label for="marketing_cc_name" class="form-label form-mandatory">Enter cc Name</label>
        <input type="text" id="marketing_cc_name" class="form-control" name="marketing_cc_name" placeholder="Enter Name" value="{{@$event_campaign->cc_name}}">
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6">
        <label for="marketing_email_header_banner" class="form-label form-mandatory text-wrap">Upload Header Banner <span>(strictly follow this Size And Type 650px * 208px[2x, 3x] , png or jpg)</span></label>
        <input class="form-control" type="file" id="marketing_email_header_banner" name="marketing_email_header_banner">
        @if(isset($event_campaign->email_header_banner) && file_exists(storage_path('app/public/marketing-template/' . $event_campaign->email_header_banner)))
        <div class="d-flex justify-content-center mt-4 mb-4">
          <img src="{{ asset('storage/marketing-template/' . $event_campaign->email_header_banner) }}" class="custom-img-fit" alt="Event Image">
          <input type="hidden" id="campaign_marketing_email_header_banner" name="campaign_marketing_email_header_banner" value="exist">
        </div>
        @endif
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6">
        <label for="marketing_email_footer_image" class="form-label form-mandatory text-wrap">Upload Footer Image <span>(strictly follow this Size And Type 150px * 100px , png or jpg)</span></label>
        <input class="form-control" type="file" id="marketing_email_footer_image" name="marketing_email_footer_image">
        @if(isset($event_campaign->email_footer_image) && file_exists(storage_path('app/public/marketing-template/' . $event_campaign->email_footer_image)))
        <div class="d-flex justify-content-center mt-4 mb-4">
          <img src="{{ asset('storage/marketing-template/' . $event_campaign->email_footer_image) }}" class="custom-img-fit" alt="Event Image">
          <input type="hidden" id="campaign_marketing_email_footer_image" name="campaign_marketing_email_footer_image" value="exist">
        </div>
        @endif
      </div>
      <div class="col-12 col-sm-12 col-md-12 col-lg-12">
        <label class="form-label form-mandatory" for="marketing_email_subject">Enter Subject</label>
        <input type="text" class="form-control" id="marketing_email_subject" name="marketing_email_subject" placeholder="Subject" value="{{@$event_campaign->email_subject}}">
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6">
        <b>Please use this Placeholders for Wallet:</b> <br>
        For English : <b>{add_google_apple_wallet}</b><br>
        For Local (Selected Country Language) : <b>{add_google_apple_wallet_local}</b><br>
      </div>
      <div class="col-12 col-sm-12 col-md-3 col-lg-3">
        <label class="form-label" for="add_to_event_code">Add to Calendar Code</label><br>
        <input type="text" name="add_to_event_code" class="form-control" id="add_to_event_code" value="{{@$event_campaign->calendar_code}}">
        <b>Example: </b>vo19858325<br>
        <b>{add_event_code}</b> Fill in the AddEvent code here
      </div>
      <div class="col-12 col-sm-12 col-md-3 col-lg-3">
        <label class="form-label" for="share_url">Add to share this event url</label><br>
        <input type="text" name="share_url" class="form-control" id="share_url" value="{{@$event_campaign->share_url}}">
        <b>Example: </b>facades.ind.in/pune<br>
        <b>{add_share_code}</b> Fill in the Share this with your Network code here
      </div>
      <div class="col-12 col-sm-12 col-md-12 col-lg-12">
        <label for="marketing_email_body" class="form-label form-mandatory">Email Body</label>
        <textarea class="summernote" id="marketing_email_body" name="marketing_email_body"><?php if (!empty($event_campaign->email_body)) {
                                                                                              echo trim($event_campaign->email_body);
                                                                                            } ?></textarea>
      </div>
      <div class="col-12 col-sm-12 col-md-12 col-lg-12">
        <label for="marketing_email_footer" class="form-label form-mandatory">Email Footer</label>
        <textarea class="summernote" id="marketing_email_footer" name="marketing_email_footer"><?php if (!empty($event_campaign->email_footer)) {
                                                                                                  echo trim($event_campaign->email_footer);
                                                                                                } ?></textarea>
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6">
        <label for="marketing_custom_file_name" class="form-label">Custom File Name</label>
        <input type="text" id="marketing_custom_file_name" class="form-control" name="marketing_custom_file_name" placeholder="eg : Parking Details" value="{{@$event_campaign->email_custom_attachment_filename}}">
      </div>
      <div class="col-12 col-sm-12 col-md-6 col-lg-6">
        <label for="marketing_custom_file" class="form-label">Custom Attachment</label>
        <input type="file" class="form-control" name="marketing_custom_file" id="marketing_custom_file" accept=".pdf">
        @if(isset($event_campaign->email_custom_attachment) && file_exists(storage_path('app/public/marketing-template/' . $event_campaign->email_custom_attachment)))
        <div class="d-flex justify-content-center mt-4 mb-4">
          <a target="_blank" href="{{ asset('storage/marketing-template/' . $event_campaign->email_custom_attachment) }}">{{@$event_campaign->email_custom_attachment_filename ?? 'Custom PDF'}}</a>
        </div>
        @endif
      </div>
    </div>
    <div class="row mb-2 g-6 campaign_div" id="whatsapp_campaign">
      <div class="col-12 col-sm-12 col-md-12 col-lg-12">
        <label for="marketing_whatsapp_body" class="form-label form-mandatory">JSON Body</label>
        <textarea id="marketing_whatsapp_body" name="marketing_whatsapp_body" rows="10" class="form-control" placeholder="Enter JSON code..."><?php if (!empty($event_campaign->whatsapp_body)) {
                                                                                                                                                echo trim($event_campaign->whatsapp_body);
                                                                                                                                              } ?></textarea>
      </div>
    </div>
    <div class="row mt-4 mb-4">
      <div class="d-flex justify-content-center">
        <input type="hidden" id="event_id" value="{{$event_id}}">
        <input type="hidden" id="campaign_id" name="campaign_id" value="{{@$event_campaign->id}}">
        <button type="submit" class="btn rounded-pill btn-label-success me-2" id="marketing_campaign_submit">Submit</button>
        <a href="{{ url('/events/' . $event_id . '/marketing') }}" type="button" class="btn rounded-pill btn-label-secondary me-2">Back</a>
      </div>
    </div>
  </form>
</div>




<!-- </div> -->
<!--/ Card layout -->
@endsection
@section('page-script')
<script src="{{ asset('vendor/summernote/dist/summernote-bs5.min.js') }}" type="module"></script>
@vite(['resources/assets/js/marketing-edit.js'])

@endsection