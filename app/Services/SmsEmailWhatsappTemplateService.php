<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\FormData;
use App\Models\FormDataFile;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\TicketPermission;
use App\Models\TicketTemplate;
use App\Models\WalletTemplate;
use App\Models\Profession;
use App\Models\SessionTiming;
use App\Models\TimeZone;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Mpdf\Mpdf;
use PKPass\PKPass;

class SmsEmailWhatsappTemplateService
{
    public function getEmailTemplate($user)
    {
        $event = Event::where('id', $user->event_id)->first();
        $replaced_placeholder = placeholder_replace($user, $event);
        $ticket = Ticket::where('id', $user->ticket_id)->where('event_id', $user->event_id)->first();
        $ticket_permission = TicketPermission::where('ticket_id', $user->ticket_id)->where('event_id', $user->event_id)->first();
        $ticket_template = TicketTemplate::where('ticket_id', $user->ticket_id)->where('event_id', $user->event_id)->first();
        $permissions = json_decode($ticket_permission->permission, true);
        if ($user->status == 1 && in_array("A2", $permissions)) {
            $headerImage = $ticket_template->ack_email_header_banner;
            $footerImage = $ticket_template->ack_email_footer_image;
            $headerImageS = asset('storage/ticket-template/' . $headerImage);
            $footerImageS = asset('storage/ticket-template/' . $footerImage);

            $subject = $ticket_template->ack_subject;
            $email_body = $ticket_template->ack_email_body;
            $emailText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $email_body);

            $footerText = $ticket_template->ack_email_footer;

            $htmlView = view('ticket/email_template', compact('emailText', 'headerImage', 'footerImage', 'headerImageS', 'footerText', 'footerImageS'))->render();

            $emailInputs = [
                'fromEmail' => @$ticket->from_email,
                'fromName' => @$ticket->from_name,
                'ccEmail' => @$ticket->cc_email,
                'ccName' => @$ticket->cc_name,
                'toEmail' => @$user->email,
                'toName' => @$user->first_name . ' ' . @$user->last_name,
                'mailSubject' => @$subject,
                'mailContent' => @$htmlView,
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'provider' => 'sendgrid',
                'mailType' => 'ack',
            ];
            return $emailInputs;
        } else if ($user->status == 2 && in_array("C2", $permissions)) {
            // Log::info("enters in c2");
            if (in_array("C4", $permissions)) {     //pass1
                // Log::info("enters in C4");
                $pass1 = $this->getPass_1($user, $event, $ticket, $ticket_template);
            }
            if (in_array("C5", $permissions)) {     //pass2
            }
            if (in_array("C6", $permissions)) {     //pass3
            }
            $apple_wallet_path = '';
            $apple_pass_link = '';
            if (in_array("C7", $permissions)) {     //apple wallet
                $wallet_template = WalletTemplate::where('ticket_id', $user->ticket_id)->where('event_id', $user->event_id)->first();
                $apple_wallet_path = $this->getAppleWallet($user, $event, $ticket, $wallet_template);
                $apple_pass_link = 'https://' . $ticket_template->share_url . '/reg.php?pkn=' . $user->event_id . '_' . $user->id . '.pkpass';
            }
            $headerImage = $ticket_template->con_email_header_banner;
            $footerImage = $ticket_template->con_email_footer_image;
            $headerImageS = asset('storage/ticket-template/' . $headerImage);
            $footerImageS = asset('storage/ticket-template/' . $footerImage);

            $subject = $ticket_template->con_subject;
            $email_body = $ticket_template->con_email_body;
            $emailText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $email_body);

            $footerText = $ticket_template->con_email_footer;
            $calendar_code = isset($ticket_template->calendar_code) ? $ticket_template->calendar_code : '';
            $share_url = isset($ticket_template->share_url) ? $ticket_template->share_url : '';
            $event_id = $event->id;
            $country_id = $event->country;
            $htmlView = view('ticket/email_template', compact('emailText', 'headerImage', 'footerImage', 'headerImageS', 'footerText', 'footerImageS', 'calendar_code', 'share_url', 'apple_pass_link', 'event_id', 'country_id'))->render();

            $emailInputs = [
                'fromEmail' => @$ticket->from_email,
                'fromName' => @$ticket->from_name,
                'ccEmail' => @$ticket->cc_email,
                'ccName' => @$ticket->cc_name,
                'toEmail' => @$user->email,
                'toName' => @$user->first_name . ' ' . @$user->last_name,
                'mailSubject' => @$subject,
                'mailContent' => @$htmlView,
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'pass1' => @$pass1 ? @$pass1 : '',
                'apple_wallet_path' => @$apple_wallet_path ? @$apple_wallet_path : '',
                'fileName' => @$ticket_template->pass_1_file_name ? @$ticket_template->pass_1_file_name : 'Event Pass',
                'provider' => 'sendgrid',
                'mailType' => 'con',
            ];
            return $emailInputs;
        } else if ($user->status == 3 && in_array("R2", $permissions)) {
            $headerImage = $ticket_template->reg_email_header_banner;
            $footerImage = $ticket_template->reg_email_footer_image;
            $headerImageS = asset('storage/ticket-template/' . $headerImage);
            $footerImageS = asset('storage/ticket-template/' . $footerImage);

            $subject = $ticket_template->reg_subject;
            $email_body = $ticket_template->reg_email_body;
            $emailText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $email_body);

            $footerText = $ticket_template->reg_email_footer;

            $htmlView = view('ticket/email_template', compact('emailText', 'headerImage', 'footerImage', 'headerImageS', 'footerText', 'footerImageS'))->render();

            $emailInputs = [
                'fromEmail' => @$ticket->from_email,
                'fromName' => @$ticket->from_name,
                'ccEmail' => @$ticket->cc_email,
                'ccName' => @$ticket->cc_name,
                'toEmail' => @$user->email,
                'toName' => @$user->first_name . ' ' . @$user->last_name,
                'mailSubject' => @$subject,
                'mailContent' => @$htmlView,
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'provider' => 'sendgrid',
                'mailType' => 'reg',
            ];
            return $emailInputs;
        }
    }
    public function getAppleWallet($user, $event, $ticket, $wallet_template)
    {
        // Replace the parameters below with the path to your .p12 certificate and the certificate password!
        $path = base_path('apple_certificates.p12');
        $pass = new PKPass($path, 'MOHahj1VPXRf');
        $late_lon = explode(',', (string)$wallet_template->latitude_longitude);
        $late = (float)trim($late_lon[0]);
        $lon = (float)trim($late_lon[1]);
        $qr_code_value = $user->serial_no;
        $serialNumber = $user->event_id . '_' . $user->id;
        $name = @$user->first_name . ' ' . @$user->last_name;
        $company = @$user->organization;
        $designation = @$user->designation;
        $dateObj = date_create(@$event->eventDateTime);
        $date = date_format(@$dateObj, "d-M-Y");     // 21-Mar-2025
        $time = date_format(@$dateObj, "h:i A");
        $TimeZone = TimeZone::select('value')->where('id', $event->timeZone)->first();
        $userDateTime = Carbon::createFromFormat('Y-m-d H:i:s', @$event->eventDateTime, $TimeZone->value);
        $utcDateTime = $userDateTime->setTimezone('UTC')->subHours(2);
        $utcDateTimePlusOneDay = $utcDateTime->copy()->addDay();
        $text_color = 'rgb(255, 255, 255)';
        if ($wallet_template->text_color == '1' || $wallet_template->text_color == 1) {
            $text_color = 'rgb(0, 0, 0)';
        }
        $strip_image_path = Storage::path('/public/ticket-template/' . $wallet_template->apple_header_banner);
        // echo $late .'<br>'. $lon;exit;

        // Pass content
        $data = [
            'description' => $wallet_template->event_description,
            'formatVersion' => 1,
            'organizationName' => 'Zak World of Façades',
            'passTypeIdentifier' => 'pass.com.zakwof.ticket', // Change this!
            'serialNumber' => $serialNumber,
            'teamIdentifier' => 'JZMC8NLH2R', // Change this!
            'eventTicket' => [
                // 'headerFields' => [
                //     [
                //         'key' => 'Event date',
                //         'label' => 'Event date',
                //         'value' => '05-07 Dec 2024',
                //         'textAlignment' => 'PKTextAlignmentLeft',
                //     ]
                // ],
                // 'primaryFields' => [
                //     [
                //         'key' => 'origin',
                //         'value' => 'event name',
                //         'label' => 'ATTENDEE',
                //         'textAlignment' => 'PKTextAlignmentRight',

                //     ]
                // ],
                'secondaryFields' => [
                    [
                        'key' => 'Attendee',
                        'label' => 'Attendee',
                        'value' => $name,
                    ],
                ],
                'auxiliaryFields' => [
                    [
                        'key' => 'Company',
                        'label' => 'Company',
                        'value' => $company,
                    ],
                ],
                'backFields' => [
                    [
                        'key' => 'attendeee',
                        'label' => 'Event',
                        'value' => 'Zak World of Façades',
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Venue',
                        'value' => $wallet_template->venue_link,
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Date',
                        'value' => @$date,
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Time',
                        'value' => @$time,
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Name',
                        'value' => $name,
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Designation',
                        'value' => $designation,
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Company',
                        'value' => $company,
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Session',
                        'value' => @$user->session,
                    ],
                    [
                        'key' => 'latest',
                        'label' => 'Latest Agenda',
                        'value' => @$wallet_template->agenda_url,
                    ],
                    [
                        'key' => 'calendar',
                        'label' => 'Add this event to your calendar',
                        'value' => @$wallet_template->calendar_link,
                    ],
                    [
                        'key' =>  'Thank you for travelling easyJet ',
                        'label' =>  'About the Event',
                        'value' =>  @$wallet_template->about_event,
                    ],
                    [
                        'key' =>  'privacypolicy',
                        'label' =>  'Privacy Policy',
                        'value' =>  'Organized by Zak Exhibitions & Conferences | All Rights Reserved ' . 'https://zakworldoffacades.com/privacy-policy/',
                    ],
                    [
                        'key' =>  'contactUs',
                        'label' =>  'Contact Us',
                        'value' =>  str_replace('schedule', 'contact', @$wallet_template->agenda_url),
                    ],
                ],
            ],
            'barcode' => [
                'format' => 'PKBarcodeFormatQR',
                'message' => @$qr_code_value,
                'messageEncoding' => 'iso-8859-1',
                'altText' => @$qr_code_value,
            ],
            'expirationDate' => @$utcDateTimePlusOneDay->format('Y-m-d\TH:i\Z'),
            'foregroundColor' => @$text_color,
            'backgroundColor' => @$wallet_template->bgcolor,
            'labelColor' => @$text_color,
            'locations' => [
                [
                    'latitude' => @$late,
                    'longitude' => @$lon,
                    'relevantText' => @$event->venue
                ]
            ],
            'relevantDate' => $utcDateTime->format('Y-m-d\TH:i\Z')
        ];
        $pass->setData($data);

        // $pass->addFile('lan/en.lproj/pass.strings', 'en.lproj/pass.strings');
        // $pass->addFile('lan/fr.lproj/pass.strings', 'fr.lproj/pass.strings');

        // Add files to the pass package
        $pass->addFile('public/images/icon.png');
        $pass->addFile('public/images/icon@2x.png');
        $pass->addFile('public/images/icon@3x.png');
        if ($wallet_template->text_color == 1) {
            $pass->addFile('public/images/b_logo.png', 'logo.png');
            $pass->addFile('public/images/b_logo@2x.png', 'logo@2x.png');
            $pass->addFile('public/images/b_logo@3x.png', 'logo@3x.png');
        } else {
            $pass->addFile('public/images/w_logo.png', 'logo.png');
            $pass->addFile('public/images/w_logo@2x.png', 'logo@2x.png');
            $pass->addFile('public/images/w_logo@3x.png', 'logo@3x.png');
        }
        $pass->addFile($strip_image_path, 'strip.png');
        $filename = 'users_apple_wallet/' . $user->event_id . '_' . $user->id . '_' . time() . '.pkpass';
        // Get the binary content of the pass
        $pkpassContent = $pass->create(false, false); // no echo, no auto file write
        // Store in Laravel's public disk (storage/app/public)
        Storage::disk('public')->put($filename, $pkpassContent);
        // return asset('storage/users_apple_wallet/' . $fileName);
        $formData = FormData::where('id', $user->id)->first();
        if (isset($formData->id)) {
            FormDataFile::updateOrCreate(
                [
                    'form_data_id' => $formData->id
                ], // condition
                [
                    'form_data_id' => $formData->id,
                    'apple_wallet_path' => $filename
                ]
            );
        }
        return $filename;
    }
    public function getPass_1($user, $event, $ticket, $ticket_template)
    {
        $form_data_file = FormDataFile::select('qrcode_image_path')->where('form_data_id', $user->id)->first();
        if ($form_data_file->qrcode_image_path == null || $user->unique_code == null) {
            generate_qr_image($user);
        }
        $headerImage = $ticket_template->pass_1_header_image;
        $footerImage = $ticket_template->pass_1_footer_image;
        $headerImageS = public_path('storage/ticket-template/' . $headerImage);
        $footerImageS = public_path('storage/ticket-template/' . $footerImage);
        // Log::info("enters in C4");
        $html = view('pass1', compact('user', 'event', 'ticket', 'headerImageS', 'footerImageS', 'form_data_file'))->render();
        $mpdf = new Mpdf([
            'fontDir' => resource_path('fonts/montserrat'),
            'fontdata' => [
                'montserrat' => [
                    'R' => 'Montserrat-Regular.ttf',
                    'B' => 'Montserrat-SemiBold.ttf',
                    'I' => 'Montserrat-Italic.ttf',
                    'BI' => 'Montserrat-BoldItalic.ttf',
                ],
            ],
            'default_font' => 'montserrat',
            'format' => 'A4',
            'margin_top' => 0,
            'margin_bottom' => 0,
            'margin_left' => 0,
            'margin_right' => 0,
        ]);

        $mpdf->WriteHTML($html);
        $pdfContent = $mpdf->Output('', 'S'); // 'S' = return as string
        $filename = "users-ticket/pass_1_" . $event->id . "_" . $user->id . '_' . time() . ".pdf";
        Storage::disk('public')->makeDirectory('users-ticket'); // ensure dir exists
        // $success = Storage::disk('public')->put($filename, $pdfContent);
        Storage::disk('public')->put($filename, $pdfContent);

        // if (!$success) {
        //     Log::error('PDF not saved!', ['filename' => $filename]);
        // } else {
        //     Log::info('PDF saved to storage/public', ['filename' => $filename]);
        // }
        // removeTicketPassFile($filename);
        $formData = FormData::where('id', $user->id)->first();
        if (isset($formData->id)) {
            FormDataFile::updateOrCreate(
                [
                    'form_data_id' => $formData->id
                ], // condition
                [
                    'form_data_id' => $formData->id,
                    'pass_1' => $filename
                ]
            );
        }
        return $filename;
    }
    public function getSmsTemplate($user)
    {
        $event = Event::where('id', $user->event_id)->first();
        $replaced_placeholder = placeholder_replace($user, $event);
        $ticket = Ticket::where('id', $user->ticket_id)->where('event_id', $user->event_id)->first();
        $ticket_permission = TicketPermission::where('ticket_id', $user->ticket_id)->where('event_id', $user->event_id)->first();
        $ticket_template = TicketTemplate::where('ticket_id', $user->ticket_id)->where('event_id', $user->event_id)->first();
        $permissions = json_decode($ticket_permission->permission, true);


        $number = explode(" ", $user->phone);
        $mobile_code = $number[0];
        $mobile_number = $number[1];
        $api_name = '';
        if ($mobile_code == '91') {
            $api_name = 'nettyfish';
        } else {
            $api_name = 'smsmsg';
        }

        if ($user->status == 1 && in_array("A1", $permissions)) {

            $sms_body = $ticket_template->ack_sms_content;
            $smsText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $sms_body);

            $smsInputs = [
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'message' => @strip_tags($smsText),
                'mobile_code' => $mobile_code,
                'mobile_number' => $mobile_number,
                'provider' => $api_name,
                'sender_id' => $ticket->sms_sender_id,
                'mailType' => 'ack',
            ];
            return $smsInputs;
        } else if ($user->status == 2 && in_array("C1", $permissions)) {
            $sms_body = $ticket_template->con_sms_content;
            $smsText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $sms_body);

            $smsInputs = [
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'message' => @strip_tags($smsText),
                'mobile_code' => $mobile_code,
                'mobile_number' => $mobile_number,
                'provider' => $api_name,
                'sender_id' => $ticket->sms_sender_id,
                'mailType' => 'con',
            ];
            return $smsInputs;
        } else if ($user->status == 3 && in_array("R1", $permissions)) {
            $sms_body = $ticket_template->reg_sms_content;
            $smsText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $sms_body);

            $smsInputs = [
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'message' => @strip_tags($smsText),
                'mobile_code' => $mobile_code,
                'mobile_number' => $mobile_number,
                'provider' => $api_name,
                'sender_id' => $ticket->sms_sender_id,
                'mailType' => 'reg',
            ];
            return $smsInputs;
        }
    }
    public function getWhatsAppTemplate($user)
    {
        $event = Event::where('id', $user->event_id)->first();
        $replaced_placeholder = placeholder_replace($user, $event);

        $ticket = Ticket::where('id', $user->ticket_id)->where('event_id', $user->event_id)->first();
        $ticket_permission = TicketPermission::where('ticket_id', $user->ticket_id)->where('event_id', $user->event_id)->first();
        $ticket_template = TicketTemplate::where('ticket_id', $user->ticket_id)->where('event_id', $user->event_id)->first();
        $permissions = json_decode($ticket_permission->permission, true);
        $ticket_pass = FormDataFile::select('pass_1')->where('form_data_id', $user->id)->first();

        $number = explode(" ", $user->phone);
        $mobile_code = $number[0];
        $mobile_number = $number[1];
        $api_name = 'msgapi';

        if ($user->status == 1 && in_array("A3", $permissions)) {

            $whatsapp_body = $ticket_template->ack_whatsapp_content;
            $whatsappText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $whatsapp_body);

            $whatsappInputs = [
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'message' => $whatsappText,
                'mobile_code' => $mobile_code,
                'mobile_number' => $mobile_number,
                'provider' => $api_name,
                'mailType' => 'ack',
            ];
            return $whatsappInputs;
        } else if ($user->status == 2 && in_array("C3", $permissions)) {
            $whatsapp_body = $ticket_template->con_whatsapp_content;
            $whatsappText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $whatsapp_body);

            $whatsappInputs = [
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'message' => $whatsappText,
                'mobile_code' => $mobile_code,
                'mobile_number' => $mobile_number,
                'provider' => $api_name,
                'ticket_pass' => @$ticket_pass->pass_1,
                'mailType' => 'con',
            ];
            return $whatsappInputs;
        } else if ($user->status == 3 && in_array("R3", $permissions)) {
            $whatsapp_body = $ticket_template->reg_whatsapp_content;
            $whatsappText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $whatsapp_body);

            $whatsappInputs = [
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'message' => $whatsappText,
                'mobile_code' => $mobile_code,
                'mobile_number' => $mobile_number,
                'provider' => $api_name,
                'mailType' => 'reg',
            ];
            return $whatsappInputs;
        }
    }
    public function getSmsCampaignTemplate($user, $campaign_details, $otherInputs)
    {
        $event = Event::where('id', $user->event_id)->first();
        $replaced_placeholder = placeholder_replace($user, $event);
        $number = explode(" ", $user->phone);
        $mobile_code = $number[0];
        $mobile_number = $number[1];
        $api_name = '';
        if ($mobile_code == '91') {
            $api_name = 'nettyfish';
        } else {
            $api_name = 'smsmsg';
        }
        if ($campaign_details->type == 1) {
            $sms_body = $campaign_details->sms_body;
            $smsText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $sms_body);

            $smsInputs = [
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'message' => @strip_tags($smsText),
                'mobile_code' => $mobile_code,
                'mobile_number' => $mobile_number,
                'provider' => $api_name,
                'sender_id' => $campaign_details->sms_sender_id,
                'mailType' => 'marketing',
            ];
            return $smsInputs;
        } else {
            Log::error("type not matches in SmsEmailWhatsappTemplateService file for sms");
        }
    }

    public function getEmailCampaignTemplate($user, $campaign_details, $otherInputs)
    {
        $event = Event::where('id', $user->event_id)->first();
        $replaced_placeholder = placeholder_replace($user, $event);


        if ($campaign_details->type == 2) {
            $headerImage = $campaign_details->email_header_banner;
            $footerImage = $campaign_details->email_footer_image;
            $headerImageS = asset('storage/marketing-template/' . $headerImage);
            $footerImageS = asset('storage/marketing-template/' . $footerImage);

            $subject = $campaign_details->email_subject;
            $email_body = $campaign_details->email_body;
            $emailText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $email_body);

            $footerText = $campaign_details->email_footer;
            @$calendar_code = isset($campaign_details->calendar_code) ? $campaign_details->calendar_code : '';
            @$share_url = isset($campaign_details->share_url) ? $campaign_details->share_url : '';
            @$apple_wallet_path = '';
            @$apple_pass_link = '';
            @$pass1 = '';
            @$custom_attachment = '';
            @$custom_attachment_file_name = '';
            if (@$otherInputs['attach_pass'] == 1) {
                $files = FormDataFile::select('qrcode_image_path', 'pass_1', 'apple_wallet_path')->where('form_data_id', $user->id)->first();
                if (Storage::disk('public')->exists($files->apple_wallet_path)) {
                    @$apple_wallet_path = $files->apple_wallet_path;
                    @$apple_pass_link = 'https://' . $campaign_details->share_url . '/reg.php?pkn=' . $user->event_id . '_' . $user->id . '.pkpass';
                }
                if (Storage::disk('public')->exists($files->pass_1)) {
                    @$pass1 = $files->pass_1;
                }
            }
            if (@$otherInputs['attach_custom_pass'] == 1) {
                if (Storage::disk('public')->exists('marketing-template/' . $campaign_details->email_custom_attachment)) {
                    @$custom_attachment = 'marketing-template/' . $campaign_details->email_custom_attachment;
                    @$custom_attachment_file_name = $campaign_details->email_custom_attachment_filename ? $campaign_details->email_custom_attachment_filename : 'Custom Attachment';
                }
            }
            $event_id = $event->id;
            $country_id = $event->country;
            $htmlView = view('ticket/email_template', compact('emailText', 'headerImage', 'footerImage', 'headerImageS', 'footerText', 'footerImageS', 'calendar_code', 'share_url', 'apple_pass_link', 'event_id', 'country_id'))->render();

            $campaignInputs = [
                'fromEmail' => @$campaign_details->from_email,
                'fromName' => @$campaign_details->from_name,
                'ccEmail' => @$campaign_details->cc_email,
                'ccName' => @$campaign_details->cc_name,
                'toEmail' => @$user->email,
                'toName' => @$user->first_name . ' ' . @$user->last_name,
                'mailSubject' => @$subject,
                'mailContent' => @$htmlView,
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'pass1' => @$pass1 ? @$pass1 : '',
                'apple_wallet_path' => @$apple_wallet_path ? @$apple_wallet_path : '',
                'custom_attachment' => @$custom_attachment ? @$custom_attachment : '',
                'custom_attachment_file_name' => @$custom_attachment_file_name ? @$custom_attachment_file_name : '',
                // 'fileName' => @$ticket_template->pass_1_file_name ? @$ticket_template->pass_1_file_name : 'Event Pass',
                'fileName' => 'Event Pass',
                'provider' => 'sendgrid',
                'mailType' => 'marketing',
            ];
            return $campaignInputs;
        } else {
            Log::error("type not matches in SmsEmailWhatsappTemplateService file for email");
        }
    }

    public function getWhatsAppCampaignTemplate($user, $campaign_details, $otherInputs)
    {
        $event = Event::where('id', $user->event_id)->first();
        $replaced_placeholder = placeholder_replace($user, $event);
        $ticket_pass = FormDataFile::select('pass_1')->where('form_data_id', $user->id)->first();
        $number = explode(" ", $user->phone);
        $mobile_code = $number[0];
        $mobile_number = $number[1];
        $api_name = 'msgapi';
        if ($campaign_details->type == 3) {
            $whatsapp_body = $campaign_details->whatsapp_body;
            $whatsappText = str_replace($replaced_placeholder['placeholders'], $replaced_placeholder['placeholder_values'], $whatsapp_body);

            $whatsappInputs = [
                'eventId' => @$user->event_id,
                'formDataId' => @$user->id,
                'message' => $whatsappText,
                'mobile_code' => $mobile_code,
                'mobile_number' => $mobile_number,
                'provider' => $api_name,
                'ticket_pass' => @$ticket_pass->pass_1,
                'mailType' => 'marketing',
            ];
            return $whatsappInputs;
        } else {
            Log::error("type not matches in SmsEmailWhatsappTemplateService file for whatsapp");
        }
    }
}
