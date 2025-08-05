@extends('layouts/layoutMaster')

@section('title', 'User List - Pages')

@section('vendor-style')
@vite([
'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss',
])
@endsection

@section('vendor-script')
@vite([
'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js',
'resources/assets/vendor/libs/@form-validation/popular.js',
'resources/assets/vendor/libs/@form-validation/bootstrap5.js',
])
@endsection



@section('content')

<div class="card">
  <form action="{{ route('user.assign_role') }}" method="POST">
    @csrf
    <div class="row">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Assign Role</h5>
          <div class="row mt-4">
            <div class="col-lg-2 col-md-3"><label>Full Name</label></div>
            <div class="col-lg-10 col-md-9"><?php echo $users->name; ?></div>
          </div>

          <div class="row mt-4">
            <div class="col-lg-2 col-md-3"><label>Email</label></div>
            <div class="col-lg-10 col-md-9"><?php echo $users->email; ?></div>
          </div>

          <div class="row mt-4">
            <div class="col-lg-2 col-md-3"><label>Role</label></div>
            <div class="col-lg-4 col-md-4">
              <select class="form-select role_select" name="role_select">
                <option selected disabled>Open this select menu</option>
                <?php foreach ($roles as $role) { ?>
                  <option value="{{ $role->id }}"><?php echo ucfirst($role->name); ?></option>
                <?php } ?>
              </select>
            </div>
          </div>
          <div class="mt-4">
            <input type="hidden" value="<?php echo $users->id; ?>" name="user_id">
            <button type="submit" class="btn btn-sm btn-success">Update</button>
            <a href="{{ url()->previous() }}" class="btn btn-sm btn-secondary">Back</a>
          </div>
        </div>
      </div>

    </div>
  </form>

</div>

@endsection

@section('page-script')
@endsection