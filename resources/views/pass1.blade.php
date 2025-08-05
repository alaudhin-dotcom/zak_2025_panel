<!DOCTYPE html>
<html>

<head>
    <title>Ticket PDF</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://fonts.googleapis.com/css?family=Montserrat' rel='stylesheet'>
    <title>A4 Paper Size with Shade - Centered Content</title>
    <style>
        /* Set A4 size */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Set content to fill the entire A4 page */
        html,
        body {
            max-width: max-content;
            margin: auto;

        }

        body * {
            font-family: 'Montserrat' !important;
        }

        .full_body {
            width: 210mm;
            height: 297mm;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;

        }

        /* Style content with shaded background */
        .content {
            width: 100%;
            height: 100%;
            /* padding: 10px; */
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        .header {
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
            top: 0;
            padding: 0px;
            /* height: 280px; */
        }

        hr {
            border-top: 1px solid #8c8b8b;
        }

        table {
            border: 1px solid black;
            border-collapse: collapse;
        }

        tr:first-child td {
            border: 1px solid #000;
        }

        tr+tr td {
            padding-top: 14px;
        }
    </style>
</head>

<body>
    <div class="full_body">
        <div class="content header" style="font-weight:600;">
            <img src="{{ @$headerImageS }}" alt="" style="width:210mm;position:relative;">
            <!-- <hr> -->
            <div style="width: 100%;">
                <div style="margin-top: 20px;">
                    <div style="font-size: 15px; margin-left: 50px; margin-right: 50px;line-height: 1.7;font-family: montserrat; font-weight: bold;">
                        Hi,
                    </div>
                </div>
                <div style="margin-top: 20px;">
                    <div style="font-size: 15px; margin-left: 50px; margin-right: 50px;line-height: 1.3;font-family: montserrat; font-weight: bold;">Here is your event pass for the <span style="color:red;">Zak World of Façades</span> conference. Registration starts from
                        08:00 onwards. Kindly produce your business card/ID and QR code in this event pass at the registration desk to collect your badge.
                    </div>
                </div>
            </div>
            <div style="margin-top: 20px; font-size: 20px; margin-left: 50px; margin-right: 50px;font-family: montserrat; font-weight: bold; text-align:center;">
                <span style="color:red;">{{$event->eventName}}</span>
            </div>
            <div style="margin-top: 20px;font-size: 15px;padding-left: 50px; padding-right: 50px;">
                <table style="width:100%;border-spacing: 8px;">
                    <tr>
                        <td style="width:70%; padding: 8px;font-weight: bold;" colspan="2">Venue: <span style="color:red;">{{$event->venue}}</span></td>
                        <td style="width:30%; padding: 8px;font-weight: bold;">Date: <span style="color:red;"></span></td>
                    </tr>
                    <tr style="border: 1px solid #000;">
                        <td style="padding: 8px;" colspan="3"><span style="color:red;font-weight: bold;">Your QR Code & Details:</span></td>
                    </tr>
                    <tr>
                        <td style="width:20%; padding: 8px;text-align: center;" rowspan="4"><img src="{{ asset('storage/' . @$form_data_file->qrcode_image_path) }}" alt="" style="width:115px;text-align: center; vertical-align: middle;"></td>
                        <td style="width:80%; padding-top: 10px;font-weight: bold;" colspan="2">Name: <span style="color:red;">{{@$user->first_name}} {{@$user->last_name}}</span></td>
                    </tr>
                    <tr>
                        <td style="width:80%; padding-top: 10px;font-weight: bold;" colspan="2">Organization: <span style="color:red;">{{@$user->designation}}</span></td>
                    </tr>
                    <tr>
                        <td style="width:80%; padding-top: 10px;font-weight: bold;" colspan="2">Registration Number: <span style="color:red;">{{@$user->serial_no}}</span></td>
                    </tr>
                    <tr>
                        <td style="width:80%; padding-top: 10px;padding-bottom: 11px;font-weight: bold;" colspan="2">Session: <span style="color:red;">{{@$user->sessionTiming->name}}</span></td>
                    </tr>

                </table>
            </div>
            <!-- <table style="margin-top: 0px;width:100%; margin-left: 48px; margin-right: 50px;">
                <tr>
                    <td style="width:70%;font-size: 15px; line-height: 1.7;font-family: montserrat; font-weight: bold;">
                        <p>Event: <span style="color:red;">Zak World of Façades</span></p>
                        <p>Venue: <span style="color:red;">Ethniki Asfalistiki Conference Centre</span></p>
                        <p>Date: <span style="color:red;">29th May 2025</span></p>
                    </td>
                    <td style="width: 30%; text-align: center; vertical-align: top;">
                        <img src="/qrcode.png" alt="QR Code" style="width: 100px; display: block; margin: 0 auto;">
                        <div style="font-size: 12px; margin-top: -10px;font-weight: bold;">REG-196</div>
                    </td>
                </tr>
            </table>
            <div style="margin-top: -15px;">
                <div style="font-size: 17px; margin-left: 50px; margin-right: 50px;line-height: 0.7;font-family: sarabun; font-weight: bold;">
                    <p><span style="text-decoration:underline;color:red">Your Details:</span></p>
                    <p>Name: <span style="color:red;">Kishore</span></p>
                    <p>Organization: <span style="color:red;">Zak Trade Fairs & Exhibitions</span></p>
                    <p>Registration Number: <span style="color:red;">REG-124</span></p>
                    <p>Session: <span style="color:red;"> ช่องสามและสี่ </span>
                </div>
            </div> -->
            <div style="margin-top: 15px;">
                <div style="font-size: 15px; margin-left: 50px; margin-right: 50px;line-height: 1.3;font-family: montserrat; font-weight: bold;">
                    Visit <span style="color:red;">www.zakgroup.com</span> to view the latest updated agenda.
                </div>
            </div>
            <div style="margin-top: 17px;">
                <div style="font-size: 15px; margin-left: 50px; margin-right: 50px;line-height: 1.3;font-family: montserrat; font-weight: bold;">
                    Please note, this event pass is non-transferable. Valid photo ID is required for event access.
                </div>
            </div>
            <div style="margin-top: 17px;">
                <div style="font-size: 15px; margin-left: 50px; margin-right: 50px;line-height: 1.3;font-family: montserrat; font-weight: bold;">
                    For any query, please contact <span style="color:red;">{{@$ticket->cc_name}}</span> at <span style="color:red;">{{@$ticket->cc_email}}</span>
                </div>
            </div>
            <div style="margin-top: 15px;">
                <div style="font-size: 15px; margin-left: 50px; margin-right: 50px;line-height: 0.5;font-family: montserrat; font-weight: bold;">
                    <p>Regards,</p>
                    <p style="color:red;">Zak World of Façades Organizing Team <br> </p>
                </div>
            </div>
            <div style="margin-top: 17px;margin-left: 50px; margin-right: 50px;">
                <img src="{{ @$footerImageS }}" alt="" width="690" height="180" style="position:relative;top:10px;">
            </div>
        </div>
    </div>
    </div>
</body>

</html>