@extends('layouts/layoutMaster')

@section('title', 'Profession')


<!-- Vendor Styles -->
@section('vendor-style')
@vite([
'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
'resources/assets/vendor/libs/spinkit/spinkit.scss'
])
@endsection

<!-- Vendor Scripts -->
@section('vendor-script')
@vite([
'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
'resources/assets/vendor/libs/block-ui/block-ui.js'
])
@endsection
@section('content')
<!-- Examples -->
<style>

</style>

<!-- <div class="row"> -->
<div class="card mb-6">
  <div class="row">
    <div class="col-6 col-sm-6 col-md-6">
      <h5 class="card-header">Profession List</h5>
    </div>
    <div class="col-6 col-sm-6 col-md-6 text-end card-header">
      <button type="button" class="btn btn-md btn-success me-2 create_new_profession">Create New Profession</button>
      <a href="{{ url('/events/events-manage/' . $event_id) }}" type="button" class="btn btn-dark">Back</a>
    </div>
  </div>
  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>S.No</th>
          <th>Name</th>
          <th>Status</th>
          <th>Order</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php $i = 1; ?>
        @foreach ($professions as $profession)
        <tr>
          <td>{{$i}}</td>
          <td>{{$profession->name}}</td>
          <td>{{$profession->status}}</td>
          <td>{{$profession->sort_order}}</td>
          <td><button class="btn btn-sm btn-primary edit_profession" id="{{$profession->id}}" data-name="{{$profession->name}}" data-order="{{$profession->sort_order}}">Edit</button></td>
        </tr>
        <?php $i++; ?>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="modal fade profession-modal" id="profession-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content profession-form">
        <form class="add_profession" id="add_profession">
          <div class="modal-header">
            <h5 class="modal-title" id="modalToggleLabel">Add Profession</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-12 col-sm-12 col-md-12">
                <label class="form-label form-mandatory" for="profession_name">Enter Profession Name</label>
                <input type="text" id="profession_name" name="profession_name" class="form-control" />
              </div>
              <div class="col-6 col-sm-6 col-md-6 mt-2 mb-2">
                <label class="form-label form-mandatory" for="profession_order">Enter Order</label>
                <input type="text" id="profession_order" name="profession_order" class="form-control" />
              </div>
            </div>
          </div>
          <div class="modal-footer h-100 d-flex align-items-center justify-content-center">
            <input type="hidden" name="event_id" id="event_id" value="{{$event_id}}">
            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary action-yes" id="action-yes">Yes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal fade profession-modal-edit" id="profession-modal-edit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content profession-form">
        <form class="update_profession" id="update_profession">
          <div class="modal-header">
            <h5 class="modal-title" id="modalToggleLabel">Edit Profession</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-12 col-sm-12 col-md-12">
                <label class="form-label form-mandatory" for="profession_name_edit">Enter Profession Name</label>
                <input type="text" id="profession_name_edit" name="profession_name_edit" class="form-control" />
              </div>
              <div class="col-6 col-sm-6 col-md-6 mt-2 mb-2">
                <label class="form-label form-mandatory" for="profession_order_edit">Enter Order</label>
                <input type="text" id="profession_order_edit" name="profession_order_edit" class="form-control" />
              </div>
            </div>
          </div>
          <div class="modal-footer h-100 d-flex align-items-center justify-content-center">
            <input type="hidden" name="event_id_edit" id="event_id_edit" value="{{$event_id}}">
            <input type="hidden" name="profession_id_edit" id="profession_id_edit" value="">
            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary action-yes" id="action-yes">Yes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- </div> -->






<!-- </div> -->
<!--/ Card layout -->
@endsection
@section('page-script')
<script type="module">
  $(document).ready(function() {
    var event_id = '<?php echo $event_id; ?>';
    $('.create_new_profession').on('click', function() {
      // alert(event_id)
      $('#profession-modal').modal('show');
    });
    $('.edit_profession').on('click', function() {
      let id = this.id;
      let name = $(this).attr('data-name');
      let order = $(this).attr('data-order');
      $('#profession_name_edit').val(name);
      $('#profession_order_edit').val(order);
      $('#profession_id_edit').val(id);
      $('#profession-modal-edit').modal('show');
    });
    $('#add_profession').on('submit', function(e) { //form2
      e.preventDefault();
      let formData = new FormData(this); // Prepare form data
      let form = $(this);
      // alert('Form submitted!');
      // console.log('Before AJAX call');
      $.ajax({
        url: "/events/" + event_id + "/profession/store", // Laravel route
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
          // Clear previous errors
          $('.is-invalid').removeClass('is-invalid');
          $('.error-message').remove();
        },
        success: function(response) {
          $('#profession-modal').modal('hide');
          if (response.status == 'updated') {
            sweetAlert('success', 'Success!', "Profession Added Successfully");
          } else {
            sweetAlert('warning', 'Failed!', "Not Updated");
          }


        },
        error: function(xhr) {
          if (xhr.status === 500) {
            sweetAlert('Error', 'Error!', "Server Error:\n" + (xhr.responseJSON?.message || "Something went wrong!"));
          } else {
            sweetAlert('Error', 'Error!', "Error (" + xhr.status + "):\n" + (xhr.responseText || "Unknown error occurred, Please Refresh try again or Contact Event Organizer"));
          }
        }
      });
    });
    $('#update_profession').on('submit', function(e) { //form2
      e.preventDefault();
      let formData = new FormData(this); // Prepare form data
      let form = $(this);
      // alert('Form submitted!');
      // console.log('Before AJAX call');
      $.ajax({
        url: "/events/" + event_id + "/profession/update", // Laravel route
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
          // Clear previous errors
          $('.is-invalid').removeClass('is-invalid');
          $('.error-message').remove();
        },
        success: function(response) {
          $('#profession-modal').modal('hide');
          if (response.status == 'updated') {
            sweetAlert('success', 'Success!', "Profession Updated Successfully");
          } else {
            sweetAlert('warning', 'Failed!', "Not Updated");
          }


        },
        error: function(xhr) {
          if (xhr.status === 500) {
            sweetAlert('Error', 'Error!', "Server Error:\n" + (xhr.responseJSON?.message || "Something went wrong!"));
          } else {
            sweetAlert('Error', 'Error!', "Error (" + xhr.status + "):\n" + (xhr.responseText || "Unknown error occurred, Please Refresh try again or Contact Event Organizer"));
          }
        }
      });
    });

    function sweetAlert(icon, title, msg) {
      Swal.fire({
        title: title,
        text: msg,
        icon: icon,
        showClass: {
          popup: 'animate__animated animate__bounceIn'
        },
        customClass: {
          confirmButton: 'btn btn-primary'
        },
        buttonsStyling: false,
        allowOutsideClick: false, // Prevent clicking outside
        allowEscapeKey: false, // Prevent ESC key
        allowEnterKey: false, // Prevent Enter key
        confirmButtonText: "OK"
      }).then((result) => {
        if (result.isConfirmed) {
          location.reload(); //  Refresh the page
        }
      });
    }
  });
</script>
@endsection