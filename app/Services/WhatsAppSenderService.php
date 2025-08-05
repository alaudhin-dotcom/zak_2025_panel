<?php

namespace App\Services;

use App\Models\SmsEmailWhatsappReport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class WhatsAppSenderService
{
    public function sendWhatsApp(array $content)
    {
        // Example switch for multiple providers
        switch ($content['provider']) {
            case 'msgapi':
                return $this->sendViaMsgapi($content);
            default:
                throw new \Exception("Unsupported provider: " . $content['provider']);
        }
    }

    protected function sendViaMsgapi(array $content)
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
        $combinedmobileNumber = '+' . $content['mobile_code'] . $content['mobile_number'];
        $mobileNumber = str_replace(' ', '', $combinedmobileNumber);
        $message = str_replace('$mobileNumber', $mobileNumber, $content['message']);
        @$form_pdf = $content['ticket_pass'];
        $message = str_replace('$form_pdf', $form_pdf, $message);
        $message = str_replace('https://zak.sg/', '', $message);
        try {
            $curl = curl_init();
            curl_setopt_array(
                $curl,
                array(
                    CURLOPT_URL => 'https://api.msg91.com/api/v5/whatsapp/whatsapp-outbound-message/',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => "$message",

                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'authkey: 353177AEcrLxSVdy9g60180912P1',
                    ),
                )
            );
            $response = curl_exec($curl);
            curl_close($curl);
            $result = json_decode($response, true);
            $message_id = @$result['data']['message_uuid'];
            $message_msg91_status = $result['status'];
            $notificationDetails['form_data_id'] = $content['formDataId'];
            $notificationDetails['notification_type'] = $notificationType;
            $notificationDetails['channel'] = 3;
            $notificationDetails['api'] = $content['provider'];
            $notificationDetails['message_id'] = $message_id;
            $notificationDetails['message_status'] = $message_msg91_status;
            $notificationDetails['to_source'] = $mobileNumber;
            $notificationDetails['info'] = 'WhatsApp sent to the user via Msg91:' . $content['formDataId'];
            SmsEmailWhatsappReport::create($notificationDetails);
            Log::info("whatsapp sent to the user via msg:\n" . print_r($result, true));
            return @$result;
        } catch (\Exception $e) {
            Log::error("Failed to send msg whatsapp to user ID {$content['formDataId']}: " . $e->getMessage());
            return $e->getMessage();
        }
        //	dd($testmsg);

    }
}
