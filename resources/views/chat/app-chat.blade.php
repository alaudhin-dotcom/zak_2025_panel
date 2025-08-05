@php
use Illuminate\Support\Facades\Auth;
@endphp
@extends('layouts/layoutMaster')

@section('title', 'Chat - Apps')

@section('vendor-style')
@vite('resources/assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.scss')
@endsection

@section('page-style')
@vite('resources/assets/vendor/scss/pages/app-chat.scss')

<style>
  .chat-history-body-preview-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
  }

  .preview-card {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    position: relative;
    max-width: 100%;
  }

  .preview-card img {
    max-width: 100%;
    border-radius: 5px;
  }

  .caption-box {
    margin-top: 10px;
  }

  .close-preview {
    position: absolute;
    top: 10px;
    right: 10px;
    background: red;
    color: white;
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    font-size: 18px;
    cursor: pointer;
  }
</style>
@endsection

@section('vendor-script')
@vite('resources/assets/vendor/libs/bootstrap-maxlength/bootstrap-maxlength.js')
@endsection


@section('content')
<meta name="user-id" content="{{ auth()->id() }}">
<div class="app-chat overflow-hidden card">
  <div class="row g-0">
    <!-- Sidebar Left -->
    <!-- <div class="col app-chat-sidebar-left app-sidebar overflow-hidden" id="app-chat-sidebar-left">
      <div class="chat-sidebar-left-user sidebar-header d-flex flex-column justify-content-center align-items-center flex-wrap px-6 pt-12">
        <div class="avatar avatar-xl avatar-online chat-sidebar-avatar">
          <img src="{{asset('assets/img/avatars/1.png')}}" alt="Avatar" class="rounded-circle">
        </div>
        <h5 class="mt-4 mb-0">John Doe</h5>
        <span>Admin</span>
        <i class="bx bx-x bx-lg cursor-pointer close-sidebar" data-bs-toggle="sidebar" data-overlay data-target="#app-chat-sidebar-left"></i>
      </div>
      <div class="sidebar-body px-6 pb-6">
        <div class="my-6">
          <label for="chat-sidebar-left-user-about" class="text-uppercase text-muted mb-1">About</label>
          <textarea id="chat-sidebar-left-user-about" class="form-control chat-sidebar-left-user-about" rows="3" maxlength="120">Hey there, we’re just writing to let you know that you’ve been subscribed to a repository on GitHub.</textarea>
        </div>
        <div class="my-6">
          <p class="text-uppercase text-muted mb-1">Status</p>
          <div class="d-grid gap-2 pt-2 text-heading ms-2">
            <div class="form-check form-check-success">
              <input name="chat-user-status" class="form-check-input" type="radio" value="active" id="user-active" checked>
              <label class="form-check-label" for="user-active">Online</label>
            </div>
            <div class="form-check form-check-warning">
              <input name="chat-user-status" class="form-check-input" type="radio" value="away" id="user-away">
              <label class="form-check-label" for="user-away">Away</label>
            </div>
            <div class="form-check form-check-danger">
              <input name="chat-user-status" class="form-check-input" type="radio" value="busy" id="user-busy">
              <label class="form-check-label" for="user-busy">Do not Disturb</label>
            </div>
            <div class="form-check form-check-secondary">
              <input name="chat-user-status" class="form-check-input" type="radio" value="offline" id="user-offline">
              <label class="form-check-label" for="user-offline">Offline</label>
            </div>
          </div>
        </div>
        <div class="my-6">
          <p class="text-uppercase text-muted mb-1">Settings</p>
          <ul class="list-unstyled d-grid gap-4 ms-2 pt-2 text-heading">
            <li class="d-flex justify-content-between align-items-center">
              <div>
                <i class='bx bx-lock-alt me-1'></i>
                <span class="align-middle">Two-step Verification</span>
              </div>
              <div class="form-check form-switch mb-0 me-1">
                <input type="checkbox" class="form-check-input" checked />
              </div>
            </li>
            <li class="d-flex justify-content-between align-items-center">
              <div>
                <i class='bx bx-bell me-1'></i>
                <span class="align-middle">Notification</span>
              </div>
              <div class="form-check form-switch mb-0 me-1">
                <input type="checkbox" class="form-check-input" />
              </div>
            </li>
            <li>
              <i class="bx bx-user me-1"></i>
              <span class="align-middle">Invite Friends</span>
            </li>
            <li>
              <i class="bx bx-trash me-1"></i>
              <span class="align-middle">Delete Account</span>
            </li>
          </ul>
        </div>
        <div class="d-flex mt-6">
          <button class="btn btn-primary w-100" data-bs-toggle="sidebar" data-overlay data-target="#app-chat-sidebar-left"><i class='bx bx-log-out bx-sm me-2'></i>Logout</button>
        </div>
      </div>
    </div> -->
    <!-- /Sidebar Left-->

    <!-- Chat & Contacts -->
    <div class="col app-chat-contacts app-sidebar flex-grow-0 overflow-hidden border-end" id="app-chat-contacts">
      <div class="sidebar-header px-6 border-bottom d-flex align-items-center">
        <div class="d-flex align-items-center me-6 me-lg-0">
          <div class="flex-shrink-0 avatar avatar-online me-4" data-bs-toggle="sidebar" data-overlay="app-overlay-ex" data-target="#app-chat-sidebar-left">
            <img class="user-avatar rounded-circle cursor-pointer auth_img" src="{{ Auth::user() ? Auth::user()->profile_photo_url : asset('assets/img/avatars/1.png') }}" alt="Avatar">
          </div>
          <div class="flex-grow-1 input-group input-group-merge rounded-pill">
            <span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search bx-sm"></i></span>
            <input type="text" class="form-control chat-search-input" placeholder="Search..." aria-label="Search..." aria-describedby="basic-addon-search31">
          </div>
        </div>
        <i class="bx bx-x bx-lg cursor-pointer position-absolute top-50 end-0 translate-middle d-lg-none d-block" data-overlay data-bs-toggle="sidebar" data-target="#app-chat-contacts"></i>
      </div>
      <div class="sidebar-body">

        <!-- Chats -->
        <!-- <ul class="list-unstyled chat-contact-list py-2 mb-0" id="chat-list">
          <li class="chat-contact-list-item chat-contact-list-item-title mt-0">
            <h5 class="text-primary mb-0">Chats</h5>
          </li>
          <li class="chat-contact-list-item chat-list-item-0 d-none">
            <h6 class="text-muted mb-0">No Chats Found</h6>
          </li>
          <li class="chat-contact-list-item mb-1">
            <a class="d-flex align-items-center">
              <div class="flex-shrink-0 avatar avatar-online">
                <img src="{{asset('assets/img/avatars/13.png')}}" alt="Avatar" class="rounded-circle">
              </div>
              <div class="chat-contact-info flex-grow-1 ms-4">
                <div class="d-flex justify-content-between align-items-center">
                  <h6 class="chat-contact-name text-truncate m-0 fw-normal">Waldemar Mannering</h6>
                  <small class="text-muted">5 Minutes</small>
                </div>
                <small class="chat-contact-status text-truncate">Refer friends. Get rewards.</small>
              </div>
            </a>
          </li>
          <li class="chat-contact-list-item active mb-1">
            <a class="d-flex align-items-center">
              <div class="flex-shrink-0 avatar avatar-offline">
                <img src="{{asset('assets/img/avatars/4.png')}}" alt="Avatar" class="rounded-circle">
              </div>
              <div class="chat-contact-info flex-grow-1 ms-4">
                <div class="d-flex justify-content-between align-items-center">
                  <h6 class="chat-contact-name text-truncate fw-normal m-0">Felecia Rower</h6>
                  <small class="text-muted">30 Minutes</small>
                </div>
                <small class="chat-contact-status text-truncate">I will purchase it for sure. 👍</small>
              </div>
            </a>
          </li>
          <li class="chat-contact-list-item mb-0">
            <a class="d-flex align-items-center">
              <div class="flex-shrink-0 avatar avatar-busy">
                <span class="avatar-initial rounded-circle bg-label-success">CM</span>
              </div>
              <div class="chat-contact-info flex-grow-1 ms-4">
                <div class="d-flex justify-content-between align-items-center">
                  <h6 class="chat-contact-name text-truncate fw-normal m-0">Calvin Moore</h6>
                  <small class="text-muted">1 Day</small>
                </div>
                <small class="chat-contact-status text-truncate">If it takes long you can mail inbox user</small>
              </div>
            </a>
          </li>
        </ul> -->
        <!-- Contacts -->
        <ul class="list-unstyled chat-contact-list mb-0 py-2" id="contact-list">
          <li class="chat-contact-list-item chat-contact-list-item-title mt-0">
            <h5 class="text-primary mb-0">Contacts</h5>
          </li>
          <li class="chat-contact-list-item contact-list-item-0 d-none">
            <h6 class="text-muted mb-0">No Contacts Found</h6>
          </li>
          <?php
          foreach ($users as $user) { ?>
            <li class="chat-contact-list-item user-lists" data-id="<?php echo $user->id; ?>" data-name="<?php echo $user->name; ?>" data-email="<?php echo $user->email; ?>" data-image="{{ $user->profile_photo_url ? $user->profile_photo_url : asset('assets/img/avatars/1.png') }}">
              <a class="d-flex align-items-center">
                <div class="flex-shrink-0 avatar">
                  <img src="{{ $user->profile_photo_url ? $user->profile_photo_url : asset('assets/img/avatars/1.png') }}" alt="Avatar" class="rounded-circle">
                  <!-- <img src="{{ Auth::user() ? Auth::user()->profile_photo_url : asset('assets/img/avatars/1.png') }}" alt class="rounded-circle"> -->
                </div>
                <div class="chat-contact-info flex-grow-1 ms-4">
                  <h6 class="chat-contact-name text-truncate m-0 fw-normal"><?php echo $user->name; ?> <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger ms-1_5 pt-50" id="unread_count_{{$user->id}}"><?php if ($user->unread_count > 0) {
                                                                                                                                                                                                                                    echo $user->unread_count;
                                                                                                                                                                                                                                  } ?></span></h6>
                  <small class="chat-contact-status text-truncate"><?php echo $user->email; ?></small>
                </div>
              </a>
            </li>
          <?php } ?>
        </ul>
      </div>
    </div>
    <!-- /Chat contacts -->

    <!-- Chat History -->
    <div class="col app-chat-history">
      <!-- <div class="chat-history-wrapper" style="">
    </div> -->
      <div class="chat-history-wrapper" data-user-id=''>
        <div class="chat-history-header border-bottom">
          <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex overflow-hidden align-items-center">
              <i class="bx bx-menu bx-lg cursor-pointer d-lg-none d-block me-4" data-bs-toggle="sidebar" data-overlay data-target="#app-chat-contacts"></i>
              <div class="flex-shrink-0 avatar avatar-online">
                <img src="" alt="Avatar" class="rounded-circle head-append-image" data-bs-toggle="sidebar" data-overlay data-target="#app-chat-sidebar-right">
              </div>
              <div class="chat-contact-info flex-grow-1 ms-4">
                <h6 class="m-0 fw-normal head-append-name"></h6>
                <!-- <small class="user-status text-body head-append-email"></small> -->
                <small class="user-status text-body head-append-typing"></small>
              </div>
            </div>
            <div class="chat-history-body-preview-overlay d-none">
              <div class="preview-card">
                <button class="close-preview">&times;</button>
                <div id="attachment-preview" class="mt-8 d-flex flex-wrap gap-2"></div>
                <div class="caption-box">
                  <input class="form-control message-input-attachment border-0 me-4 shadow-none" placeholder="Type your message here...">
                  <div class="message-actions d-flex align-items-center">
                    <button class="btn btn-primary d-flex send-msg-btn" id="send-btn-attachment">
                      <i class="bx bx-paper-plane bx-sm"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <!-- <div class="d-flex align-items-center">
              <i class="bx bx-phone bx-md cursor-pointer d-sm-inline-flex d-none btn btn-icon text-secondary me-1"></i>
              <i class="bx bx-video bx-md cursor-pointer d-sm-inline-flex d-none btn btn-icon text-secondary me-1"></i>
              <i class="bx bx-search bx-md cursor-pointer d-sm-inline-flex d-none btn btn-icon text-secondary me-1"></i>
              <div class="dropdown">
                <button class="btn btn-icon text-secondary dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="true" id="chat-header-actions"><i class="bx bx-dots-vertical-rounded bx-md"></i></button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="chat-header-actions">
                  <a class="dropdown-item" href="javascript:void(0);">View Contact</a>
                  <a class="dropdown-item" href="javascript:void(0);">Mute Notifications</a>
                  <a class="dropdown-item" href="javascript:void(0);">Block Contact</a>
                  <a class="dropdown-item" href="javascript:void(0);">Clear Chat</a>
                  <a class="dropdown-item" href="javascript:void(0);">Report</a>
                </div>
              </div>
            </div> -->
          </div>
        </div>
        <div class="chat-history-body">

          <ul class="list-unstyled chat-history">

          </ul>
          <!-- Attachment Preview Overlay -->


        </div>

        <!-- Chat message form -->
        <div class="chat-history-footer shadow-xs">
          <form class="form-send-message d-flex justify-content-between align-items-center ">
            <input class="form-control message-input border-0 me-4 shadow-none" placeholder="Type your message here...">
            <div class="message-actions d-flex align-items-center">
              <i class="speech-to-text bx bx-microphone bx-md btn btn-icon cursor-pointer text-heading"></i>
              <label for="attach-doc" class="form-label mb-0">
                <i class="bx bx-paperclip bx-md cursor-pointer btn btn-icon mx-1 text-heading"></i>
                <input type="file" id="attach-doc" class="attach-doc" hidden multiple>
              </label>
              <button class="btn btn-primary d-flex send-msg-btn" id="send-btn">
                <span class="align-middle d-md-inline-block d-none">Send</span>
                <i class="bx bx-paper-plane bx-sm ms-md-2 ms-0"></i>
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>
    <!-- /Chat History -->

    <!-- Sidebar Right -->
    <div class="col app-chat-sidebar-right app-sidebar overflow-hidden" id="app-chat-sidebar-right">
      <div class="sidebar-header d-flex flex-column justify-content-center align-items-center flex-wrap px-6 pt-12">
        <div class="avatar avatar-xl avatar-online chat-sidebar-avatar">
          <img src="{{asset('assets/img/avatars/4.png')}}" alt="Avatar" class="rounded-circle">
        </div>
        <h5 class="mt-4 mb-0">Felecia Rower</h5>
        <span>NextJS Developer</span>
        <i class="bx bx-x bx-lg cursor-pointer close-sidebar d-block" data-bs-toggle="sidebar" data-overlay data-target="#app-chat-sidebar-right"></i>
      </div>
      <div class="sidebar-body p-6 pt-0">
        <div class="my-6">
          <p class="text-uppercase mb-1 text-muted">About</p>
          <p class="mb-0">It is a long established fact that a reader will be distracted by the readable content .</p>
        </div>
        <div class="my-6">
          <p class="text-uppercase mb-1 text-muted">Personal Information</p>
          <ul class="list-unstyled d-grid gap-4 mb-0 ms-2 py-2 text-heading">
            <li class="d-flex align-items-center">
              <i class='bx bx-envelope'></i>
              <span class="align-middle ms-2">josephGreen@email.com</span>
            </li>
            <li class="d-flex align-items-center">
              <i class='bx bx-phone-call'></i>
              <span class="align-middle ms-2">+1(123) 456 - 7890</span>
            </li>
            <li class="d-flex align-items-center">
              <i class='bx bx-time-five'></i>
              <span class="align-middle ms-2">Mon - Fri 10AM - 8PM</span>
            </li>
          </ul>
        </div>
        <div class="my-6">
          <p class="text-uppercase text-muted mb-1">Options</p>
          <ul class="list-unstyled d-grid gap-4 ms-2 py-2 text-heading">
            <li class="cursor-pointer d-flex align-items-center">
              <i class='bx bx-bookmark'></i>
              <span class="align-middle ms-2">Add Tag</span>
            </li>
            <li class="cursor-pointer d-flex align-items-center">
              <i class='bx bx-star'></i>
              <span class="align-middle ms-2">Important Contact</span>
            </li>
            <li class="cursor-pointer d-flex align-items-center">
              <i class='bx bx-image-alt'></i>
              <span class="align-middle ms-2">Shared Media</span>
            </li>
            <li class="cursor-pointer d-flex align-items-center">
              <i class='bx bx-trash'></i>
              <span class="align-middle ms-2">Delete Contact</span>
            </li>
            <li class="cursor-pointer d-flex align-items-center">
              <i class='bx bx-block'></i>
              <span class="align-middle ms-2">Block Contact</span>
            </li>
          </ul>
        </div>
        <div class="d-flex mt-6">
          <button class="btn btn-danger w-100" data-bs-toggle="sidebar" data-overlay data-target="#app-chat-sidebar-right">Delete Contact<i class='bx bx-trash bx-sm ms-2'></i></button>
        </div>
      </div>
    </div>
    <!-- /Sidebar Right -->

    <div class="app-overlay"></div>
  </div>
</div>
@endsection

@section('page-script')
@vite('resources/js/app.js')
<script type="module">
  $(document).ready(function() {
    let currentUserId = $('meta[name="user-id"]').attr('content'); // Get logged-in user ID
    $('.chat-history-wrapper').hide();
    const chatHistoryBody = $(".chat-history-body")[0];
    const chatContactsBody = $('.app-chat-contacts .sidebar-body')[0];

    // Chat contacts scrollbar
    if (chatContactsBody) {
      new PerfectScrollbar(chatContactsBody, {
        wheelPropagation: false,
        suppressScrollX: true
      });
    }

    // Chat history scrollbar
    if (chatHistoryBody) {
      new PerfectScrollbar(chatHistoryBody, {
        wheelPropagation: false,
        suppressScrollX: true
      });
    }

    $(document).on("click", ".user-lists", function() {
      $('.chat-history').html('');
      var id = $(this).attr("data-id");
      var name = $(this).attr("data-name");
      var email = $(this).attr("data-email");
      var image = $(this).attr("data-image");
      $(".head-append-name").text(name);
      $(".head-append-email").text(email);
      $('.chat-history-wrapper').show();
      $('.head-append-image').attr("src", image);
      $(".chat-history-wrapper").attr("data-user-id", id);
      $(".head-append-typing").attr("id", 'head-append-typing_' + id);
      $("#head-append-typing_" + id).text("");

      $('#unread_count_' + id).text('');
      // alert($(this).attr("data-id"))
      $.get('/api/get-messages/' + id, {
        _token: $('meta[name="csrf-token"]').attr('content')
      }, function(data) {
        let chatHtml = "";
        $.each(data.reverse(), function(key, val) {
          // console.log(val.id + val.message);
          if (currentUserId == val.sender_id) {
            // var seen_status = val.seen;
            var seen_status = '';
            if (val.seen) {
              var seen_status = 'blue;';
            }
            chatHtml += `<li class="chat-message chat-message-right" style="margin: 0;">
                            <div class="d-flex overflow-hidden">
                                <div class="chat-message-wrapper flex-grow-1 w-50">`;
            if (val.message != null && val.message != '') {
              chatHtml += `<div class="chat-message-text">
                                        <p class="mb-0">${val.message}</p>
                                    </div>
                                    `;
            }
            if (val.attachments.length > 0) {
              chatHtml += `<div class="chat-message-attachments mt-2">`;
              // data.attachments.forEach(file => {
              $.each(val.attachments.reverse(), function(key, val) {
                // console.log(val.file_type);
                if (val.file_type.startsWith('image')) {
                  chatHtml += `<img src="${val.file_path}" class="img-fluid rounded" style="max-width: 150px;">`;
                } else {
                  chatHtml += `<a href="${val.file_path}" target="_blank" class="d-block text-primary">${val.file_name}</a>`;
                }
              });
              chatHtml += `</div>`;
            }
            chatHtml += `<div class="text-end text-muted mt-1">
                                        <i class="bx bx-check-double bx-16px me-1" style="color:${seen_status}"></i>
                                        <small>${formatTime(val.created_at)}</small>
                                    </div>
                                </div>
                            </div>
                        </li>`;
          } else {
            chatHtml += `<li class="chat-message" style="margin: 0;">
              <div class="d-flex overflow-hidden">
                <div class="chat-message-wrapper flex-grow-1">`;
                if (val.message != null && val.message != '') {
              chatHtml += `<div class="chat-message-text">
                                        <p class="mb-0">${val.message}</p>
                                    </div>
                                    `;
            }
            if (val.attachments.length > 0) {
              chatHtml += `<div class="chat-message-attachments mt-2">`;
              // data.attachments.forEach(file => {
              $.each(val.attachments.reverse(), function(key, val) {
                // console.log(val.file_type);
                if (val.file_type.startsWith('image')) {
                  chatHtml += `<img src="${val.file_path}" class="img-fluid rounded" style="max-width: 150px;">`;
                } else {
                  chatHtml += `<a href="${val.file_path}" target="_blank" class="d-block text-primary">${val.file_name}</a>`;
                }
              });
              chatHtml += `</div>`;
            }
                  chatHtml += `<div class="text-muted mt-1">
                    <small>${formatTime(val.created_at)}</small>
                  </div>
                </div>
              </div>
            </li>`;
          }

        });
        $('.chat-history').append(chatHtml);
        scrollToBottom();
        markMessagesAsSeen(id);
      });
    });




    // Listen for incoming messages
    window.Echo.private(`chat.${currentUserId}`)
      .listen('.message.sent', (event) => {
        let senderId = event.from;
        let openChatUserId = $(".chat-history-wrapper").attr("data-user-id");
        if (openChatUserId == senderId) {
          console.log(event)
          // $('#chat-messages').append(`<p><strong>User ${event.from}:</strong> ${event.message}</p>`);
          var renderMsg = `<li class="chat-message" style="margin: 0;">
              <div class="d-flex overflow-hidden">
                <div class="chat-message-wrapper flex-grow-1">`;
          if (event.message != null && event.message != '') {
            renderMsg += `<div class="chat-message-text">
                                        <p class="mb-0">${event.message}</p>
                                    </div>
                                    `;
          }
          if (event.attachments.length > 0) {
            renderMsg += `<div class="chat-message-attachments mt-2">`;
            // data.attachments.forEach(file => {
            $.each(event.attachments.reverse(), function(key, val) {
              // console.log(val.file_type);
              if (val.file_type.startsWith('image')) {
                renderMsg += `<img src="${val.file_path}" class="img-fluid rounded" style="max-width: 150px;">`;
              } else {
                renderMsg += `<a href="${val.file_path}" target="_blank" class="d-block text-primary">${val.file_name}</a>`;
              }
            });
            renderMsg += `</div>`;
          }

          renderMsg += `<div class="text-muted mt-1">
                    <small>${formatTime(new Date())}</small>
                  </div>
                </div>
              </div>
            </li>`;
          $('.chat-history').append(renderMsg);
          scrollToBottom();
          markMessagesAsSeen(senderId);
        }
      });

    // Send message on button click
    // $('#send-btn').click(function() {
    $(document).on("change", "#attach-doc", function(event) {
      $("#attachment-preview").empty(); // Clear previous previews
      $(".chat-history-body-preview-overlay").removeClass("d-none");
      let files = event.target.files;

      if (files.length > 0) {
        for (let i = 0; i < files.length; i++) {
          let file = files[i];
          let reader = new FileReader();

          reader.onload = function(e) {
            let filePreview = "";

            if (file.type.startsWith("image/")) {
              // Show image preview
              filePreview = `
                        <div class="preview-item position-relative">
                            <img src="${e.target.result}" class="rounded border" style="width: 100px; height: 100px; object-fit: cover;">
                            <button class="btn btn-sm btn-danger remove-attachment position-absolute" style="top: -5px; right: -5px;" data-index="${i}">&times;</button>
                        </div>`;
            } else {
              // Show file name for non-image files
              filePreview = `
                        <div class="preview-item d-flex align-items-center border rounded p-2">
                            <i class="bx bx-file me-2"></i>
                            <span>${file.name}</span>
                            <button class="btn btn-sm btn-danger remove-attachment ms-2" data-index="${i}">&times;</button>
                        </div>`;
            }

            $("#attachment-preview").append(filePreview);
          };

          reader.readAsDataURL(file);
        }
      }
    });

    $(document).on("click", ".remove-attachment", function() {
      $(this).closest(".preview-item").remove();

      // If all files are removed, hide the preview overlay
      if ($("#attachment-preview").children().length === 0) {
        $(".attach-doc").val('');
        $(".chat-history-body-preview-overlay").addClass("d-none");
      }
    });

    $(document).on("click", ".close-preview", function() {
      $(".attach-doc").val('');
      $(".chat-history-body-preview-overlay").addClass("d-none");
    });

    $(document).on("click", "#send-btn", function(event) {
      event.preventDefault();
      let receiverId = $(".chat-history-wrapper").attr("data-user-id");
      var message = $('.message-input').val();
      let files = $('#attach-doc')[0].files; // Get selected files
      if (!message && files.length === 0) return;

      if (files.length > 0) {
        var message = $('.message-input-attachment').val();
      }

      let formData = new FormData();
      formData.append("to", receiverId);
      formData.append("message", message);
      formData.append("_token", $('meta[name="csrf-token"]').attr('content'));

      for (let i = 0; i < files.length; i++) {
        formData.append("attachments[]", files[i]);
      }


      $.ajax({
        url: '/api/send-message',
        type: 'POST',
        data: formData,
        contentType: false, // Required for FormData
        processData: false, // Required for FormData
        success: function(data) {
          let sendermessage = `<li class="chat-message chat-message-right" style="margin: 0;">
                            <div class="d-flex overflow-hidden">
                                <div class="chat-message-wrapper flex-grow-1 w-50"> `;
          if (data.message != null && data.message != '') {
            sendermessage += `<div class="chat-message-text">
                                        <p class="mb-0">${data.message}</p>
                                    </div>
                                    `;
          }
          if (data.attachments.length > 0) {
            sendermessage += `<div class="chat-message-attachments mt-2">`;
            // data.attachments.forEach(file => {
            $.each(data.attachments.reverse(), function(key, val) {
              console.log(val.file_type);
              if (val.file_type.startsWith('image')) {
                sendermessage += `<img src="${val.file_path}" class="img-fluid rounded" style="max-width: 150px;">`;
              } else {
                sendermessage += `<a href="${val.file_path}" target="_blank" class="d-block text-primary">${val.file_name}</a>`;
              }
            });
            sendermessage += `</div>`;
          }
          sendermessage += `
                                    <div class="text-end text-muted mt-1">
                                        <i class="bx bx-check-double bx-16px me-1"></i>
                                        <small>${formatTime(new Date())}</small>
                                    </div>
                                </div>
                            </div>
                        </li>`;
          $('.chat-history').append(sendermessage);
          scrollToBottom();
          $('.message-input').val('');
          $('.message-input-attachment').val('');
          $(".attach-doc").val('');
        },
        error: function(xhr) {
          $(".attach-doc").val('');
          alert("Error sending message: " + xhr.responseJSON.message);
        }
      });

    });

    // $(".first").click(function() {
    $(document).on("click", "#send-btn-attachment", function(event) {
      $(".chat-history-body-preview-overlay").addClass("d-none");
      $("#send-btn").click();
    });

    // let currentUserId = $('meta[name="user-id"]').attr('content'); // Get logged-in user ID

    // Typing event setup
    let typingTimer;
    const typingTimeout = 1500; // 3 seconds delay

    $(".message-input").on("input", function() {
      let receiverId = $(".chat-history-wrapper").attr("data-user-id"); // Get recipient's ID dynamically

      // Send typing event to the receiver's channel
      window.Echo.private(`typing.${receiverId}`)
        .whisper("typing-event", {
          sender_id: currentUserId,
          receiver_id: receiverId,
          isTyping: true
        });

      // Stop typing after timeout
      clearTimeout(typingTimer);
      typingTimer = setTimeout(() => {
        window.Echo.private(`typing.${receiverId}`)
          .whisper("typing-event", {
            sender_id: currentUserId,
            receiver_id: receiverId,
            isTyping: false
          });
      }, typingTimeout);
    });

    // Correct listener: Only listen for typing events from other users
    window.Echo.private(`typing.${currentUserId}`)
      .listenForWhisper("typing-event", (data) => {
        // console.log(data);
        if (data.sender_id == $(".chat-history-wrapper").attr("data-user-id")) {
          if (data.isTyping) {
            console.log("Typing...");
            $("#head-append-typing_" + data.sender_id).text("Typing...");
          } else {
            console.log("Stopped typing...");
            $("#head-append-typing_" + data.sender_id).text("");
          }
        }

      });


    function scrollToBottom() {
      chatHistoryBody.scrollTo(0, chatHistoryBody.scrollHeight);
    }

    function formatTime(utcTime) {
      let date = new Date(utcTime);
      return date.toLocaleString();
    }

    function markMessagesAsSeen(senderId) {
      $.post("/api/mark-seen", {
        sender_id: senderId,
        _token: $('meta[name="csrf-token"]').attr("content"),
      });

      // Update UI immediately
      // $(".chat-message .bx-check-double").css("color", "blue");
      // console.log('test')
    }
    window.Echo.private("chatseen." + currentUserId).listen("MessageSeen", (e) => {
      $(".bx-check-double").css("color", "blue");
      // console.log('hi')
    });


    window.Echo.private('unread-messages.' + currentUserId)
      .listen('.UnreadMessageCountUpdated', (data) => {
        // console.log('Unread count updated:', data);
        if (data.senderId != $(".chat-history-wrapper").attr("data-user-id")) {
          if (data.unreadCount > 0) {
            $('#unread_count_' + data.senderId).text(data.unreadCount);
          } else {
            $('#unread_count_' + data.senderId).text('');
          }
        }


      });

  });
</script>
@endsection