@extends('layouts/layoutMaster')

@section('title', 'Marketing')

@section('page-script')
@endsection

@section('content')
<!-- Examples -->
<style>

</style>

<!-- <div class="row"> -->
<div class="card mb-6">
  <div class="row">
    <div class="col-8 col-sm-8 col-md-8">
      <h5 class="card-header">Event Campaigns</h5>
    </div>
    <div class="col-4 col-sm-4 col-md-4 text-end card-header">
      <a href="{{ url('/events/' . $event_id . '/marketing/create') }}" type="button" class="btn btn-success"><span><i class="bx bx-plus bx-sm me-sm-2"></i> <span class="d-none d-sm-inline-block">Create New Campaign</span></span></a>
    </div>
  </div>
  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>S.No</th>
          <th>Campaign Name</th>
          <th>Type</th>
          <th>Status</th>
          <th>Send Now/Send Later/Draft Date Time</th>
          <th>Created Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php $i = 1; ?>
        @foreach ($event_campaigns as $event_campaign)
        <tr>
          <td>{{$i}}</td>
          <td>{{$event_campaign->campaign_name}}</td>

          <td>
            @if($event_campaign->type == 1)
            @php $link = 'SMS'; @endphp
            @elseif($event_campaign->type == 2)
            @php $link = 'Email'; @endphp
            @elseif($event_campaign->type == 3)
            @php $link = 'WhatsApp'; @endphp
            @else
            @php $link = '-NA-'; @endphp
            @endif
            {{$link}}
          </td>
          <td><?php if ($event_campaign->status == 2 && $event_campaign->delivery_schedule_type == 'send_now') {
                echo 'Sent';
              } else if ($event_campaign->status == 2 && $event_campaign->delivery_schedule_type == 'send_later') {
                echo 'Sent';
              } else if ($event_campaign->status == 1 && $event_campaign->delivery_schedule_type == 'send_later') {
                echo 'Scheduled';
              } else {
                echo '-NA-';
              } ?></td>
          <?php
          $converted_time = convertFromUTC($event_campaign->delivery_date_time, $time_zone->label);
          $created = convertFromUTC($event_campaign->created_at, $time_zone->label);
          ?>
          <td><?php if ($event_campaign->delivery_date_time) {
                echo $converted_time;
              } else {
                echo '-NA-';
              } ?></td>
          <td><?php if ($event_campaign->created_at) {
                echo $created;
              } else {
                echo '-NA-';
              } ?></td>
          <td>
            <a href="{{ url('events/' . $event_id .'/marketing/schedule_campaign/' . $event_campaign->id) }}" class="me-5"><i class="fa fa-paper-plane" aria-hidden="true"></i></a>
            <a href="{{ url('events/' . $event_id .'/marketing/edit/' . $event_campaign->id) }}" class="me-5"><i class="fa fa-edit" aria-hidden="true"></i></a>
            @if($event_campaign->type == 2)
            <a href="{{ url('/events/' . $event_id . '/marketing/preview-email/' . $event_campaign->id ) }}" target="_blank" class="me-5"><i class="fa fa-eye" aria-hidden="true"></i></a>
            @endif
          </td>
        </tr>
        <?php $i++; ?>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
<!-- </div> -->






<!-- </div> -->
<!--/ Card layout -->
@endsection