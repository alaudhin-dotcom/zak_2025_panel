@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Roles - Apps')

@section('vendor-style')
@vite([
'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss',
'resources/assets/vendor/libs/@form-validation/form-validation.scss',
])
@endsection

@section('vendor-script')
@vite([
'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js',
'resources/assets/vendor/libs/@form-validation/popular.js',
'resources/assets/vendor/libs/@form-validation/bootstrap5.js',
'resources/assets/vendor/libs/@form-validation/auto-focus.js',
])
@endsection

@section('page-script')
@vite([
'resources/assets/js/modal-add-role.js',
])
@endsection

@section('content')
<h4 class="mb-1">Roles List</h4>

<p class="mb-6">A role provided access to predefined menus and features so that depending on assigned role an administrator can have access to what user needs.</p>
<!-- Role cards -->
<div class="row g-6">
  @foreach($roles as $role)
  <div class="col-xl-4 col-lg-6 col-md-6">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h6 class="fw-normal mb-0 text-body">Total {{$role->users_count}} users</h6>
          @if($role->users->isNotEmpty())
          <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
            @foreach($role->users as $user)
            <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" title="{{$user->name}}" class="avatar pull-up">
              <img class="rounded-circle" src="{{ $user->profile_photo_url ? $user->profile_photo_url : asset('assets/img/avatars/1.png') }}" alt="{{$user->name}}">
            </li>
            <?php
            $count = 1;
            if ($loop->iteration > 2) {
            ?>
              <li class="avatar">
                <span class="avatar-initial rounded-circle pull-up" data-bs-toggle="tooltip" data-bs-placement="bottom" title="4 more">+{{$count}}</span>
              </li>
            <?php
              $count++;
            }
            ?>
            @endforeach
          </ul>
          @endif
        </div>
        <div class="d-flex justify-content-between align-items-end">
          <div class="role-heading">
            <h5 class="mb-1">{{$role->name}}</h5>
            @if($role->name != 'Super Admin')
            <a href="{{route('role.assignpermissions', ['role_id' => $role->id])}}"><i class="fas fa-users-cog"></i>&nbsp;&nbsp;<span>Edit Role</span></a>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>
<!--/ Role cards -->

<!-- / Add Role Modal -->
@endsection