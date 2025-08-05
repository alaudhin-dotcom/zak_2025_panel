@extends('layouts/layoutMaster')

@section('title', 'Events')

@section('page-script')
<script type="text/javascript">
  function infoPopup(eventId, userId) {
    const $modal = $('#eventStatusModal');
    const $statusBody = $('.status-body');
    const $statusInput = $('#statusInput');
    const $addStatusBtn = $('#addStatus');

    $modal.modal('show');

    const statusElementTemplate = (userDetails) => {
      const isCurrentUser = userId == userDetails.user.id;
      const deleteButton = `${isCurrentUser ?  
              `<div class="col-auto">
                    <button data-id="${userDetails.id}" 
                            class="btn btn-sm btn-outline-danger" 
                            onclick="delEventStatus(this)" 
                            type="button" 
                            title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>`: ''}`;
      return `
                  <div class="card-body">
                      <div class="row align-items-center">
                          <div class="col-auto">
                              <div class="avatar-wrapper">
                                  <img class="rounded-circle" style="width:30px;height:30px" 
                                      src="${userDetails.user.profile_photo_url}" 
                                      alt="${userDetails.user.name}'s profile photo">
                              </div>
                          </div>
                          <div class="col">
                              <div class="row">
                                  <div class="col-6">
                                      <h6 class="text-muted mb-1">
                                          <i class="fas fa-user me-2"></i>Username
                                      </h6>
                                      <h5 class="mb-0 fw-bold">${userDetails.user.name}</h5>
                                       <small class="text-muted">
                                          <i class="far fa-clock me-1"></i>
                                          ${userDetails.created_at == "0 seconds ago" ? 'just now' : userDetails.created_at}
                                       </small>
                                  </div>
                                  <div class="col-6 text-end">
                                      <h6 class="text-muted mb-1">
                                          <i class="fas fa-calendar-alt me-2"></i>Status
                                      </h6>
                                      
                                      <span class="badge bg-gray fs-6 px-3 py-2">
                                          <i class="fas fa-check-circle me-2"></i>${userDetails.status_description}
                                      </span>
                                      ${deleteButton}
                                  </div>
                            </div>
                          </div>
                      </div>
                  </div>
              `;
    };

    const noStatusTemplate = () => {
      return `
      <div class="text-center py-4">
          <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
          <h5 class="text-muted">No Status Found</h5>
          <p class="text-muted">Add the first status for this event</p>
      </div>`;
    };

    const loadEventStatuses = () => {
      $.ajax({
        url: "{{ route('getEventStatus', ['event_id' => '__EVENT_ID__']) }}".replace('__EVENT_ID__', eventId),
        type: "GET",
        success: function(response) {
          $statusBody.empty();

          if (response.data && response.data.length) {
            response.data.forEach((res) => {
              $statusBody.append(statusElementTemplate(res));
            });
          } else {
            $statusBody.append(noStatusTemplate());
          }
        },
        error: function(xhr) {
          console.error("Failed to load event statuses:", xhr.responseText);
          $statusBody.empty().append(`
                  <div class="alert alert-danger">
                      Failed to load event statuses. Please try again.
                  </div>`);
        }
      });
    };

    $addStatusBtn.off('click').on('click', function() {
      const statusDescription = $statusInput.val().trim();

      if (!statusDescription) {
        alert('Please enter a status description');
        return;
      }

      const formData = new FormData();
      formData.append('user_id', userId);
      formData.append('event_id', eventId);
      formData.append('status_description', statusDescription);

      $.ajax({
        url: "{{ route('saveEventStatus') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          if (response.message === 'success') {
            $statusInput.val('');
            loadEventStatuses();
          }
        },
        error: function(xhr) {
          console.error("Failed to add status:", xhr.responseText);
          toastr.error('Failed to add status');
        }
      });
    });
    loadEventStatuses();
  }

  function delEventStatus(button) {
    if (!confirm('Are you sure you want to delete this status?')) {
      return;
    }

    const eventStatusId = $(button).data('id');
    const $statusBody = $('.status-body');
    const $cardBody = $(button).closest('.card-body');

    $.ajax({
      url: "{{ route('deleteEventStatus') }}",
      type: "POST",
      data: {
        event_id: eventStatusId
      },
      success: function(response) {
        if (response.message === "success") {
          $cardBody.fadeOut(300, function() {
            $(this).remove();

            if ($statusBody.find('.card-body').length === 0) {
              $statusBody.append(`
                <div class="text-center py-4">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Status Found</h5>
                </div>`);
            }
          });

          toastr.success('Status deleted successfully');
        }
      },
      error: function(xhr) {
        console.error("Failed to delete status:", xhr.responseText);
        toastr.error('Failed to delete status');
      }
    });
  }

  function deleteEvent(e, eventId) {
    $('#deleteConfirmationModal').modal('show');
    $('#confirmDeleteBtn').click(() => {
      $.ajax({
        url: "{{route('deleteEvent')}}",
        method: "POST",
        data: {
          event_id: eventId
        },
        success: function(response) {
          if (response.message == "success") {
            $(e).parents().eq(6).remove();
            $('#deleteConfirmationModal').modal('hide')
          }

        },
        error: function(error) {

        }

      });
    })
  }
</script>
@include('components.confirmation-toast')
@include('components.event-status-modal')
@endsection

@section('content')
<!-- Examples -->
<style>
  .l_name {
    line-height: 1.75rem !important;
    font-size: 1.125rem !important;
    font-weight: 500 !important;
    color: var(--bs-heading-color) !important;
  }

  .l_email {
    font-size: .8125rem !important;
  }

  .card-header {
    padding: 10px !important;
  }

  .card-body {
    padding: 10px !important;
  }

  .cardfooter {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
  }
</style>

<div class="nav-align-top mb-6">
  <div class="row">
    <div class="col-9 col-sm-9 col-md-8">
      <ul class="nav nav-pills mb-4" role="tablist">
        @php
        $statuses = [
        1 => 'In Progress',
        2 => 'Live',
        3 => 'Approved & Live',
        4 => 'Ended'
        ];
        @endphp
        @foreach($statuses as $status => $label)
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link {{ $loop->first ? 'active' : '' }}" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-{{ $status }}" aria-controls="navs-pills-top-{{ $status }}" aria-selected="false" tabindex="-1">{{ $label }}</button>
        </li>
        @endforeach
      </ul>
    </div>
    <div class="col-3 col-sm-3 col-md-4 text-end">
      <a href="{{ url('/events/create') }}" type="button" class="btn btn-success"><span><i class="bx bx-plus bx-sm me-sm-2"></i> <span class="d-none d-sm-inline-block">Add New Event</span></span></a>

      <a href="{{ url('/payment') }}" type="button" class="btn btn-success"><span><i class="bx bx-plus bx-sm me-sm-2"></i> <span class="d-none d-sm-inline-block">Payment</span></span></a>
    </div>
  </div>


  <div class="tab-content">
    @foreach($statuses as $status => $label)
    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="navs-pills-top-{{ $status }}" role="tabpanel">
      <div class="row mb-12 g-6">
        @if(isset($events[$status]) && $events[$status]->count() > 0)
        @foreach($events[$status] as $event)
        <div class="col-md-6 col-xxl-4">
          <div class="card h-100">
            <div class="card-header flex-grow-0">
              <div class="d-flex align-items-center">
                <div class="avatar flex-shrink-0 me-3">
                  <img src="{{ $event->user->profile_photo_url ? $event->user->profile_photo_url : asset('assets/img/avatars/1.png') }}" alt="User" class="rounded-circle">
                </div>
                <div class="d-flex w-100 flex-wrap justify-content-between gap-1">
                  <div class="me-2">
                    <span class="l_name">{{$event->user->name}}</span>
                    <br>
                    <span class="l_email">{{$event->user->email}}</span>
                  </div>
                  <div class="dropdown">
                    <button class="btn text-muted p-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="bx bx-dots-vertical-rounded bx-lg"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="zak">
                      <a class="dropdown-item" href="{{ url('/events/formdata/' .$event->id) }}">Form Data</a>
                      <a class="dropdown-item" href="{{ url('/events/events-manage/'.$event->id) }}">Manage Event</a>
                      <a class="dropdown-item" href="javascript:void(0);">Marketing & Campaigns</a>
                      <a class="dropdown-item" href="javascript:void(0);" onclick="deleteEvent(this,{{$event->id}})">Delete Event</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <img class="img-fluid" src="{{ asset('storage/event_images/'.$event->eventImage) }}" alt="Card image cap">
            <div class="mt-n8">
              <span class="featured-date d-inline-block ms-6 rounded shadow-lg text-center py-1 px-4">
                <span class="mb-0 h4">{{ \Carbon\Carbon::parse($event->eventDateTime)->format('d') }}</span><br>
                <span class="text-primary">{{ \Carbon\Carbon::parse($event->eventDateTime)->format('M') }}</span>
              </span>
            </div>
            <div class="card-body">
              <h5 class="text-truncate mb-2">{{$event->eventName}}</h5>
              <div class="d-flex gap-2 mb-2">
                <span class="badge bg-label-primary">{{ $label }}</span>
                <img
                  onclick="infoPopup({{$event->id}},{{auth()->user()->id}})"
                  src="https://cdn-icons-png.flaticon.com/128/471/471662.png"
                  alt="Status"
                  title="Current Status"
                  class="img-fluid"
                  style="height: 20px; width: 20px; cursor: pointer;" />
              </div>

              <div class="d-flex my-6 cardfooter">
                <ul class="list-unstyled m-0 d-flex align-items-center avatar-group">
                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar pull-up" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy">
                    <img class="rounded-circle" src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/5.png" alt="Avatar">
                  </li>
                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar pull-up" aria-label="Allen Rieske" data-bs-original-title="Allen Rieske">
                    <img class="rounded-circle" src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/12.png" alt="Avatar">
                  </li>
                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar pull-up" aria-label="Julee Rossignol" data-bs-original-title="Julee Rossignol">
                    <img class="rounded-circle" src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/6.png" alt="Avatar">
                  </li>
                  <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar pull-up" aria-label="Darcey Nooner" data-bs-original-title="Darcey Nooner">
                    <img class="rounded-circle" src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo/assets/img/avatars/10.png" alt="Avatar">
                  </li>
                </ul>
                <a href="javascript:;" class="btn btn-primary ms-auto" role="button">Join Now</a>
              </div>
            </div>
          </div>
        </div>

        @endforeach
        @endif
      </div>
    </div>
    @endforeach
  </div>


</div>






<!-- </div> -->
<!--/ Card layout -->
@endsection