@extends('layouts/layoutMaster')

@section('title', 'Templates')

@section('vendor-style')
@vite([
'resources/assets/vendor/libs/animate-css/animate.scss',
'resources/assets/vendor/libs/spinkit/spinkit.scss',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
])
@endsection

<!-- Page Scripts -->
@section('vendor-script')
@vite([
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

  .nav-tabs .nav-link.active {
    box-shadow: 0 0 0 2px #696cff inset !important;
  }
</style>
@endsection

@section('content')
<!-- Tabs -->
<div class="row">
  <h5>Templates
    <a href="{{ url('/events/' . $event_id . '/tickets') }}" class="btn btn-sm btn-label-dark">Back</a>
  </h5>
</div>

<div class="row form-block">
  <div class="col-12 col-sm-12 col-md-12 col-lg-12">
    <div class="nav-align-top mb-6">
      <input type="hidden" id="event_id" value="{{$event_id}}">
      <input type="hidden" id="ticket_id" value="{{$ticket_id}}">
      <ul class="nav nav-pills mb-4 nav-fill" role="tablist">
        @if($ticket->ticket_type == 2)
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-acknowledgement" aria-controls="navs-pills-acknowledgement" aria-selected="true">Acknowledgement</button>
        </li>
        @endif
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-confirmation" aria-controls="navs-pills-confirmation" aria-selected="true">Confirmation</button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-regret" aria-controls="navs-pills-regret" aria-selected="true">Regret</button>
        </li>
      </ul>
      <div class="tab-content" style="padding: 0.5rem !important;">
        @if($ticket->ticket_type == 2)
        <div class="tab-pane fade" id="navs-pills-acknowledgement" role="tabpanel">
          @if(in_array('A1', $ticket_permission_array) || in_array('A2', $ticket_permission_array) || in_array('A3', $ticket_permission_array))
          @php $firstActive = true; @endphp
          @php $firstPaneActive = true; @endphp
          <div class="nav-align-top nav-tabs-shadow">
            <ul class="nav nav-tabs nav-fill" role="tablist">
              @if(in_array('A1', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $firstActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-ack-sms" aria-controls="navs-justified-ack-sms" aria-selected="true"><span class="d-none d-sm-block"><i class="tf-icons bx bx-message-rounded-dots bx-sm me-1_5 align-text-bottom"></i> SMS</span><i class="bx bx-message-rounded-dots bx-sm d-sm-none"></i></button>
              </li>
              @php $firstActive = false; @endphp
              @endif
              @if(in_array('A2', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $firstActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-ack-email" aria-controls="navs-justified-ack-email" aria-selected="false" tabindex="-1"><span class="d-none d-sm-block"><i class="tf-icons bx bx-envelope bx-sm me-1_5 align-text-bottom"></i> Email</span><i class="bx bx-envelope bx-sm d-sm-none"></i></button>
              </li>
              @php $firstActive = false; @endphp
              @endif
              @if(in_array('A3', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $firstActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-ack-whatsapp" aria-controls="navs-justified-ack-whatsapp" aria-selected="false" tabindex="-1"><span class="d-none d-sm-block"><i class="tf-icons bx bxl-whatsapp bx-sm me-1_5 align-text-bottom"></i> WhatsApp</span><i class="bx bxl-whatsapp bx-sm d-sm-none"></i></button>
              </li>
              @php $firstActive = false; @endphp
              @endif
            </ul>
            <div class="tab-content" style="padding: 0.5rem !important;">
              @if(in_array('A1', $ticket_permission_array))
              <div class="tab-pane fade {{ $firstPaneActive ? 'show active' : '' }}" id="navs-justified-ack-sms" role="tabpanel">
                <form id="ack_sms">
                  @csrf
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="ack_sms_body" class="form-label form-mandatory">Message Body</label>
                      <textarea id="ack_sms_body" name="ack_sms_body" rows="10" class="form-control" placeholder="Start typing..."><?php if (!empty($ticket_template->ack_sms_content)) {
                                                                                                                                      echo trim($ticket_template->ack_sms_content);
                                                                                                                                    } ?></textarea>

                      <div class="mt-2 small">
                        <!-- <strong>Characters:</strong> <span id="ack_charCount">0</span>
                        &nbsp;|&nbsp;
                        <strong>Words:</strong> <span id="ack_wordCount">0</span> -->
                        <strong>Characters:</strong> <span id="ack_charCount">0</span> |
                        <strong>SMS Parts:</strong> <span id="ack_smsParts">0</span> |
                        <strong>Remaining:</strong> <span id="ack_remaining">160</span> |
                        <strong>Encoding:</strong> <span id="ack_encoding">160</span>
                      </div>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="d-flex justify-content-center">
                      <input type="hidden" id="form_submission_status" class="form_submission_status" name="form_submission_status" value="ack_sms">
                      <button type="submit" class="btn rounded-pill btn-label-success me-2" id="ack_sms_submit">Submit</button>
                    </div>
                  </div>
                </form>
              </div>
              @php $firstPaneActive = false; @endphp
              @endif
              @if(in_array('A2', $ticket_permission_array))
              <div class="tab-pane fade {{ $firstPaneActive ? 'show active' : '' }}" id="navs-justified-ack-email" role="tabpanel">
                <form id="ack_email">
                  @csrf
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <label for="ack_email_header_banner" class="form-label form-mandatory text-wrap">Upload Header Banner <span>(strictly follow this Size And Type 650px * 208px[2x, 3x] , png or jpg)</span></label>
                      <input class="form-control" type="file" id="ack_email_header_banner" name="ack_email_header_banner">
                      @if(isset($ticket_template->ack_email_header_banner) && file_exists(storage_path('app/public/ticket-template/' . $ticket_template->ack_email_header_banner)))
                      <div class="d-flex justify-content-center mt-4 mb-4">
                        <img src="{{ asset('storage/ticket-template/' . $ticket_template->ack_email_header_banner) }}" class="custom-img-fit" alt="Event Image">
                        <input type="hidden" id="ticket-template-ack_email_header_banner" name="ticket-template-ack_email_header_banner" value="exist">
                      </div>
                      @endif
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <label for="ack_email_footer_image" class="form-label form-mandatory text-wrap">Upload Footer Image <span>(strictly follow this Size And Type 150px * 100px , png or jpg)</span></label>
                      <input class="form-control" type="file" id="ack_email_footer_image" name="ack_email_footer_image">
                      @if(isset($ticket_template->ack_email_footer_image) && file_exists(storage_path('app/public/ticket-template/' . $ticket_template->ack_email_footer_image)))
                      <div class="d-flex justify-content-center mt-4 mb-4">
                        <img src="{{ asset('storage/ticket-template/' . $ticket_template->ack_email_footer_image) }}" class="custom-img-fit" alt="Event Image">
                        <input type="hidden" id="ticket-template-ack_email_footer_image" name="ticket-template-ack_email_footer_image" value="exist">
                      </div>
                      @endif
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label class="form-label form-mandatory" for="ack_email_subject">Enter Subject</label>
                      <input type="text" class="form-control" id="ack_email_subject" name="ack_email_subject" placeholder="Subject" value="{{@$ticket_template->ack_subject}}">
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="ack_email_body" class="form-label form-mandatory">Email Body</label>
                      <textarea class="summernote" id="ack_email_body" name="ack_email_body">
                      @if(!empty($ticket_template->ack_email_body))
                                                            {{ $ticket_template->ack_email_body; }}
                                                        @endif
                      </textarea>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="ack_email_footer" class="form-label form-mandatory">Email Footer</label>
                      <textarea class="summernote" id="ack_email_footer" name="ack_email_footer">
                      @if(!empty($ticket_template->ack_email_footer))
                                                            {{ $ticket_template->ack_email_footer; }}
                                                        @endif
                      </textarea>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="d-flex justify-content-center">
                      <input type="hidden" id="form_submission_status" class="form_submission_status" name="form_submission_status" value="ack_email">
                      <button type="submit" class="btn rounded-pill btn-label-success me-2" id="ack_email_submit">Submit</button>
                      <a href="{{ url('/events/' . $event_id . '/tickets/template/' . $ticket_id . '/preview-email/A2') }}" target="_blank" class="btn rounded-pill btn-label-info">Preview</a>
                    </div>
                  </div>
                </form>
              </div>
              @php $firstPaneActive = false; @endphp
              @endif
              @if(in_array('A3', $ticket_permission_array))
              <div class="tab-pane fade {{ $firstPaneActive ? 'show active' : '' }}" id="navs-justified-ack-whatsapp" role="tabpanel">

                <form id="ack_whatsapp">
                  @csrf
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="ack_whatsapp_body" class="form-label form-mandatory">JSON Body</label>
                      <textarea id="ack_whatsapp_body" name="ack_whatsapp_body" rows="10" class="form-control" placeholder="Enter JSON code..."><?php if (!empty($ticket_template->ack_whatsapp_content)) {
                                                                                                                                                  echo trim($ticket_template->ack_whatsapp_content);
                                                                                                                                                } ?></textarea>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="d-flex justify-content-center">
                      <input type="hidden" id="form_submission_status" class="form_submission_status" name="form_submission_status" value="ack_whatsapp">
                      <button type="submit" class="btn rounded-pill btn-label-success me-2" id="ack_whatsapp_submit">Submit</button>
                    </div>
                  </div>
                </form>
              </div>
              @php $firstPaneActive = false; @endphp
              @endif
            </div>
          </div>
          @else
          <p style="text-align: center; font-size:x-large;">No Permissions Assigned</p>
          @endif

        </div>
        @endif
        <div class="tab-pane fade active show" id="navs-pills-confirmation" role="tabpanel">
          @if(in_array('C1', $ticket_permission_array) || in_array('C2', $ticket_permission_array) || in_array('C3', $ticket_permission_array) || in_array('C4', $ticket_permission_array) || in_array('C5', $ticket_permission_array) || in_array('C6', $ticket_permission_array) || in_array('C7', $ticket_permission_array) || in_array('C8', $ticket_permission_array))
          @php $secondActive = true; @endphp
          @php $secondPaneActive = true; @endphp
          <div class="nav-align-top nav-tabs-shadow">
            <ul class="nav nav-tabs nav-fill" role="tablist">
              @if(in_array('C1', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $secondActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-con-sms" aria-controls="navs-justified-con-sms" aria-selected="true"><span class="d-none d-sm-block"><i class="tf-icons bx bx-message-rounded-dots bx-sm me-1_5 align-text-bottom"></i> SMS</span><i class="bx bx-message-rounded-dots bx-sm d-sm-none"></i></button>
              </li>
              @php $secondActive = false; @endphp
              @endif
              @if(in_array('C2', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $secondActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-con-email" aria-controls="navs-justified-con-email" aria-selected="false" tabindex="-1"><span class="d-none d-sm-block"><i class="tf-icons bx bx-envelope bx-sm me-1_5 align-text-bottom"></i> Email</span><i class="bx bx-envelope bx-sm d-sm-none"></i></button>
              </li>
              @php $secondActive = false; @endphp
              @endif
              @if(in_array('C3', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $secondActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-con-whatsapp" aria-controls="navs-justified-con-whatsapp" aria-selected="false" tabindex="-1"><span class="d-none d-sm-block"><i class="tf-icons bx bxl-whatsapp bx-sm me-1_5 align-text-bottom"></i> WhatsApp</span><i class="bx bxl-whatsapp bx-sm d-sm-none"></i></button>
              </li>
              @php $secondActive = false; @endphp
              @endif
              @if(in_array('C4', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $secondActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-con-pass1" aria-controls="navs-justified-con-pass1" aria-selected="false" tabindex="-1"><span class="d-none d-sm-block"><i class="tf-icons bx bxs-file-pdf bx-sm me-1_5 align-text-bottom"></i> Pass 1</span><i class="bx bxs-file-pdf bx-sm d-sm-none"></i></button>
              </li>
              @php $secondActive = false; @endphp
              @endif
              @if(in_array('C5', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $secondActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-con-pass2" aria-controls="navs-justified-con-pass2" aria-selected="false" tabindex="-1"><span class="d-none d-sm-block"><i class="tf-icons bx bxs-file-pdf bx-sm me-1_5 align-text-bottom"></i> Pass 2</span><i class="bx bxs-file-pdf bx-sm d-sm-none"></i></button>
              </li>
              @php $secondActive = false; @endphp
              @endif
              @if(in_array('C6', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $secondActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-con-pass3" aria-controls="navs-justified-con-pass3" aria-selected="false" tabindex="-1"><span class="d-none d-sm-block"><i class="tf-icons bx bxs-file-pdf bx-sm me-1_5 align-text-bottom"></i> Pass 3</span><i class="bx bxs-file-pdf bx-sm d-sm-none"></i></button>
              </li>
              @php $secondActive = false; @endphp
              @endif
              @if(in_array('C7', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $secondActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-con-apple-wallet" aria-controls="navs-justified-con-apple-wallet" aria-selected="false" tabindex="-1"><span class="d-none d-sm-block"><i class="tf-icons bx bx-wallet-alt bx-sm me-1_5 align-text-bottom"></i> Apple Wallet</span><i class="bx bx-wallet-alt bx-sm d-sm-none"></i></button>
              </li>
              @php $secondActive = false; @endphp
              @endif
              @if(in_array('C8', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $secondActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-con-google-wallet" aria-controls="navs-justified-con-google-wallet" aria-selected="false" tabindex="-1"><span class="d-none d-sm-block"><i class="tf-icons bx bx-wallet-alt bx-sm me-1_5 align-text-bottom"></i> Google Wallet</span><i class="bx bx-wallet-alt bx-sm d-sm-none"></i></button>
              </li>
              @php $secondActive = false; @endphp
              @endif
            </ul>
            <div class="tab-content" style="padding: 0.5rem !important;">
              @if(in_array('C1', $ticket_permission_array))
              <div class="tab-pane fade {{ $secondPaneActive ? 'show active' : '' }}" id="navs-justified-con-sms" role="tabpanel">
                <form id="con_sms">
                  @csrf
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="con_sms_body" class="form-label form-mandatory">Message Body</label>
                      <textarea id="con_sms_body" name="con_sms_body" rows="10" class="form-control" placeholder="Start typing..."><?php if (!empty($ticket_template->con_sms_content)) {
                                                                                                                                      echo trim($ticket_template->con_sms_content);
                                                                                                                                    } ?></textarea>

                      <div class="mt-2 small">
                        <!-- <strong>Characters:</strong> <span id="con_charCount">0</span>
                        &nbsp;|&nbsp;
                        <strong>Words:</strong> <span id="con_wordCount">0</span> -->
                        <strong>Characters:</strong> <span id="con_charCount">0</span> |
                        <strong>SMS Parts:</strong> <span id="con_smsParts">0</span> |
                        <strong>Remaining:</strong> <span id="con_remaining">160</span> |
                        <strong>Encoding:</strong> <span id="con_encoding">160</span>
                      </div>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="d-flex justify-content-center">
                      <input type="hidden" id="form_submission_status" class="form_submission_status" name="form_submission_status" value="con_sms">
                      <button type="submit" class="btn rounded-pill btn-label-success me-2" id="con_sms_submit">Submit</button>
                    </div>
                  </div>
                </form>
              </div>
              @php $secondPaneActive = false; @endphp
              @endif
              @if(in_array('C2', $ticket_permission_array))
              <div class="tab-pane fade {{ $secondPaneActive ? 'show active' : '' }}" id="navs-justified-con-email" role="tabpanel">
                <form id="con_email">
                  @csrf
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <label for="con_email_header_banner" class="form-label form-mandatory text-wrap">Upload Header Banner <span>(strictly follow this Size And Type 650px * 208px[2x, 3x] , png or jpg)</span></label>
                      <input class="form-control" type="file" id="con_email_header_banner" name="con_email_header_banner">
                      @if(isset($ticket_template->con_email_header_banner) && file_exists(storage_path('app/public/ticket-template/' . $ticket_template->con_email_header_banner)))
                      <div class="d-flex justify-content-center mt-4 mb-4">
                        <img src="{{ asset('storage/ticket-template/' . $ticket_template->con_email_header_banner) }}" class="custom-img-fit" alt="Event Image">
                        <input type="hidden" id="ticket-template-con_email_header_banner" name="ticket-template-con_email_header_banner" value="exist">
                      </div>
                      @endif
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <label for="con_email_footer_image" class="form-label form-mandatory text-wrap">Upload Footer Image <span>(strictly follow this Size And Type 150px * 100px , png or jpg)</span></label>
                      <input class="form-control" type="file" id="con_email_footer_image" name="con_email_footer_image">
                      @if(isset($ticket_template->con_email_footer_image) && file_exists(storage_path('app/public/ticket-template/' . $ticket_template->con_email_footer_image)))
                      <div class="d-flex justify-content-center mt-4 mb-4">
                        <img src="{{ asset('storage/ticket-template/' . $ticket_template->con_email_footer_image) }}" class="custom-img-fit" alt="Event Image">
                        <input type="hidden" id="ticket-template-con_email_footer_image" name="ticket-template-con_email_footer_image" value="exist">
                      </div>
                      @endif
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label class="form-label form-mandatory" for="con_email_subject">Enter Subject</label>
                      <input type="text" class="form-control" id="con_email_subject" name="con_email_subject" placeholder="Subject" value="{{@$ticket_template->con_subject}}">
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <b>Please use this Placeholders for Wallet:</b> <br>
                      For English : <b>{add_google_apple_wallet}</b><br>
                      For Local (Selected Country Language) : <b>{add_google_apple_wallet_local}</b><br>
                    </div>
                    <div class="col-12 col-sm-12 col-md-3 col-lg-3">
                      <label class="form-label" for="add_to_event_code">Add to Calendar Code</label><br>
                      <input type="text" name="add_to_event_code" class="form-control" id="add_to_event_code" value="@if(!empty($ticket_template->calendar_code)){{$ticket_template->calendar_code}}@endif">
                      <b>Example: </b>vo19858325<br>
                      <b>{add_event_code}</b> Fill in the AddEvent code here
                    </div>
                    <div class="col-12 col-sm-12 col-md-3 col-lg-3">
                      <label class="form-label" for="share_url">Add to share this event url</label><br>
                      <input type="text" name="share_url" class="form-control" id="share_url" value="@if(@$ticket_template->share_url != ''){{@$ticket_template->share_url}}@endif">
                      <b>Example: </b>facades.ind.in/pune<br>
                      <b>{add_share_code}</b> Fill in the Share this with your Network code here
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="con_email_body" class="form-label form-mandatory">Email Body</label>
                      <textarea class="summernote" id="con_email_body" name="con_email_body">
                      @if(!empty($ticket_template->con_email_body))
                                                            {{ $ticket_template->con_email_body; }}
                                                        @endif
                      </textarea>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="con_email_footer" class="form-label form-mandatory">Email Footer</label>
                      <textarea class="summernote" id="con_email_footer" name="con_email_footer">
                      @if(!empty($ticket_template->con_email_footer))
                                                            {{ $ticket_template->con_email_footer; }}
                                                        @endif
                      </textarea>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="d-flex justify-content-center">
                      <input type="hidden" id="form_submission_status" class="form_submission_status" name="form_submission_status" value="con_email">
                      <button type="submit" class="btn rounded-pill btn-label-success me-2" id="con_email_submit">Submit</button>
                      <a href="{{ url('/events/' . $event_id . '/tickets/template/' . $ticket_id . '/preview-email/C2') }}" target="_blank" class="btn rounded-pill btn-label-info">Preview</a>
                    </div>
                  </div>
                </form>
              </div>
              @php $secondPaneActive = false; @endphp
              @endif
              @if(in_array('C3', $ticket_permission_array))
              <div class="tab-pane fade {{ $secondPaneActive ? 'show active' : '' }}" id="navs-justified-con-whatsapp" role="tabpanel">
                <form id="con_whatsapp">
                  @csrf
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="con_whatsapp_body" class="form-label form-mandatory">JSON Body</label>
                      <textarea id="con_whatsapp_body" name="con_whatsapp_body" rows="10" class="form-control" placeholder="Enter JSON code..."><?php if (!empty($ticket_template->con_whatsapp_content)) {
                                                                                                                                                  echo trim($ticket_template->con_whatsapp_content);
                                                                                                                                                } ?></textarea>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="d-flex justify-content-center">
                      <input type="hidden" id="form_submission_status" class="form_submission_status" name="form_submission_status" value="con_whatsapp">
                      <button type="submit" class="btn rounded-pill btn-label-success me-2" id="con_whatsapp_submit">Submit</button>
                    </div>
                  </div>
                </form>
              </div>
              @php $secondPaneActive = false; @endphp
              @endif
              @if(in_array('C4', $ticket_permission_array))
              <div class="tab-pane fade {{ $secondPaneActive ? 'show active' : '' }}" id="navs-justified-con-pass1" role="tabpanel">
                <form id="ticket_pass_1">
                  @csrf
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <label for="pass_1_header_banner" class="form-label form-mandatory text-wrap">Upload Header Banner <span>(Maximum Size And Type 1200px * 500px, png or jpg)</span></label>
                      <input class="form-control" type="file" id="pass_1_header_banner" name="pass_1_header_banner">
                      @if(isset($ticket_template->pass_1_header_image) && file_exists(storage_path('app/public/ticket-template/' . $ticket_template->pass_1_header_image)))
                      <div class="d-flex justify-content-center mt-4 mb-4">
                        <img src="{{ asset('storage/ticket-template/' . $ticket_template->pass_1_header_image) }}" class="custom-img-fit" alt="Event Image">
                        <input type="hidden" id="pass-1-header_banner" name="pass-1-header_banner" value="exist">
                      </div>
                      @endif
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <label for="pass_1_footer_image" class="form-label form-mandatory text-wrap">Upload Footer Image <span>(Maximum Size And Type 1100px * 300px , png or jpg)</span></label>
                      <input class="form-control" type="file" id="pass_1_footer_image" name="pass_1_footer_image">
                      @if(isset($ticket_template->pass_1_footer_image) && file_exists(storage_path('app/public/ticket-template/' . $ticket_template->pass_1_footer_image)))
                      <div class="d-flex justify-content-center mt-4 mb-4">
                        <img src="{{ asset('storage/ticket-template/' . $ticket_template->pass_1_footer_image) }}" class="custom-img-fit" alt="Event Image">
                        <input type="hidden" id="pass-1-footer_image" name="pass-1-footer_image" value="exist">
                      </div>
                      @endif
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <label class="form-label form-mandatory" for="pass_1_file_name">Enter Confirmation Attachment File Name</label>
                      <input type="text" class="form-control" id="pass_1_file_name" name="pass_1_file_name" placeholder="Enter File Name" value="{{@$ticket_template->pass_1_file_name}}">
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="d-flex justify-content-center">
                      <input type="hidden" id="form_submission_status" class="form_submission_status" name="form_submission_status" value="pass_1">
                      <button type="submit" class="btn rounded-pill btn-label-success me-2" id="pass_1_submit">Submit</button>
                      <!-- <a href="{{ url('/events/' . $event_id . '/tickets/template/' . $ticket_id . '/preview-email/C2') }}" target="_blank" class="btn rounded-pill btn-label-info">Preview</a> -->
                    </div>
                  </div>
                </form>
              </div>
              @php $secondPaneActive = false; @endphp
              @endif
              @if(in_array('C5', $ticket_permission_array))
              <div class="tab-pane fade {{ $secondPaneActive ? 'show active' : '' }}" id="navs-justified-con-pass2" role="tabpanel">
                <p>
                  Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies cupcake gummi
                  bears
                  cake chocolate. pass2
                </p>
                <p class="mb-0">
                  Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet roll icing
                  sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly jelly-o tart brownie
                  jelly.
                </p>
              </div>
              @php $secondPaneActive = false; @endphp
              @endif
              @if(in_array('C6', $ticket_permission_array))
              <div class="tab-pane fade {{ $secondPaneActive ? 'show active' : '' }}" id="navs-justified-con-pass3" role="tabpanel">
                <p>
                  Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies cupcake gummi
                  bears
                  cake chocolate. pass3
                </p>
                <p class="mb-0">
                  Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet roll icing
                  sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly jelly-o tart brownie
                  jelly.
                </p>
              </div>
              @php $secondPaneActive = false; @endphp
              @endif
              @if(in_array('C7', $ticket_permission_array))
              <div class="tab-pane fade {{ $secondPaneActive ? 'show active' : '' }}" id="navs-justified-con-apple-wallet" role="tabpanel">
                <form id="apple_wallet">
                  @csrf
                  <div class="row">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-4 mb-4">
                      <label class="switch switch-square">
                        <input type="hidden" name="text_color" value="0">
                        <input
                          type="checkbox"
                          class="switch-input"
                          name="text_color"
                          id="text_color"
                          value="1"
                          @if(!empty($wallet_template->text_color) && $wallet_template->text_color == '1') checked @endif
                        >
                        <span class="switch-toggle-slider">
                          <span class="switch-on"><i class="bx bx-check"></i></span>
                          <span class="switch-off"><i class="bx bx-x"></i></span>
                        </span>
                        <span class="switch-label">Enable to change the text Colour to Black</span>
                      </label>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-4 mb-4">
                      <label for="apple_wallet_banner" class="form-label form-mandatory text-wrap">Upload Banner <span>( Maximum Size And Type 1125px * 432px, png )</span></label>
                      <input class="form-control" type="file" id="apple_wallet_banner" name="apple_wallet_banner">
                      @if(isset($wallet_template->apple_header_banner) && file_exists(storage_path('app/public/ticket-template/' . $wallet_template->apple_header_banner)))
                      <div class="d-flex justify-content-center mt-4 mb-4">
                        <img src="{{ asset('storage/ticket-template/' . $wallet_template->apple_header_banner) }}" class="custom-img-fit" alt="Event Image">
                        <input type="hidden" id="apple_wallet_preview_banner" name="apple_wallet_preview_banner" value="exist">
                      </div>
                      @endif
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-4 mb-4">
                      <label class="form-mandatory" for="event_description"><b>Event Description</b> </label>
                      <input type="text" class="form-control" id="event_description" name="event_description" placeholder="Enter Event Description" value="{{@$wallet_template->event_description}}">
                      <span><b>Example : </b> Pass ZWOF Istanbul-2024</span>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-4 mb-4">
                      <label class="form-mandatory" for="latest_agenda"><b>Latest Agenda</b> </label>
                      <input type="Text" class="form-control" id="latest_agenda" name="latest_agenda" placeholder="Enter Website URL" value="{{@$wallet_template->agenda_url}}">
                      <span><b>Example : </b>https://facades.london/#schedule</span>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-4 mb-4">
                      <label class="form-mandatory" for="venue_link"><b>Venue</b> </label>
                      <input type="text" class="form-control" id="venue_link" name="venue_link" placeholder="Enter Map Link" value="{{@$wallet_template->venue_link}}">
                      <span><b>Example : </b>https://maps.app.goo.gl/YKrfqvMSa297r7QSA</span>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-4 mb-4">
                      <label class="form-mandatory" for="calendar_link"><b>Add to Calendar</b> </label>
                      <input type="text" class="form-control" id="calendar_link" name="calendar_link" placeholder="Enter Calendar Short Code URL" value="{{@$wallet_template->calendar_link}}">
                      <span><b>Example : </b>https://evt.to/emumoghiw</span>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-4 mb-4">
                      <label class="form-mandatory" for="lat_lon"><b>Latitude Longitude</b> </label>
                      <input type="text" class="form-control" id="lat_lon" name="lat_lon" placeholder="Enter Latitude Longitude" value="{{@$wallet_template->latitude_longitude}}">
                      <span><b>Example : </b>41.0445707715486, 28.989231254664887</span>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-4 mb-4">
                      <label><b>Rounded one is Latitude and Longitude</b></label><br>
                      <a target="_blank" href="https://zak.glass/2023/images/lat_lon_ex.png"><img src="https://zak.glass/2023/images/lat_lon_ex.png" class="user-photo" alt="Example" style="width: 300px;"></a>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-4 mb-4">
                      <label class="form-mandatory" for="about_event"><b>About the Event</b> </label>
                      <textarea class="form-control" id="about_event" name="about_event"><?php echo @$wallet_template->about_event; ?></textarea>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 mt-4 mb-4">
                      <label class="form-mandatory" for="bgcolor"><b>Background Colour</b> </label>
                      <input type="text" class="form-control" id="bgcolor" name="bgcolor" placeholder="Enter Background Colour" value="{{@$wallet_template->bgcolor}}">
                      <span><b>Example : </b>#bd7c96</span>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="d-flex justify-content-center">
                      <input type="hidden" id="form_submission_status" class="form_submission_status" name="form_submission_status" value="apple_pass">
                      <button type="submit" class="btn rounded-pill btn-label-success me-2" id="save_apple_wallet_submit">Submit</button>
                      <!-- <a href="https://reg.zak.glass/events/1/tickets/template/1/preview-email/C2" target="_blank" class="btn rounded-pill btn-label-info">Preview</a> -->
                    </div>
                  </div>
                </form>
              </div>
              @php $secondPaneActive = false; @endphp
              @endif
              @if(in_array('C8', $ticket_permission_array))
              <div class="tab-pane fade {{ $secondPaneActive ? 'show active' : '' }}" id="navs-justified-con-google-wallet" role="tabpanel">
                <p>
                  Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies cupcake gummi
                  bears
                  cake chocolate. google-wallet
                </p>
                <p class="mb-0">
                  Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet roll icing
                  sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly jelly-o tart brownie
                  jelly.
                </p>
              </div>
              @php $secondPaneActive = false; @endphp
              @endif
            </div>
          </div>
          @else
          <p style="text-align: center; font-size:x-large;">No Permissions Assigned</p>
          @endif
        </div>
        <div class="tab-pane fade" id="navs-pills-regret" role="tabpanel">
          @if(in_array('R1', $ticket_permission_array) || in_array('R2', $ticket_permission_array) || in_array('R3', $ticket_permission_array))
          @php $thirdActive = true; @endphp
          @php $thirdPaneActive = true; @endphp
          <div class="nav-align-top nav-tabs-shadow">
            <ul class="nav nav-tabs nav-fill" role="tablist">
              @if(in_array('R1', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $thirdActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-regret-sms" aria-controls="navs-justified-regret-sms" aria-selected="true"><span class="d-none d-sm-block"><i class="tf-icons bx bx-message-rounded-dots bx-sm me-1_5 align-text-bottom"></i> SMS</span><i class="bx bx-message-rounded-dots bx-sm d-sm-none"></i></button>
              </li>
              @php $thirdActive = false; @endphp
              @endif
              @if(in_array('R2', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $thirdActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-regret-email" aria-controls="navs-justified-regret-email" aria-selected="false" tabindex="-1"><span class="d-none d-sm-block"><i class="tf-icons bx bx-envelope bx-sm me-1_5 align-text-bottom"></i> Email</span><i class="bx bx-envelope bx-sm d-sm-none"></i></button>
              </li>
              @php $thirdActive = false; @endphp
              @endif
              @if(in_array('R3', $ticket_permission_array))
              <li class="nav-item" role="presentation">
                <button type="button" class="nav-link {{ $thirdActive ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-regret-whatsapp" aria-controls="navs-justified-regret-whatsapp" aria-selected="false" tabindex="-1"><span class="d-none d-sm-block"><i class="tf-icons bx bxl-whatsapp bx-sm me-1_5 align-text-bottom"></i> WhatsApp</span><i class="bx bxl-whatsapp bx-sm d-sm-none"></i></button>
              </li>
              @php $thirdActive = false; @endphp
              @endif
            </ul>
            <div class="tab-content" style="padding: 0.5rem !important;">
              @if(in_array('R1', $ticket_permission_array))
              <div class="tab-pane fade {{ $thirdPaneActive ? 'show active' : '' }}" id="navs-justified-regret-sms" role="tabpanel">
                <form id="reg_sms">
                  @csrf
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="reg_sms_body" class="form-label form-mandatory">Message Body</label>
                      <textarea id="reg_sms_body" name="reg_sms_body" rows="10" class="form-control" placeholder="Start typing..."><?php if (!empty($ticket_template->reg_sms_content)) {
                                                                                                                                      echo trim($ticket_template->reg_sms_content);
                                                                                                                                    } ?></textarea>

                      <div class="mt-2 small">
                        <!-- <strong>Characters:</strong> <span id="reg_charCount">0</span>
                        &nbsp;|&nbsp;
                        <strong>Words:</strong> <span id="reg_wordCount">0</span> -->
                        <strong>Characters:</strong> <span id="reg_charCount">0</span> |
                        <strong>SMS Parts:</strong> <span id="reg_smsParts">0</span> |
                        <strong>Remaining:</strong> <span id="reg_remaining">160</span> |
                        <strong>Encoding:</strong> <span id="reg_encoding">160</span>
                      </div>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="d-flex justify-content-center">
                      <input type="hidden" id="form_submission_status" class="form_submission_status" name="form_submission_status" value="reg_sms">
                      <button type="submit" class="btn rounded-pill btn-label-success me-2" id="reg_sms_submit">Submit</button>
                    </div>
                  </div>
                </form>
              </div>
              @php $thirdPaneActive = false; @endphp
              @endif
              @if(in_array('R2', $ticket_permission_array))
              <div class="tab-pane fade {{ $thirdPaneActive ? 'show active' : '' }}" id="navs-justified-regret-email" role="tabpanel">
                <form id="reg_email">
                  @csrf
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <label for="reg_email_header_banner" class="form-label form-mandatory text-wrap">Upload Header Banner <span>(strictly follow this Size And Type 650px * 208px[2x, 3x] , png or jpg)</span></label>
                      <input class="form-control" type="file" id="reg_email_header_banner" name="reg_email_header_banner">
                      @if(isset($ticket_template->reg_email_header_banner) && file_exists(storage_path('app/public/ticket-template/' . $ticket_template->reg_email_header_banner)))
                      <div class="d-flex justify-content-center mt-4 mb-4">
                        <img src="{{ asset('storage/ticket-template/' . $ticket_template->reg_email_header_banner) }}" class="custom-img-fit" alt="Event Image">
                        <input type="hidden" id="ticket-template-reg_email_header_banner" name="ticket-template-reg_email_header_banner" value="exist">
                      </div>
                      @endif
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <label for="reg_email_footer_image" class="form-label form-mandatory text-wrap">Upload Footer Image <span>(strictly follow this Size And Type 150px * 100px , png or jpg)</span></label>
                      <input class="form-control" type="file" id="reg_email_footer_image" name="reg_email_footer_image">
                      @if(isset($ticket_template->reg_email_footer_image) && file_exists(storage_path('app/public/ticket-template/' . $ticket_template->reg_email_footer_image)))
                      <div class="d-flex justify-content-center mt-4 mb-4">
                        <img src="{{ asset('storage/ticket-template/' . $ticket_template->reg_email_footer_image) }}" class="custom-img-fit" alt="Event Image">
                        <input type="hidden" id="ticket-template-reg_email_footer_image" name="ticket-template-reg_email_footer_image" value="exist">
                      </div>
                      @endif
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label class="form-label form-mandatory" for="reg_email_subject">Enter Subject</label>
                      <input type="text" class="form-control" id="reg_email_subject" name="reg_email_subject" placeholder="Subject" value="{{@$ticket_template->reg_subject}}">
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="reg_email_body" class="form-label form-mandatory">Email Body</label>
                      <textarea class="summernote" id="reg_email_body" name="reg_email_body">
                      @if(!empty($ticket_template->reg_email_body))
                                                            {{ $ticket_template->reg_email_body; }}
                                                        @endif
                      </textarea>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="reg_email_footer" class="form-label form-mandatory">Email Footer</label>
                      <textarea class="summernote" id="reg_email_footer" name="reg_email_footer">
                      @if(!empty($ticket_template->reg_email_footer))
                                                            {{ $ticket_template->reg_email_footer; }}
                                                        @endif
                      </textarea>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="d-flex justify-content-center">
                      <input type="hidden" id="form_submission_status" class="form_submission_status" name="form_submission_status" value="reg_email">
                      <button type="submit" class="btn rounded-pill btn-label-success me-2" id="reg_email_submit">Submit</button>
                      <a href="{{ url('/events/' . $event_id . '/tickets/template/' . $ticket_id . '/preview-email/R2') }}" target="_blank" class="btn rounded-pill btn-label-info">Preview</a>
                    </div>
                  </div>
                </form>
              </div>
              @php $thirdPaneActive = false; @endphp
              @endif
              @if(in_array('R3', $ticket_permission_array))
              <div class="tab-pane fade {{ $thirdPaneActive ? 'show active' : '' }}" id="navs-justified-regret-whatsapp" role="tabpanel">
                <form id="reg_whatsapp">
                  @csrf
                  <div class="row mt-4 mb-4">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label for="reg_whatsapp_body" class="form-label form-mandatory">JSON Body</label>
                      <textarea id="reg_whatsapp_body" name="reg_whatsapp_body" rows="10" class="form-control" placeholder="Enter JSON code..."><?php if (!empty($ticket_template->reg_whatsapp_content)) {
                                                                                                                                                  echo trim($ticket_template->reg_whatsapp_content);
                                                                                                                                                } ?></textarea>
                    </div>
                  </div>
                  <div class="row mt-4 mb-4">
                    <div class="d-flex justify-content-center">
                      <input type="hidden" id="form_submission_status" class="form_submission_status" name="form_submission_status" value="reg_whatsapp">
                      <button type="submit" class="btn rounded-pill btn-label-success me-2" id="reg_whatsapp_submit">Submit</button>
                    </div>
                  </div>
                </form>
              </div>
              @php $thirdPaneActive = false; @endphp
              @endif
            </div>
          </div>
          @else
          <p style="text-align: center; font-size:x-large;">No Permissions Assigned</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Pills -->
@endsection
@section('page-script')
<script src="{{ asset('vendor/summernote/dist/summernote-bs5.min.js') }}" type="module"></script>

@vite(['resources/assets/js/ticket-template.js'])
@endsection