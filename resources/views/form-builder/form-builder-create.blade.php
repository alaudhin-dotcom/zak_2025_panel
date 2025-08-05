@extends('layouts/layoutMaster')

@section('title', ' Vertical Layouts - Forms')

<!-- Vendor Styles -->
@section('vendor-style')
@vite([
'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
'resources/assets/vendor/libs/select2/select2.scss'
])
@endsection

<!-- Vendor Scripts -->
@section('vendor-script')
@vite([
'resources/assets/vendor/libs/cleavejs/cleave.js',
'resources/assets/vendor/libs/cleavejs/cleave-phone.js',
'resources/assets/vendor/libs/moment/moment.js',
'resources/assets/vendor/libs/flatpickr/flatpickr.js',
'resources/assets/vendor/libs/select2/select2.js'
])
@endsection

<!-- Page Scripts -->
@section('page-script')
@vite(['resources/assets/js/form-layouts.js'])
@endsection

@section('content')


<!-- Multi Column with Form Separator -->
<div class="card mb-6">
  <h5 class="card-header">Create Form Builder</h5>
  <div class="card-body">
    <form class="" method="POST" action="https://facades.com.ru/zakregisterform/events/insertFormBuilder" autocomplete="off" enctype="multipart/form-data">
      <div class="card-body">
        <div class="row">
          <div class="mb-3 col-md-12">
            <label class="form-label">Form Name</label>
            <input type="text" class="form-control" name="form_name" placeholder="Form Name" required="">
          </div>
        </div>
        <div class="row">
          <div class="mb-3 col-md-4">
            <label class="form-label">Seq No.</label>
            <input type="text" class="form-control" name="form_sr_no" placeholder="ZAK" required="">
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label class="form-label form_title">Acknowledgement Email</label><br>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_email_enable" id="form_EmailEna1" value="Yes">
                <label class="form-label form-check-label" for="form_EmailEna1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_email_enable" id="form_EmailEna2" value="No">
                <label class="form-label form-check-label" for="form_EmailEna2">
                  No
                </label>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label class="form-label form_title">Acknowledgement SMS</label><br>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_sms_enable" id="form_sms_ena1" value="Yes">
                <label class="form-label form-check-label" for="form_sms_ena1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_sms_enable" id="form_sms_ena2" value="No">
                <label class="form-label form-check-label" for="form_sms_ena2">
                  No
                </label>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 1</label>
              <input type="text" class="form-control" name="form_title" placeholder="Title" value="Title" required="">
              <input name="Events_ID" value="69" type="hidden" readonly="">
            </div>
            <div class="mb-3">
              <label class="form-label form_title">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_title_validation" id="form_title1" value="Yes">
                <label class="form-label form-check-label" for="form_title1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_title_validation" id="form_title2" value="No">
                <label class="form-label form-check-label" for="form_title2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 1</label>
              <input type="text" class="form-control" name="form_title_placeholder" value="Title">
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 2</label>
              <input type="text" class="form-control" name="form_first_name" placeholder="First Name" value="First Name">
            </div>
            <div class="mb-3">
              <label class="form-label ">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_first_name_validation" id="form_first_name1" value="Yes">
                <label class="form-label form-check-label" for="form_first_name1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_first_name_validation" id="form_first_name2" value="No">
                <label class="form-label form-check-label" for="form_first_name2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 2</label>
              <input type="text" class="form-control" name="form_first_name_placeholder" value="First Name">
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 3</label>
              <input type="text" class="form-control" name="form_last_name" placeholder="Last Name" value="Last Name" required="">
            </div>
            <div class="mb-3">
              <label class="form-label ">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_last_name_validation" id="form_last_name1" value="Yes">
                <label class="form-label form-check-label" for="form_last_name1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_last_name_validation" id="form_last_name2" value="No">
                <label class="form-label form-check-label" for="form_last_name2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 3</label>
              <input type="text" class="form-control" name="form_last_name_placeholder" value="Last Name">
            </div>
          </div>
        </div>
        <hr>
        <div class="row">
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 4</label>
              <input type="text" class="form-control" name="form_designation" placeholder="Designation" value="Designation" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_designation_validation" id="form_designation1" value="Yes">
                <label class="form-label form-check-label" for="form_designation1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_designation_validation" id="form_designation2" value="No">
                <label class="form-label form-check-label" for="form_designation2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 4</label>
              <input type="text" class="form-control" name="form_designation_placeholder" value="Designation">
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 5</label>
              <input type="text" class="form-control" name="form_organization" placeholder="Organization" value="Organization" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_organization_validation" id="form_organization1" value="Yes">
                <label class="form-label form-check-label" for="form_organization1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_organization_validation" id="form_organization2" value="No">
                <label class="form-label form-check-label" for="form_organization2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 5</label>
              <input type="text" class="form-control" name="form_organization_placeholder" value="Organization">
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 6</label>
              <input type="text" class="form-control" name="form_address" placeholder="Address" value="Address" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_address_validation" id="form_address1" value="Yes">
                <label class="form-label form-check-label" for="form_address1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_address_validation" id="form_address2" value="No">
                <label class="form-label form-check-label" for="form_address2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 6</label>
              <input type="text" class="form-control" name="form_address_placeholder" value="Address">
            </div>
          </div>
        </div>
        <hr>
        <div class="row">
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 7</label>
              <input type="text" class="form-control" name="form_city" placeholder="City" value="City" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_city_validation" id="form_city1" value="Yes">
                <label class="form-label form-check-label" for="form_city1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_city_validation" id="form_city2" value="No">
                <label class="form-label form-check-label" for="form_city2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 7</label>
              <input type="text" class="form-control" name="form_city_placeholder" value="City">
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 8</label>
              <input type="text" class="form-control" name="form_country" placeholder="Country" value="Country" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_country_validation" id="form_country1" value="Yes">
                <label class="form-label form-check-label" for="form_country1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_country_validation" id="form_country2" value="No">
                <label class="form-label form-check-label" for="form_country2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 8</label>
              <input type="text" class="form-control" name="form_country_placeholder" value="Country">
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 9</label>
              <input type="text" class="form-control" name="form_pincode" placeholder="Pin Code" value="Pin Code" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_pincode_validation" id="form_pincode1" value="Yes">
                <label class="form-label form-check-label" for="form_pincode1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_pincode_validation" id="form_pincode2" value="No">
                <label class="form-label form-check-label" for="form_pincode2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 9</label>
              <input type="text" class="form-control" name="form_pincode_placeholder" value="Pin Code">
            </div>
          </div>
        </div>
        <hr>
        <div class="row">
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 10</label>
              <input type="text" class="form-control" name="form_mobilenumber" placeholder="Mobile number" value="Mobile number" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_mobilenumber_validation" id="form_mobilenumber1" value="Yes">
                <label class="form-label form-check-label" for="form_mobilenumber1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_mobilenumber_validation" id="form_mobilenumber2" value="No">
                <label class="form-label form-check-label" for="form_mobilenumber2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 10</label>
              <input type="text" class="form-control" name="form_mobilenumber_placeholder" value="Mobile number">
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 11</label>
              <input type="text" class="form-control" name="form_landline" placeholder="Landline" value="Landline" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_landline_validation" id="form_landline1" value="Yes">
                <label class="form-label form-check-label" for="form_landline1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_landline_validation" id="form_landline2" value="No">
                <label class="form-label form-check-label" for="form_landline2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 11</label>
              <input type="text" class="form-control" name="form_landline_placeholder" value="Landline">
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 12</label>
              <input type="text" class="form-control" name="form_website" placeholder="Website" value="Website" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_website_validation" id="form_website1" value="Yes">
                <label class="form-label form-check-label" for="form_website1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_website_validation" id="form_website2" value="No">
                <label class="form-label form-check-label" for="form_website2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 12</label>
              <input type="text" class="form-control" name="form_website_placeholder" value="Website">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 13</label>
              <input type="text" class="form-control" name="form_email" placeholder="Email" value="Email" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_email_validation" id="form_email1" value="Yes">
                <label class="form-label form-check-label" for="form_email1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_email_validation" id="form_email2" value="No">
                <label class="form-label form-check-label" for="form_email2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 13</label>
              <input type="text" class="form-control" name="form_email_placeholder" value="Email">
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 14 / Dropdown</label>
              <input type="text" class="form-control" name="form_profession" placeholder="Profession" value="Email" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_profession_validation" id="form_profession1" value="Yes">
                <label class="form-label form-check-label" for="form_profession1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_profession_validation" id="form_profession2" value="No">
                <label class="form-label form-check-label" for="form_profession2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 14</label>
              <input type="text" class="form-control" name="form_profession_placeholder" value="Profession">
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Label Name 15 / Dropdown</label>
              <input type="text" class="form-control" name="form_session" placeholder="Session" value="Session" required="">
            </div>
            <div class="mb-3">
              <label class="form-label d-block">Validation</label>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_session_validation" id="form_session1" value="Yes">
                <label class="form-label form-check-label" for="form_session1">
                  Yes
                </label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-label" type="radio" name="form_session_validation" id="form_session2" value="No">
                <label class="form-label form-check-label" for="form_session2">
                  No
                </label>
              </div>
            </div>
            <div class="mb-3">
              <label for="inputAddress">Placeholder 15</label>
              <input type="text" class="form-control" name="form_session_placeholder" value="Session">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Extra Fields 1</label>
              <label class="form-label radio-inline">
                <input type="radio" name="extra_fields1" value="Yes"> Yes
              </label>
              <label class="form-label radio-inline">
                <input type="radio" name="extra_fields1" value="No"> No
              </label>
            </div>
            <div class="extradisp" style="display:none;">
              <div class="mb-3">
                <label for="inputAddress">Label Name 16</label>
                <input type="text" class="form-control" name="form_extra1" placeholder="Extra 1">
              </div>
              <div class="mb-3">
                <label class="form-label d-block">Validation</label>
                <div class="form-check form-check-inline">
                  <input class="form-check-label" type="radio" name="form_extra1_validation" id="form_extra11" value="Yes">
                  <label class="form-label form-check-label" for="form_extra11">
                    Yes
                  </label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-label" type="radio" name="form_extra1_validation" id="form_extra12" value="No">
                  <label class="form-label form-check-label" for="form_extra12">
                    No
                  </label>
                </div>
              </div>
              <div class="mb-3">
                <label for="inputAddress">Placeholder 16</label>
                <input type="text" class="form-control" name="form_extra1_placeholder">
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Extra Fields 2</label>
              <label class="form-label radio-inline">
                <input type="radio" name="extra_fields2" value="Yes"> Yes
              </label>
              <label class="form-label radio-inline">
                <input type="radio" name="extra_fields2" value="No"> No
              </label>
            </div>
            <div class="extradisp2" style="display:none;">
              <div class="mb-3">
                <label for="inputAddress">Label Name 17</label>
                <input type="text" class="form-control" name="form_extra2" placeholder="Extra 2">
              </div>
              <div class="mb-3">
                <label class="form-label d-block">Validation</label>
                <div class="form-check form-check-inline">
                  <input class="form-check-label" type="radio" name="form_extra2_validation" id="form_extra21" value="Yes">
                  <label class="form-label form-check-label" for="form_extra21">
                    Yes
                  </label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-label" type="radio" name="form_extra2_validation" id="form_extra22" value="No">
                  <label class="form-label form-check-label" for="form_extra22">
                    No
                  </label>
                </div>
              </div>
              <div class="mb-3">
                <label for="inputAddress">Placeholder 17</label>
                <input type="text" class="form-control" name="form_extra2_placeholder">
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="mb-3">
              <label for="inputAddress">Extra Fields 3</label>
              <label class="form-label radio-inline">
                <input type="radio" name="extra_fields3" value="Yes"> Yes
              </label>
              <label class="form-label radio-inline">
                <input type="radio" name="extra_fields3" value="No"> No
              </label>
            </div>
            <div class="extradisp3" style="display:none;">
              <div class="mb-3">
                <label for="inputAddress">Label Name 18</label>
                <input type="text" class="form-control" name="form_extra3" placeholder="Extra 3">
              </div>
              <div class="mb-3">
                <label class="form-label d-block">Validation</label>
                <div class="form-check form-check-inline">
                  <input class="form-check-label" type="radio" name="form_extra3_validation" id="form_extra31" value="Yes">
                  <label class="form-label form-check-label" for="form_extra31">
                    Yes
                  </label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-label" type="radio" name="form_extra3_validation" id="form_extra32" value="No">
                  <label class="form-label form-check-label" for="form_extra32">
                    No
                  </label>
                </div>
              </div>
              <div class="mb-3">
                <label for="inputAddress">Placeholder 18</label>
                <input type="text" class="form-control" name="form_extra3_placeholder">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>
@endsection