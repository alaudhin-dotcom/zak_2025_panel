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
@vite(['resources/assets/js/ui-popover.js'])
@endsection

@section('content')
<h4 class="mb-1">Role - {{ $role->name }}</h4>

<!-- <div class="row g-6"> -->
<div class="card">
  <div class="card-body">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
      </button>
    </div>
    @endif
    <form method="POST" action="{{ route('role.update-role-permissions') }}">
      @csrf
      <div class="row">
        <?php foreach ($permissions as $permission) { ?>
          <div class="col-12 col-sm-6 col-md-4 col-lg-4 mt-4">
            <input type="checkbox" id="{{$permission->id}}" name="permissions[]" value="{{ $permission->id }}" {{ $permission->assigned ? 'checked' : '' }}>
            <label for="{{$permission->id}}"> <b>{{$permission->label}}({{$permission->name}})</b></label><i class="fa fa-info-circle" aria-hidden="true" data-bs-toggle="tooltip" data-bs-offset="0,8" data-bs-placement="top" data-bs-custom-class="tooltip-info" title="{{$permission->description}}"></i>
          </div>
        <?php } ?>
      </div>

      <div class="col text-center mb-5 mt-5">
        <input type="hidden" name="role_id" value="{{$role_id}}">
        <button type="submit" class="btn btn-md btn-success">Save Permissions to this Role</button>
        <a href="{{ route('role.index') }}" class="btn btn-md btn-secondary">Back</a>
      </div>
    </form>
  </div>
</div>
<!-- </div> -->
<!--/ Role cards -->

<!-- / Add Role Modal -->
@endsection