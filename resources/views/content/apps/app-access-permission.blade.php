@extends('layouts/layoutMaster')

@section('title', 'Permission - Apps')

@section('vendor-style')
@vite([
'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss',
'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss',
'resources/assets/vendor/libs/@form-validation/form-validation.scss',
'resources/assets/vendor/libs/select2/select2.scss',
'resources/assets/vendor/libs/animate-css/animate.scss',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.scss',
])
@endsection

@section('vendor-script')
@vite([
'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js',
'resources/assets/vendor/libs/@form-validation/popular.js',
'resources/assets/vendor/libs/@form-validation/bootstrap5.js',
'resources/assets/vendor/libs/@form-validation/auto-focus.js',
'resources/assets/vendor/libs/select2/select2.js',
'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
'resources/assets/vendor/libs/block-ui/block-ui.js'
])
@endsection

@section('content')
<!-- Permission Table -->
<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-permissions table">
      <thead class="border-top">
        <tr>
          <th></th>
          <th></th>
          <th>Route Name</th>
          <th>Label</th>
          <th>Description</th>
          <th>Created Date</th>
          <th>Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
<!-- Edit Permission Modal -->
<div class="modal fade editPermissionModal" id="editPermissionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-simple">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-6">
          <h4 class="mb-2">Edit Permission</h4>
          <p>Edit permission as per your requirements.</p>
        </div>
        <div class="alert alert-warning" role="alert">
          <span>
            <span class="alert-heading mb-1 h5">Warning</span><br>
            <span class="mb-0 p">By editing the permission name, you might break the system permissions functionality. Please ensure you're absolutely certain before proceeding.</span>
          </span>
        </div>
        <form id="editPermissionForm" class="row form-block editPermissionForm">
          <div class="col-12 col-sm-6 col-md-6 col-lg-6 mb-4">
            <label class="form-label" for="select_route">Route Name - Readonly, not for overwrite</label>
            <input type="text" id="select_route_edit" name="select_route" class="form-control" placeholder="Route Name" autofocus readonly/>
          </div>
          <div class="col-12 col-sm-6 col-md-6 col-lg-6 mb-4">
            <label class="form-label" for="permissionname">Permission Name</label>
            <input type="text" id="permissionname_edit" name="permissionname" class="form-control" placeholder="Permission Name" autofocus />
          </div>
          <div class="col-12 mb-4">
            <label class="form-label" for="description">Permission Description</label>
            <input type="text" id="description_edit" name="description" class="form-control" placeholder="Permission Name" autofocus />
          </div>
          <div class="col-12 text-center demo-vertical-spacing">
            <input type="hidden" id="permission_id" name="permission_id">
            <button type="submit" class="btn btn-primary me-4">Update Permission</button>
            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Discard</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!--/ Edit Permission Modal -->
<!--/ Permission Table -->

<!-- Modal -->
@include('_partials/_modals/modal-add-permission')
<!-- /Modal -->
@endsection

@section('page-script')
@vite([
'resources/assets/js/modal-add-permission.js'
])
<!-- 'resources/assets/js/app-access-permission.js', -->
<script type="module">
  /**
   * App user list (jquery)
   */

  'use strict';

  $(function() {
    $('#select_route').select2({
      dropdownParent: $('#addPermissionModal'), // For modals
      placeholder: "Select a route", // Ensure a placeholder is set
      allowClear: true // Allow clearing selection
    });
    fetch_routes();
    fetch_datatable();

    $('#createPermissionForm').on('submit', function(e) {
      e.preventDefault(); // Prevent default form submission

      let formSection = $('.form-block');
      let formData = new FormData(this); // Prepare form data
      let form = $(this);

      formSection.block({
        message: '<div class="d-flex justify-content-center align-items-center"><p class="mb-0">Please wait...</p> <div class="sk-wave m-0"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div> </div>',
        css: {
          backgroundColor: 'transparent',
          color: '#fff',
          border: '0'
        },
        overlayCSS: {
          opacity: 0.5
        }
      });

      $.ajax({
        url: "{{ route('permission-create') }}", // Laravel route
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

          // Reset form after successful submission
          form[0].reset();
          formSection.unblock();
          // Show success message
          Swal.fire({
            title: 'Good job!',
            text: response.message || 'Permission Created!',
            icon: 'success',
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
              $('.addPermissionModal').modal('hide');
              fetch_routes();
              $('.datatables-permissions').DataTable().clear().destroy();
              fetch_datatable();
            }
          });
        },
        error: function(xhr) {
          formSection.unblock();
          let errors = xhr.responseJSON.errors;

          $.each(errors, function(key, value) {
            let field = $('#' + key);

            // Add "is-invalid" class to highlight the field
            field.addClass("is-invalid");

            if (field.hasClass("select2-hidden-accessible")) {
              // For Select2 fields, add error message below Select2
              field.siblings('.select2-container').find('.select2-selection').addClass("is-invalid");
              field.parent().append(`<span class="text-danger error-message">${value[0]}</span>`);
            } else {
              // Regular input fields
              field.after(`<span class="text-danger error-message">${value[0]}</span>`);
            }
          });
        }
      });
    });

    function fetch_routes() {
      let select = $('.select_route');
      select.empty().trigger('change');
      $.ajax({
        url: "{{ route('permission-get_routes') }}", // Ensure this route is correct
        dataType: 'json',
        success: function(data) {

          select.empty();
          if (data.length === 0) {
            console.error('No routes received from the server.');
            return;
          }
          select.append(new Option("Select a route", "", false, false));
          // Append each route
          $.each(data, function(index, value) {
            let option = new Option(value, value, false, false);
            select.append(option);
          });

          select.trigger('change'); // Refresh Select2
        },
        error: function(xhr, status, error) {
          console.error('AJAX Error:', error);
        }
      });
    }

    function fetch_datatable() {
      var dataTablePermissions = $('.datatables-permissions'),
        dt_permission;


      dt_permission = dataTablePermissions.DataTable({
        ajax: baseUrl + 'permission/get-list', // JSON file to add data
        columns: [
          // columns according to JSON
          {
            data: ''
          },
          {
            data: 'id'
          },
          {
            data: 'name'
          },
          {
            data: 'label'
          },
          {
            data: 'description'
          },
          {
            data: 'created_at'
          },
          {
            data: ''
          }
        ],
        columnDefs: [{
            // For Responsive
            className: 'control',
            orderable: false,
            searchable: false,
            responsivePriority: 2,
            targets: 0,
            render: function(data, type, full, meta) {
              return '';
            }
          },
          {
            targets: 1,
            searchable: false,
            visible: false
          },
          {
            // Name
            targets: 2,
            render: function(data, type, full, meta) {
              var $name = full['name'];
              return '<span class="text-nowrap text-heading">' + $name + '</span>';
            }
          },
          {
            // Name
            targets: 3,
            render: function(data, type, full, meta) {
              var $label = full['label'];
              return '<span class="text-nowrap text-heading">' + $label + '</span>';
            }
          },
          {
            // Name
            targets: 4,
            render: function(data, type, full, meta) {
              var $label = full['description'];
              return '<span class="text-nowrap text-heading">' + $label + '</span>';
            }
          },
          {
            // remove ordering from Name
            targets: 5,
            orderable: false,
            render: function(data, type, full, meta) {
              // var $date = full['created_at'];
              var $date = new Date(full['created_at']);
              var $formattedDate = $date.toLocaleDateString('en-GB'); // Formats as DD/MM/YYYY
              var $formattedTime = $date.toLocaleTimeString('en-GB', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
              });
              return '<span class="text-nowrap">' + $formattedDate + ' ' + $formattedTime + '</span>';
            }
          },
          {
            // Actions
            targets: -1,
            searchable: false,
            title: 'Actions',
            orderable: false,
            render: function(data, type, full, meta) {
              return (
                '<div class="d-flex align-items-center">' +
                '<span class="text-nowrap"><button class="btn btn-icon me-1 editPermission" data-id="' + full['id'] + '" id="editPermission" data-bs-toggle="modal" data-bs-dismiss="modal"><i class="bx bx-edit bx-md"></i></button>' +
                '</div>'
              );
            }
          }
        ],
        order: [
          [1, 'asc']
        ],
        dom: '<"row"' +
          '<"col-sm-12 col-md-3" l>' +
          '<"col-sm-12 col-md-9"<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-md-end justify-content-center flex-wrap"<"me-4 mt-n6 mt-md-0"f>B>>' +
          '>t' +
          '<"row mx-1"' +
          '<"col-sm-12 col-md-6"i>' +
          '<"col-sm-12 col-md-6"p>' +
          '>',
        language: {
          sLengthMenu: 'Show _MENU_',
          search: '',
          searchPlaceholder: 'Search Permissions',
          paginate: {
            next: '<i class="bx bx-chevron-right bx-18px"></i>',
            previous: '<i class="bx bx-chevron-left bx-18px"></i>'
          }
        },
        // Buttons with Dropdown
        buttons: [{
          text: '<i class="bx bx-plus bx-xs me-0 me-sm-2"></i><span class="d-none d-sm-inline-block">Add Permission</span>',
          className: 'add-new btn btn-primary mb-6 mb-md-0',
          attr: {
            'data-bs-toggle': 'modal',
            'data-bs-target': '#addPermissionModal'
          },
          init: function(api, node, config) {
            $(node).removeClass('btn-secondary');
          }
        }]
      });
    }
    // $('#editPermissionModal').on('show.bs.modal', function(event) {
    $(document).on('click', '.editPermission', function() {
      var modal = $('#editPermissionModal');
      modal.modal('show');
      var id = $(this).data('id');

      $.ajax({
        url: "{{ route('permission-get_permission') }}",
        type: 'POST',
        data: {
          id: id,
          _token: '{{ csrf_token() }}'
        },
        success: function(response) {
          $('#select_route_edit').val(response.name);
          $('#permissionname_edit').val(response.label);
          $('#description_edit').val(response.description);
          $('#permission_id').val(response.id);
        }
      });
    });

    $('#editPermissionForm').on('submit', function(e) {
      e.preventDefault(); // Prevent default form submission

      let formSection = $('.form-block');
      let formData = new FormData(this); // Prepare form data
      let form = $(this);

      formSection.block({
        message: '<div class="d-flex justify-content-center align-items-center"><p class="mb-0">Please wait...</p> <div class="sk-wave m-0"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div> </div>',
        css: {
          backgroundColor: 'transparent',
          color: '#fff',
          border: '0'
        },
        overlayCSS: {
          opacity: 0.5
        }
      });

      $.ajax({
        url: "{{ route('permission-update') }}", // Laravel route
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

          // Reset form after successful submission
          form[0].reset();
          formSection.unblock();
          // Show success message
          Swal.fire({
            title: 'Good job!',
            text: response.message || 'Permission Updated!',
            icon: 'success',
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
              $('.editPermissionModal').modal('hide');
              fetch_routes();
              $('.datatables-permissions').DataTable().clear().destroy();
              fetch_datatable();
            }
          });
          // Reset Select2 fields properly

        },
        error: function(xhr) {
          formSection.unblock();
          let errors = xhr.responseJSON.errors;

          $.each(errors, function(key, value) {
            let field = $('[name="' + key + '"]');

            // Add "is-invalid" class to highlight the field
            field.addClass("is-invalid");

            if (field.hasClass("select2-hidden-accessible")) {
              // For Select2 fields, add error message below Select2
              field.siblings('.select2-container').find('.select2-selection').addClass("is-invalid");
              field.parent().append(`<span class="text-danger error-message">${value[0]}</span>`);
            } else {
              // Regular input fields
              field.after(`<span class="text-danger error-message">${value[0]}</span>`);
            }
          });
        }
      });
    });

    // Filter form control to default size
    // ? setTimeout used for multilingual table initialization
    setTimeout(() => {
      $('.dataTables_filter .form-control').removeClass('form-control-sm');
      $('.dataTables_length .form-select').removeClass('form-select-sm');
    }, 300);
  });
</script>
@endsection