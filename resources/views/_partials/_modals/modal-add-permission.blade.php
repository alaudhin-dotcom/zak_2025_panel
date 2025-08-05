<!-- Add Permission Modal -->
<div class="modal fade addPermissionModal" id="addPermissionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-simple">
    <div class="modal-content">
      <div class="modal-body">
        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-6">
          <h4 class="mb-2">Add New Permission</h4>
        </div>
        <form id="createPermissionForm" class="row form-block">
          <div class="col-12 col-sm-6 col-md-6 col-lg-6 mb-4">
            <label class="form-label" for="select_route">Select Route</label>
            <select id="select_route" name="select_route" class="select2 form-select select_route" data-allow-clear="true">
              <option></option>
            </select>
          </div>
          <div class="col-12 col-sm-6 col-md-6 col-lg-6 mb-4">
            <label class="form-label" for="permissionname">Permission Name</label>
            <input type="text" id="permissionname" name="permissionname" class="form-control" placeholder="Permission Name" autofocus />
          </div>
          <div class="col-12 mb-4">
            <label class="form-label" for="description">Permission Description</label>
            <input type="text" id="description" name="description" class="form-control" placeholder="Permission Name" autofocus />
          </div>
          <div class="col-12 text-center demo-vertical-spacing">
            <button type="submit" class="btn btn-primary me-4">Create Permission</button>
            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Discard</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!--/ Add Permission Modal -->