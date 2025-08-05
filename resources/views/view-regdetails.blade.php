<!doctype html>

<html
  lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta name="robots" content="noindex, nofollow" />

  <title>ZAK Group - View Registration Details</title>



  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="../../assets/img/favicon/favicon.ico" />


  <link rel="stylesheet" href="{{ asset('custom/css/pickr-themes.css') }}" />

  <link rel="stylesheet" href="{{ asset('custom/css/core.css') }}" />
  <style type="text/css">
    @media (max-width: 1024px) {
      .logo_adjust {
        margin-left: 50px;
      }

      .text-details {
        margin-left: 174px;
        border-top-width: 0px;
        border-top-style: solid;
        margin-top: 0px;
        top: -68px;
      }

      .main_div {
        margin-top: -60px !important;
      }
    }

    @media (max-width: 600px) {
      .logo_adjust {
        margin-left: 127px;
      }

      .text-details {
        top: -20px;
        margin-left: 80px;
      }

      .main_div {
        margin-top: -5px !important;
      }
    }
  </style>
</head>

<body>
  <!-- 
  <div class="table-responsive container" style="max-width: fit-content;margin-top: 4px;background-image: url(https://zak.glass/2024/public/form-bg/bg-view.jpg);background-repeat: no-repeat;background-size: 100% 100%;">
    <table class="table align-bottom" style="border: none;">
      <img src="https://zak.glass/2024/storage/app/public/images/events/view_qr_banner_image_1751436005_56.jpg" style="width: 100%; height: 100%;border-radius: 5px;" alt="zak-logo">
    </table>
    <div> <img src="https://zak.glass/2024/storage/app/public/images/registrations/qrcodes/44199_1013_00000.png" alt="" style="width: 150px; display: block;margin-left: auto;margin-right: auto;" class="img-responsive" />
    </div>
    <div style="margin-top: 17px;">
      <a href="https://facades.africa/nbo/reg.php?pdf=https://zak.glass/2024/public/tickets/users-ticket/pass_56_97_1013_REG-5.pdf&name=Nairobi" class="btn" style="display: block;margin-left: auto;margin-right: auto;background-color: #50066c; border-color: #50066c;font-weight: bold;color: white;" download>Download Pass</a>
    </div>
    <table class="table align-bottom" style="margin-top: 7px;border: #50066c;">
      <tbody>
        <tr class="align-middle">
          <td><b>Event Name</b></td>
          <td>{{@$event->eventName}}</td>
        </tr>
        <tr class="align-middle">
          <td><b>Serial Number</b></td>
          <td>{{@$formdata->serial_no}}</td>
        </tr>
        <tr class="align-middle">
          <td><b>Name</b></td>
          <td>{{@$formdata->first_name}} {{@$formdata->last_name}}</td>
        </tr>
        <tr class="align-middle">
          <td><b>Designation</b></td>
          <td>{{@$formdata->designation}}</td>
        </tr>
        <tr class="align-middle">
          <td><b>Company</b></td>
          <td>{{@$formdata->organization}}</td>
        </tr>
        <tr class="align-middle">
          <td><b>Email</b></td>
          <td>{{@$formdata->email}}<br></td>
        </tr>
        <tr class="align-middle">
          <td><b>Mobile</b></td>
          <td>{{@$formdata->phone}}</td>
        </tr>
      </tbody>
    </table>
  </div> -->

  <div class="table-responsive container" style="max-width: fit-content;margin-top: 4px;background-image: url(/bg-view.jpg);background-repeat: no-repeat;background-size: 100% 100%;">
    <table class="table align-bottom" style="border: none;">
      <?php $banner = 'https://zak.glass/2024/storage/app/public/images/events/view_qr_banner_image_1751436005_56.jpg'; ?>
      <img src="{{ asset('storage/event_images/' . $event->eventImage) }}" style="width: 100%; height: 100%;border-radius: 5px;" alt="zak-logo">
    </table>
    <div><img src="{{ asset('storage/' . $formdata->file->qrcode_image_path) }}" alt="" style="width: 150px; display: block;margin-left: auto;margin-right: auto;" class="img-responsive" /></div>
    <?php
    $color_code = '#2196f3';
    if (@$event->colour_code != '') {
      $color_code = @$event->colour_code;
    }
    ?>
    <div style="margin-top: 17px;">
      <?php if (@$formdata->file->apple_wallet_path != '') { ?>
        <div class="row">
          <div class="col-sm-6 col-md-6 col-lg-6 col-6 d-flex align-items-center justify-content-center">

            <?php if (@$event->website != '') {
              @$filenameOnly = pathinfo($formdata->file->apple_wallet_path, PATHINFO_FILENAME);
            ?>
              <a href="<?php echo 'https://' . @$event->website . '?pkn=' . @$filenameOnly; ?>" target="_blank"><img src="https://zak.glass/2024/images/a_p_wallet.png" alt="Apple" width="170"></a>
            <?php } else { ?>
              <a href="{{ asset('storage/' . @$formdata->file->apple_wallet_path) }}" target="_blank"><img src="https://zak.glass/2024/images/a_p_wallet.png" alt="Apple" width="170"></a>
            <?php } ?>
          </div>
          <div class="col-sm-6 col-md-6 col-lg-6 col-6 d-flex align-items-center justify-content-center">

            <?php if (@$event->website != '') {
              if (!empty($formdata->file->pass_1)) { ?>
                <a href="<?php echo 'https://' . $event->website . '?pdf=' . asset('storage/' . @$formdata->file->pass_1) . '&name=' . $event->city; ?>" download><img src="https://zak.glass/2024/images/pdf.png" alt="Apple" width="170"></a>
              <?php }
            } else {
              if (!empty($formdata->file->pass_1)) {
              ?>
                <a href="{{ asset('storage/' . @$formdata->file->pass_1) }}" download><img src="https://zak.glass/2024/images/pdf.png" alt="Apple" width="170"></a>
            <?php }
            } ?>
          </div>
        </div>
      <?php } else { ?>
        <?php if (@$event->website != '') {
          if (!empty($formdata->file->pass_1)) { ?>
            <a href="<?php echo 'https://' . $event->website . '?pdf=' . asset('storage/' . @$formdata->file->pass_1) . '&name=' . $event->city; ?>" class="btn" style="display: block;margin-left: auto;margin-right: auto;background-color: {{$color_code}}; border-color: {{$color_code}};font-weight: bold;color: white;" download> Download Pass</a>
          <?php }
        } else {
          ?>
          <a href="<?php echo asset('storage/' . @$formdata->file->pass_1); ?>" class="btn" style="display: block;margin-left: auto;margin-right: auto;background-color: {{$color_code}}; border-color: {{$color_code}};font-weight: bold;color: white;" download>Download Pass</a>
        <?php
        } ?>
      <?php } ?>
    </div>
    <table class="table align-bottom" style="margin-top: 7px;border: <?php echo $color_code; ?>">
      <tbody>
        <tr class="align-middle">
          <td><b>Event Name</b></td>
          <?php

          if (isset($event->eventName)) {
            $eventname = strtoupper($event->eventName);
            $eventname_1 = str_replace('ç', "Ç", $eventname);
          } else {
            $eventname_1 = 'NA';
          } ?>
          <td>{{ $eventname_1  }}</td>
        </tr>
        <tr class="align-middle">
          <td><b>Serial Number</b></td>
          <td>{{ isset($formdata->serial_no) ? strtoupper($formdata->serial_no) : 'NA' }}</td>
        </tr>
        <tr class="align-middle">
          <td><b>Name</b></td>
          <?php
          $name = $formdata->first_name . ' ' . $formdata->last_name;
          ?>
          <td>{{ isset($name) ? strtoupper($name) : 'NA'  }}</td>
        </tr>
        <?php if (isset($formdata->designation)) { ?>
          <tr class="align-middle">
            <td><b>Designation</b></td>
            <td>{{ isset($formdata->designation) ? strtoupper($formdata->designation) : 'NA'  }}</td>
          </tr>
        <?php } ?>
        <?php if (isset($formdata->organization)) { ?>
          <tr class="align-middle">
            <td><b>Company</b></td>
            <td>{{ isset($formdata->organization) ? strtoupper($formdata->organization) : 'NA'  }}</td>
          </tr>
        <?php } ?>
        <tr class="align-middle">
          <td><b>Email</b></td>
          <?php
          if (isset($formdata->email)) {
            $email = $formdata->email;
          } else {
            $email = 'NA';
          }
          //  $email1=substr($email,0,30) . "<br>";
          $email1 = chunk_split($email, 28, "<br>");
          ?>
          <td><?php echo $email1; ?></td>
        </tr>
        <tr class="align-middle">
          <td><b>Mobile</b></td>
          <td>{{ isset($formdata->phone) ? ($formdata->phone) : 'NA'  }}</td>
        </tr>
      </tbody>
    </table>
  </div>




  <script src="{{ asset('custom/js/jquery.js') }}"></script>

  <script src="{{ asset('custom/js/popper.js') }}"></script>
  <script src="{{ asset('custom/js/bootstrap.js') }}"></script>



</body>

</html>

<!-- beautify ignore:end -->