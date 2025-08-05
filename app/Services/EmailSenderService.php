<?php

namespace App\Services;

use SendGrid;
use SendGrid\Mail\Mail;
use App\Models\SmsEmailWhatsappReport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class EmailSenderService
{
    public function send(array $emailContent)
    {
        // Example switch for multiple providers
        switch ($emailContent['provider']) {
            case 'sendgrid':
                return $this->sendViaSendGrid($emailContent);
            case 'alibaba':
                return $this->sendViaAlibaba($emailContent);
            default:
                throw new \Exception("Unsupported provider: " . $emailContent['provider']);
        }
    }

    protected function sendViaSendGrid(array $content)
    {
        $res = [];
        $notificationDetails = [];
        $notificationType = '';
        switch ($content['mailType']) {
            case 'ack':
                $notificationType = 1;
                break;
            case 'con':
                $notificationType = 2;
                break;
            case 'reg':
                $notificationType = 3;
                break;
            case 'marketing':
                $notificationType = 4;
                break;
        }
        $fromEmail = $content['fromEmail'];
        $fromName = $content['fromName'];
        $ccEmail = $content['ccEmail'];
        $ccName = $content['ccName'];
        $subject = $content['mailSubject'];
        $to = $content['toEmail'];
        $to_name = $content['toName'];
        $mailContent = $content['mailContent'];
        $email = new Mail();
        $email->setFrom($fromEmail, $fromName);
        $email->setReplyTo($fromEmail, $fromName);
        $email->addCc($ccEmail, $ccName);
        $email->setSubject($subject);
        $email->addTo($to, $to_name ?? '');
        $email->addContent("text/html", $mailContent);

        $mailAttachments = [];

        // PDF
        if (!empty($content['pass1'])) {
            $pdfPath = storage_path('app/public/' . $content['pass1']);
            if (file_exists($pdfPath) && filesize($pdfPath) > 0) {
                $mailAttachments[] = [
                    'fileEncoded' => base64_encode(file_get_contents($pdfPath)),
                    'fileType' => 'application/pdf',
                    'fileName' => $content['fileName'] . '.pdf',
                    'contentType' => 'attachment',
                ];
            }
        }

        // Apple Wallet
        if (!empty($content['apple_wallet_path'])) {
            $pkpassPath = storage_path('app/public/' . $content['apple_wallet_path']);
            if (file_exists($pkpassPath) && filesize($pkpassPath) > 0) {
                $mailAttachments[] = [
                    'fileEncoded' => base64_encode(file_get_contents($pkpassPath)),
                    'fileType' => 'application/vnd.apple.pkpass',
                    'fileName' => 'Wallet.pkpass',
                    'contentType' => 'attachment',
                ];
            }
        }

        // Custom Attachment
        if (!empty($content['custom_attachment'])) {
            $pdfPath = storage_path('app/public/' . $content['custom_attachment']);
            if (file_exists($pdfPath) && filesize($pdfPath) > 0) {
                $mailAttachments[] = [
                    'fileEncoded' => base64_encode(file_get_contents($pdfPath)),
                    'fileType' => 'application/pdf',
                    'fileName' => $content['custom_attachment_file_name'] . '.pdf',
                    'contentType' => 'attachment',
                ];
            }
        }

        // Attach all files consistently
        if (count($mailAttachments) > 0) {
            foreach ($mailAttachments as $attachment) {
                $email->addAttachment(
                    $attachment['fileEncoded'],
                    $attachment['fileType'],
                    $attachment['fileName'],
                    $attachment['contentType']
                );
            }
        }

        $sendgrid = new SendGrid(env('SENDGRID_SECRET_KEY'));

        try {
            $response = $sendgrid->send($email);
            $statusCode = $response->statusCode();
            $sendGridHeaders = $response->headers();
            $apiMessageId = '';
            $apiMessagestatus = '';
            foreach ($sendGridHeaders as $k => $headertext) {
                //Getting Message Id from Send Grid Response
                if (strpos($headertext, 'X-Message-Id') !== false) {
                    $msgIdArr = explode(":", $headertext);
                    if (isset($msgIdArr[1]) && trim($msgIdArr[1]) != '') {
                        $apiMessageId = trim($msgIdArr[1]);
                        $apiMessagestatus = 'Accepted';
                    }
                }
                //Getting Message status from Send Grid Response
                if (strpos($headertext, ' ' . $statusCode . ' ') !== false) {
                    $apiMessagestatus = trim(substr($headertext, strpos($headertext, ' ' . $statusCode . ' ') + strlen(' ' . $statusCode . ' ')));
                }
            }
            $notificationDetails['form_data_id'] = $content['formDataId'];
            $notificationDetails['notification_type'] = $notificationType;
            $notificationDetails['channel'] = 2;
            $notificationDetails['api'] = $content['provider'];
            $notificationDetails['message_id'] = $apiMessageId;
            $notificationDetails['message_status'] = $apiMessagestatus;
            $notificationDetails['from_source'] = $fromEmail;
            $notificationDetails['to_source'] = $to;
            $notificationDetails['info'] = 'Email sent to the user via sendgrid:' . $content['formDataId'];
            SmsEmailWhatsappReport::create($notificationDetails);
            Log::info("Email sent to the user via sendgrid:\n" . print_r($response, true));
            $res['status'] = 'success';
            $res['message'] = 'Email sent successfully using SendGrid API.';
            return $res;
        } catch (\Exception $e) {
            return $e->getMessage();
        }


        // $email = new Mail();
        // $email->setFrom($content['from_email'], $content['from_name']);
        // $email->setSubject($content['subject']);
        // $email->addTo($content['to_email'], $content['to_name'] ?? '');
        // $email->addContent("text/html", $content['html_body']);

        // $sendgrid = new SendGrid($content['provider_key']); // Key from DB or config

        // return $sendgrid->send($email);
    }

    protected function sendViaAlibaba(array $content)
    {
        // Alibaba implementation goes here
    }
}
