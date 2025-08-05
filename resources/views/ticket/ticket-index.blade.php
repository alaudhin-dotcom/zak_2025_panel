@php
$configData = Helper::appClasses();
@endphp
@extends('layouts/layoutMaster')

@section('title', 'Tickets')



@section('content')


<div class="row mb-2 g-6">
  <h5 class="pb-1">Ticket List
    <a type="button" class="btn btn-success" href="{{ url('/events/' . $event_id . '/tickets/create') }}"><span><i class="bx bx-plus bx-sm me-sm-2"></i> <span class="d-none d-sm-inline-block">Create New Ticket</span></span>
    </a>
  </h5>
  @foreach($tickets as $ticket)
  <?php
  if ($ticket->ticket_category == 1) {
    $category = "Visitor";
  } elseif ($ticket->ticket_category == 2) {
    $category = "Exhibitor";
  } elseif ($ticket->ticket_category == 3) {
    $category = "Vip";
  } elseif ($ticket->ticket_category == 4) {
    $category = "Temp";
  }

  ?>
  <div class="col-md-6 col-lg-4">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-1">{{$ticket->ticket_name}}</h5>
        <div class="d-flex gap-2 mb-2">
          @if($ticket->ticket_type == 1)
          <span class="badge bg-label-success">Free - {{$category}}</span>
          @elseif($ticket->ticket_type == 2)
          <span class="badge bg-label-warning">Waitlist - {{$category}}</span>
          @endif
        </div>
        <a href="{{ url('/events/' . $event_id . '/tickets/edit/' . $ticket->id) }}" class="card-link">Edit Ticket</a>
        <a href="{{ url('/events/' . $event_id .'/tickets/template/' . $ticket->id) }}" class="card-link">Ticket template</a>
        <?php
        $event_id_encode = base64_encode($event_id);
        $ticket_id_encode = base64_encode($ticket->id);
        ?>
        <a href="{{ url('/reg-form/' . $event_id_encode .'/' . $ticket_id_encode) }}" target="_blank" class="card-link">Registration Link</a>
      </div>
    </div>
  </div>
  @endforeach
</div>

@endsection