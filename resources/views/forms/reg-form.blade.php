<!doctype html>

<html
    lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />

    <title>Zak</title>


    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('custom/css/iconify-icons.css') }}" />

    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css  -->


    <link rel="stylesheet" href="{{ asset('custom/css/pickr-themes.css') }}" />

    <link rel="stylesheet" href="{{ asset('custom/css/core.css') }}" />
    <!-- <link rel="stylesheet" href="../../assets/css/demo.css" /> -->


    <!-- Vendors CSS -->

    <link rel="stylesheet" href="{{ asset('custom/css/perfect-scrollbar.css') }}" />

    <!-- endbuild -->

    <link rel="stylesheet" href="{{ asset('custom/css/bs-stepper.css') }}" />
    <link rel="stylesheet" href="{{ asset('custom/css/bootstrap-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('custom/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('custom/css/sweetalert2.css') }}" />
    <link rel="stylesheet" href="{{ asset('custom/css/spinkit.css') }}" />

    <!-- Page CSS -->


    <!-- Helpers -->
    <script src="{{ asset('custom/js/helpers.js') }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <!-- <script src="../../assets/vendor/js/template-customizer.js"></script> -->

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->

    <!-- <script src="../../assets/js/config.js"></script> -->
    <style>
        .div_step {
            display: none;
        }

        .div_step.active {
            display: block;
        }

        #reg-timer {
            margin-top: 10px;
            /* position: fixed !important;
            bottom: 20px;
            right: 20px;
            z-index: 9999; */
            width: 150px;
            height: 74px;
            /* adjust based on your design */
        }

        .form-mandatory:after {
            content: " *";
            color: red;
        }

        .form-label {
            font-weight: 900;
        }
    </style>
</head>

<body>

    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="row">

                <div class="col-12 mb-6">
                    <div class="bs-stepper wizard-icons wizard-icons-example mt-2">
                        <input type="hidden" id="loading_message" class="loading_message" data-message="{{ !empty(@$template->field_data['wait_message']['label']) ? @$template->field_data['wait_message']['label'] : 'Loading....' }}">
                        <input type="hidden" id="alert_message" class="alert_message" data-message="{{ !empty(@$template->field_data['wait_message']['label']) ? @$template->field_data['wait_message']['label'] : 'Loading....' }}">
                        <div class="bs-stepper-header">
                            <div class="step" id="step_1" data-target="#step_1">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-icon">
                                        <img src="{{ asset('images/form-wizard-account-png.png') }}">
                                        <!-- <svg viewBox="0 0 54 54" style="width: 30px; height:auto;">
                                            <use xlink:href="{{asset('assets/svg/icons/form-wizard-account.svg#wizardAccount')}}"></use>
                                        </svg> -->
                                    </span>
                                    <span class="bs-stepper-circle">1</span>
                                </button>
                            </div>
                            <div class="line">
                                <i class="bx bx-right-arrow-alt"></i>
                            </div>
                            <div class="step" id="step_2" data-target="#step_2">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-icon">
                                        <img src="{{ asset('images/form-wizard-personal-png.png') }}">
                                        <!-- <svg viewBox="0 0 58 54" style="width: 30px; height:auto;">
                                            <use xlink:href="{{asset('assets/svg/icons/form-wizard-personal.svg#wizardPersonal')}}"></use>
                                        </svg> -->
                                    </span>
                                    <span class="bs-stepper-circle">2</span>
                                </button>
                            </div>
                            <div class="line">
                                <i class="bx bx-right-arrow-alt"></i>
                            </div>
                            <div class="step" id="step_3" data-target="#step_3">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-icon">
                                        <img src="{{ asset('images/form-wizard-submit-png.png') }}">
                                        <!-- <svg viewBox="0 0 54 54" style="width: 30px; height:auto;">
                                            <use xlink:href="{{asset('assets/svg/icons/form-wizard-submit.svg#wizardSubmit')}}"></use>
                                        </svg> -->
                                    </span>
                                    <span class="bs-stepper-circle">3</span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content">

                            <!-- Account Details -->
                            <div id="div_step_1" class="content div_step active">
                                <form class="form_step_1" id="form_step_1">
                                    <div class="content-header mb-4">
                                        <h6 class="mb-0">Official Email</h6>
                                        <small>Enter Your Official Email.</small>
                                    </div>
                                    <div class="row g-6">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                            <label class="form-label form-mandatory" for="email">{{ !empty(@$template->field_data['email']['label']) ? @$template->field_data['email']['label'] : 'Email' }}</label>
                                            <input type="email" oninput="validate(this)" id="email" name="email" class="form-control email" data-empty="{{ !empty(@$template->field_data['email']['validation_1']) ? @$template->field_data['email']['validation_1'] : 'Email cannot be empty' }}" data-invalid="{{ !empty(@$template->field_data['email']['validation_2']) ? @$template->field_data['email']['validation_2'] : 'Invalid Email' }}" data-exist="{{ !empty(@$template->field_data['email']['validation_3']) ? @$template->field_data['email']['validation_3'] : 'The given Email address has already taken' }}" placeholder="{{ !empty(@$template->field_data['email']['placeholder']) ? @$template->field_data['email']['placeholder'] : 'Email' }}" />
                                        </div>
                                        <div class="col-12 d-flex justify-content-between">
                                            <input type="hidden" name="event_id" id="event_id" value="{{$event_id}}">
                                            <input type="hidden" name="ticket_id" id="ticket_id" value="{{$ticket_id}}">
                                            <input type="hidden" id="form_template_id" name="form_template_id" value="{{@$template->id}}">
                                            <input type="hidden" name="step_status" id="step_status" value="step_1">
                                            <button class="btn btn-label-secondary btn-prev" disabled>
                                                <i class="bx bx-left-arrow-alt bx-sm ms-sm-n2 me-sm-2"></i>
                                                <span class="align-middle d-sm-inline-block d-none">{{ !empty(@$template->field_data['prev']['label']) ? @$template->field_data['prev']['label'] : 'Previous' }}</span>
                                            </button>
                                            <button type="submit" class="btn btn-primary btn_next_1">
                                                <span class="align-middle d-sm-inline-block d-none me-sm-2">{{ !empty(@$template->field_data['next']['label']) ? @$template->field_data['next']['label'] : 'Next' }}</span>
                                                <i class="bx bx-right-arrow-alt bx-sm me-sm-n2"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>


                            <!-- Personal Info -->
                            <div id="div_step_2" class="content div_step">
                                <form class="form_step_2" id="form_step_2">
                                    <div class="content-header mb-4">
                                        <h6 class="mb-0">Personal Info</h6>
                                        <small>Enter Your Personal Info.</small>
                                    </div>
                                    <div class="row g-6">
                                        <div class="col-12 col-sm-12 col-md-2 col-lg-2">
                                            <label class="form-label form-mandatory" for="title">{{ !empty(@$template->field_data['title']['label']) ? @$template->field_data['title']['label'] : 'Title' }}</label>
                                            <select class="title-select2 select_tag_required" name="title" field_name="{{ !empty(@$template->field_data['title']['validation']) ? @$template->field_data['title']['validation'] : 'Title cannot be empty' }}" id="title">
                                                <option value="" selected disabled>{{ !empty(@$template->field_data['title']['placeholder']) ? @$template->field_data['title']['placeholder'] : 'Select Title' }}</option>
                                                <option value="Mr.">Mr.</option>
                                                <option value="Mrs.">Mrs.</option>
                                                <option value="Ms.">Ms.</option>
                                                <option value="Dr.">Dr.</option>
                                                <option value="Prof.">Prof.</option>
                                            </select>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                                            <label class="form-label form-mandatory" for="first-name">{{ !empty(@$template->field_data['f_name']['label']) ? @$template->field_data['f_name']['label'] : 'First Name' }}</label>
                                            <input type="text" oninput="validate(this)" id="first-name" class="form-control text_required text_max" field_name="{{ !empty(@$template->field_data['f_name']['validation_1']) ? @$template->field_data['f_name']['validation_1'] : 'First Name field is required' }}" field_max="{{ !empty(@$template->field_data['f_name']['validation_2']) ? @$template->field_data['f_name']['validation_2'] : 'Can have only a maximum of 50 characters/numbers' }}" name="first-name" placeholder="{{ !empty(@$template->field_data['f_name']['placeholder']) ? @$template->field_data['f_name']['placeholder'] : 'Enter First Name' }}" />
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                                            <label class="form-label form-mandatory" for="last-name">{{ !empty(@$template->field_data['l_name']['label']) ? @$template->field_data['l_name']['label'] : 'Last Name' }}</label>
                                            <input type="text" oninput="validate(this)" id="last-name" class="form-control text_required" field_name="{{ !empty(@$template->field_data['l_name']['validation_1']) ? @$template->field_data['l_name']['validation_1'] : 'Last Name field is required' }}" field_max="{{ !empty(@$template->field_data['l_name']['validation_2']) ? @$template->field_data['l_name']['validation_2'] : 'Can have only a maximum of 50 characters/numbers' }}" name="last-name" placeholder="{{ !empty(@$template->field_data['l_name']['placeholder']) ? @$template->field_data['l_name']['placeholder'] : 'Enter Last Name' }}" />
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                            <label class="form-label form-mandatory" for="designation">{{ !empty(@$template->field_data['designation']['label']) ? @$template->field_data['designation']['label'] : 'Designation' }}</label>
                                            <input type="text" oninput="validate(this)" id="designation" class="form-control text_required" field_name="{{ !empty(@$template->field_data['designation']['validation_1']) ? @$template->field_data['designation']['validation_1'] : 'Designation field is required' }}" field_max="{{ !empty(@$template->field_data['designation']['validation_2']) ? @$template->field_data['designation']['validation_2'] : 'Can have only a maximum of 50 characters/numbers' }}" name="designation" placeholder="{{ !empty(@$template->field_data['designation']['placeholder']) ? @$template->field_data['designation']['placeholder'] : 'Enter Designation' }}" />
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                            <label class="form-label form-mandatory" for="organization">{{ !empty(@$template->field_data['organization']['label']) ? @$template->field_data['organization']['label'] : 'Organization' }}</label>
                                            <input type="text" oninput="validate(this)" id="organization" class="form-control text_required" field_name="{{ !empty(@$template->field_data['organization']['validation_1']) ? @$template->field_data['organization']['validation_1'] : 'Organization field is required' }}" field_max="{{ !empty(@$template->field_data['organization']['validation_2']) ? @$template->field_data['organization']['validation_2'] : 'Can have only a maximum of 50 characters/numbers' }}" name="organization" placeholder="{{ !empty(@$template->field_data['organization']['placeholder']) ? @$template->field_data['organization']['placeholder'] : 'Enter Organization' }}" />
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                            <label class="form-label form-mandatory" for="address">{{ !empty(@$template->field_data['address']['label']) ? @$template->field_data['address']['label'] : 'Address' }}</label>
                                            <input type="text" oninput="validate(this)" id="address" class="form-control text_required" field_name="{{ !empty(@$template->field_data['address']['validation_1']) ? @$template->field_data['address']['validation_1'] : 'Address field is required' }}" field_max="{{ !empty(@$template->field_data['address']['validation_2']) ? @$template->field_data['address']['validation_2'] : 'Can have only a maximum of 50 characters/numbers' }}" name="address" placeholder="{{ !empty(@$template->field_data['address']['placeholder']) ? @$template->field_data['address']['placeholder'] : 'Enter Address' }}" />
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                            <label class="form-label form-mandatory" for="city">{{ !empty(@$template->field_data['city']['label']) ? @$template->field_data['city']['label'] : 'City' }}</label>
                                            <input type="text" oninput="validate(this)" id="city" class="form-control text_required" field_name="{{ !empty(@$template->field_data['city']['validation_1']) ? @$template->field_data['city']['validation_1'] : 'City field is required' }}" field_max="{{ !empty(@$template->field_data['city']['validation_2']) ? @$template->field_data['city']['validation_2'] : 'Can have only a maximum of 50 characters/numbers' }}" name="city" placeholder="{{ !empty(@$template->field_data['city']['placeholder']) ? @$template->field_data['city']['placeholder'] : 'Enter City' }}" />
                                        </div>

                                        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                                            <label class="form-label form-mandatory" for="country">{{ !empty(@$template->field_data['country']['label']) ? @$template->field_data['country']['label'] : 'Country' }}</label>
                                            <select class="country select_tag_required" field_name="Country cannot be empty" id="country" name="country">
                                                <option value="" selected disabled>{{ !empty($template->field_data['country']['placeholder']) ? @$template->field_data['country']['placeholder'] : 'Select Country' }}</option>
                                                @foreach($country as $row)
                                                <option value="{{ $row->id }}" telephone_code="{{ $row->telephone_code }}">{{ $row->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                                            <label class="form-label" for="pincode">{{ !empty($template->field_data['pin_code']['label']) ? @$template->field_data['pin_code']['label'] : 'Pin Code' }}</label>
                                            <input type="text" oninput="validate(this)" id="pincode" class="form-control" field_name="{{ !empty($template->field_data['pin_code']['validation_1']) ? @$template->field_data['pin_code']['validation_1'] : 'Pin Code field is required' }}" field_max="{{ !empty(@$template->field_data['pin_code']['validation_3']) ? @$template->field_data['pin_code']['validation_3'] : 'Can have only a maximum of 50 characters/numbers' }}" name="pincode" placeholder="{{ !empty($template->field_data['pin_code']['placeholder']) ? @$template->field_data['pin_code']['placeholder'] : 'Enter Pin Code' }}" />
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                                            <label class="form-label" for="landline">{{ !empty($template->field_data['landline']['label']) ? @$template->field_data['landline']['label'] : 'Landline' }}</label>
                                            <input type="text" oninput="validate(this)" id="landline" class="form-control" field_name="{{ !empty($template->field_data['landline']['validation_1']) ? @$template->field_data['landline']['validation_1'] : 'Landline field is required' }}" field_max="{{ !empty(@$template->field_data['landline']['validation_2']) ? @$template->field_data['landline']['validation_2'] : 'Can have only a maximum of 50 characters/numbers' }}" name="landline" placeholder="{{ !empty($template->field_data['landline']['placeholder']) ? @$template->field_data['landline']['placeholder'] : 'Enter Landline' }}" />
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-7 col-lg-7">
                                            <label class="form-label form-mandatory" for="telephone_code">{{ !empty($template->field_data['mobile']['label']) ? @$template->field_data['mobile']['label'] : 'Mobile Number' }}</label>
                                            <div class="row g-2 align-items-start">
                                                <div class="col-12 col-md-4">
                                                    <select class="telephone_code select_tag_required" name="telephone_code" field_name="Country Code cannot be empty" id="telephone_code">
                                                        <option value="" selected disabled></option>
                                                        @foreach($country as $row)
                                                        <option value="{{ $row->telephone_code }}">{{ $row->telephone_code . ' ' . $row->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Mobile Number -->
                                                <div class="col-12 col-md-8">
                                                    <input type="text" oninput="validate(this)" id="mobile_number" class="form-control text_required mobile_no" field_name="{{ !empty($template->field_data['mobile']['validation_1']) ? @$template->field_data['mobile']['validation_1'] : 'Mobile Number field is required' }}" data-validation_2="{{ !empty($template->field_data['mobile']['validation_2']) ? @$template->field_data['mobile']['validation_2'] : 'Mobile Number should be in the range of 6-11 in length.' }}" data-validation_3="{{ !empty($template->field_data['mobile']['validation_3']) ? @$template->field_data['mobile']['validation_3'] : 'Mobile Number should be in the range of 6-11 in length.' }}" name="mobile_number" placeholder="{{ !empty($template->field_data['mobile']['placeholder']) ? @$template->field_data['mobile']['placeholder'] : 'Enter Mobile Number' }}" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                                            <label class="form-label" for="website">{{ !empty($template->field_data['website']['label']) ? $template->field_data['website']['label'] : 'Website' }}</label>
                                            <input type="text" oninput="validate(this)" id="website" class="form-control" field_name="{{ !empty($template->field_data['website']['validation_1']) ? $template->field_data['website']['validation_1'] : 'Website field is required' }}" field_max="{{ !empty(@$template->field_data['website']['validation_2']) ? @$template->field_data['landline']['validation_2'] : 'Can have only a maximum of 50 characters/numbers' }}" name="website" placeholder="{{ !empty($template->field_data['website']['placeholder']) ? @$template->field_data['website']['placeholder'] : 'Enter Website' }}" />
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                            <label class="form-label form-mandatory" for="profession">{{ !empty($template->field_data['profession']['label']) ? @$template->field_data['profession']['label'] : 'Profession' }}</label>
                                            <select class="profession select_tag_required" field_name="{{ !empty($template->field_data['profession']['validation']) ? @$template->field_data['profession']['validation'] : 'Profession cannot be empty' }}" id="profession" name="profession">
                                                <option value="" selected disabled>{{ !empty($template->field_data['profession']['placeholder']) ? @$template->field_data['profession']['placeholder'] : 'Select Profession' }}</option>
                                                @foreach($professions as $profession)
                                                <option value="{{ @$profession->id }}">{{ @$profession->name }}</option>
                                                @endforeach
                                                <option value="Other">{{ !empty($template->field_data['other']['label']) ? @$template->field_data['other']['label'] : 'Others' }}</option>
                                            </select>
                                            <div class="other_option_div d-none">
                                                <input type="text" oninput="validate(this)" name="other_profession" field_name="Profession" class="form-control other_profession mt-2" placeholder="{{ !empty($template->field_data['other']['placeholder']) ? @$template->field_data['other']['placeholder'] : 'Other profession' }}">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                            <label class="form-label form-mandatory" for="session">{{ !empty($template->field_data['session']['label']) ? @$template->field_data['session']['label'] : 'Session' }}</label>
                                            <select class="session select_tag_required" field_name="{{ !empty($template->field_data['session']['validation']) ? @$template->field_data['session']['validation'] : 'Session cannot be empty' }}" id="session" name="session">
                                                <option value="" selected disabled>{{ !empty($template->field_data['session']['placeholder']) ? @$template->field_data['session']['placeholder'] : 'Select Session' }}</option>
                                                @foreach($session_timings as $session_timing)
                                                <option value="{{ @$session_timing->id }}">{{ @$session_timing->name }}</option>
                                                @endforeach
                                                <!-- <option value="Full Day">Full Day</option>
                                                <option value="Session 1 & 2 (08.50 - 13.40)">Session 1 & 2 (08.50 - 13.40)</option>
                                                <option value="Session 3 (14.30 - 16.30)">Session 3 (14.30 - 16.30)</option> -->
                                            </select>
                                        </div>
                                        <div class="col-12 d-flex justify-content-between">
                                            <input type="hidden" name="event_id" id="event_id" value="{{$event_id}}">
                                            <input type="hidden" name="ticket_id" id="ticket_id" value="{{$ticket_id}}">
                                            <input type="hidden" id="form_template_id" name="form_template_id" value="{{@$template->id}}">
                                            <input type="hidden" name="step_status" id="step_status" value="step_2">
                                            <button type="button" class="btn btn-secondary btn-prev" id="prev_2">
                                                <i class="bx bx-left-arrow-alt bx-sm ms-sm-n2 me-sm-2"></i>
                                                <span class="align-middle d-sm-inline-block d-none">{{ !empty(@$template->field_data['prev']['label']) ? @$template->field_data['prev']['label'] : 'Previous' }}</span>
                                            </button>
                                            <button type="submit" class="btn btn-primary btn-next">
                                                <span class="align-middle d-sm-inline-block d-none me-sm-2">{{ !empty(@$template->field_data['next']['label']) ? @$template->field_data['next']['label'] : 'Next' }}</span>
                                                <i class="bx bx-right-arrow-alt bx-sm me-sm-n2"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>


                            <!-- Review -->
                            <div id="div_step_3" class="content div_step">
                                <form class="form_step_3" id="form_step_3">
                                    <h6 class="mb-0">Review & Submit</h6>
                                    <table class="table border">
                                        <thead>
                                            <center>
                                                <h4>Review and Submit</h4>
                                            </center>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['title']['label']) ? @$template->field_data['title']['label'] : 'Title' }}</th>
                                                <td><span class="p_title" id="p_title"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['f_name']['label']) ? @$template->field_data['f_name']['label'] : 'First Name' }}</th>
                                                <td><span class="p_first_name" id="p_first_name"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['l_name']['label']) ? @$template->field_data['l_name']['label'] : 'Last Name' }}</th>
                                                <td><span class="p_last_name" id="p_last_name"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['designation']['label']) ? @$template->field_data['designation']['label'] : 'Designation' }}</th>
                                                <td><span class="p_designation" id="p_designation"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['organization']['label']) ? @$template->field_data['organization']['label'] : 'Organization' }}</th>
                                                <td><span class="p_organization" id="p_organization"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['address']['label']) ? @$template->field_data['address']['label'] : 'Address' }}</th>
                                                <td><span class="p_address" id="p_address"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['city']['label']) ? @$template->field_data['city']['label'] : 'City' }}</th>
                                                <td><span class="p_city" id="p_city"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['country']['label']) ? @$template->field_data['country']['label'] : 'Country' }}</th>
                                                <td><span class="p_country" id="p_country"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['pin_code']['label']) ? @$template->field_data['pin_code']['label'] : 'Pin Code' }}</th>
                                                <td><span class="p_pincode" id="p_pincode"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['landline']['label']) ? @$template->field_data['landline']['label'] : 'Landline' }}</th>
                                                <td><span class="p_landline" id="p_landline"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['mobile']['label']) ? @$template->field_data['mobile']['label'] : 'Mobile Number' }}</th>
                                                <td><span class="p_mobile" id="p_mobile"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['website']['label']) ? @$template->field_data['website']['label'] : 'Website' }}</th>
                                                <td><span class="p_website" id="p_website"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['profession']['label']) ? @$template->field_data['profession']['label'] : 'Profession' }}</th>
                                                <td><span class="p_profession" id="p_profession"></span></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">{{ !empty(@$template->field_data['session']['label']) ? @$template->field_data['session']['label'] : 'Session' }}</th>
                                                <td><span class="p_session" id="p_session"></span></td>
                                            </tr>
                                        </tbody>

                                    </table>
                                    <div class="col-12 d-flex justify-content-between">
                                        <input type="hidden" name="event_id" id="event_id" value="{{$event_id}}">
                                        <input type="hidden" name="ticket_id" id="ticket_id" value="{{$ticket_id}}">
                                        <button type="button" class="btn btn-secondary btn-prev" id="prev_3">
                                            <i class="bx bx-left-arrow-alt bx-sm ms-sm-n2 me-sm-2"></i>
                                            <span class="align-middle d-sm-inline-block d-none">{{ !empty(@$template->field_data['prev']['label']) ? @$template->field_data['prev']['label'] : 'Previous' }}</span>
                                        </button>
                                        <button type="submit" class="btn btn-success btn-submit">{{ !empty(@$template->field_data['submit']['label']) ? @$template->field_data['submit']['label'] : 'Submit' }}</button>
                                    </div>
                                </form>
                            </div>
                            <div class="row justify-content-center text-center py-3 reg-timer" id="reg-timer" style="background-color: #000; color: #fff; display:none;">
                                <div class="col-6 border-end">
                                    <h3 id="minutes" class="mb-0" style="font-weight: bold; font-size: 20px; color: #fff;">14</h3>
                                    <small style="font-size: 12px;">Minutes</small>
                                </div>
                                <div class="col-6">
                                    <h3 id="seconds" class="mb-0" style="font-weight: bold; font-size: 20px; color: #fff;">59</h3>
                                    <small style="font-size: 12px;">Seconds</small>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
                <!-- /Vertical Wizard -->
            </div>
            <!-- / Content -->

        </div>
    </div>


    <!-- Core JS -->

    <!-- build:js assets/vendor/js/theme.js  -->



    <script src="{{ asset('custom/js/jquery.js') }}"></script>

    <script src="{{ asset('custom/js/popper.js') }}"></script>
    <script src="{{ asset('custom/js/bootstrap.js') }}"></script>



    <script src="{{ asset('custom/js/autocomplete-js.js') }}"></script>

    <script src="{{ asset('custom/js/pickr.js') }}"></script>



    <script src="{{ asset('custom/js/perfect-scrollbar.js') }}"></script>


    <script src="{{ asset('custom/js/hammer.js') }}"></script>

    <!-- <script src="../../assets/vendor/libs/i18n/i18n.js"></script> -->


    <!-- <script src="../../assets/vendor/js/menu.js"></script> -->

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('custom/js/bs-stepper.js') }}"></script>
    <script src="{{ asset('custom/js/bootstrap-select.js') }}"></script>
    <script src="{{ asset('custom/js/select2.js') }}"></script>
    <script src="{{ asset('custom/js/sweetalert2.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.min.js"></script>

    <!-- Page JS -->

    <script src="{{ asset('custom/js/form-wizard-icons.js') }}"></script>
    <script type="text/javaScript">
        function resize() {
            window.parent.autoResize();
        }

        $(window).on('resize', resize);
        $(window).on('change', resize);
        $(window).on('click', resize);
    </script>


</body>

</html>

<!-- beautify ignore:end -->