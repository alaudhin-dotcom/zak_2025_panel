<?php

namespace App\Services;

use App\Models\SmsEmailWhatsappReport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SmsSenderService
{
    public function sendSms(array $content)
    {
        // Example switch for multiple providers
        switch ($content['provider']) {
            case 'nettyfish':
                return $this->sendVianettyfish($content);
            case 'smsmsg':
                return $this->sendViaSmsMsg($content);
            default:
                throw new \Exception("Unsupported provider: " . $content['provider']);
        }
    }

    protected function sendVianettyfish(array $content)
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
        $ApiKey = 'cc2be142-6e93-449d-8e22-1f48139d814f';
        $ClientId = 'ac1a77a1-9f03-4b5e-b758-c9e031066cbd';
        $sender_id = $content['sender_id'];
        $mobileNumber = str_replace("+", "", $content['mobile_number']);
        $mobile = substr($mobileNumber, -10);
        //	$message_org = 'Thank you for registering for the Zak Event Expo 2022 your unique registration number is '.$serial_no.' kindly check '.$tiny_url.' for more info';
        //	dd($message);
        $testmsg = str_replace("https://", "www.", trim($content['message']));
        $testmsg = str_replace("&amp;", "&", $testmsg);
        //	dd($testmsg);
        $testmsg = urlencode($testmsg);
        try {
            $url = 'http://139.99.131.165/api/v2/SendSMS?SenderId=' . $sender_id . '&Message=' . $testmsg . '&MobileNumbers=' . $mobile . '&ApiKey=' . $ApiKey . '&ClientId=' . $ClientId;
            //	dd($url);
            $crl = curl_init();
            curl_setopt($crl, CURLOPT_URL, $url);
            curl_setopt($crl, CURLOPT_FRESH_CONNECT, true);
            curl_setopt($crl, CURLOPT_RETURNTRANSFER, true);
            $data = curl_exec($crl);
            curl_close($crl);
            $response = json_decode($data, true);
            $result_data = @$response['Data'];
            foreach ($result_data as $response) {
                $status = $response['MessageErrorDescription'];
                $msg_Id = $response['MessageId'];
            }
            $notificationDetails['form_data_id'] = $content['formDataId'];
            $notificationDetails['notification_type'] = $notificationType;
            $notificationDetails['channel'] = 1;
            $notificationDetails['api'] = $content['provider'];
            $notificationDetails['message_id'] = $msg_Id;
            $notificationDetails['message_status'] = $status;
            $notificationDetails['to_source'] = $mobile;
            $notificationDetails['info'] = 'SMS sent to the user via nettyfish:' . $content['formDataId'];
            SmsEmailWhatsappReport::create($notificationDetails);
            Log::info("Sms sent to the user via nettyfish:\n" . print_r($response, true));
            $res['status'] = 'success';
            $res['message'] = 'SMS sent successfully using Nettifish SMS API.';
            return $res;
        } catch (\Exception $e) {
            Log::error("Failed to send nettyfish Sms to user ID {$content['formDataId']}: " . $e->getMessage());
            return $e->getMessage();
        }
        //	dd($testmsg);

    }

    protected function sendViaSmsMsg(array $content)
    {
        $res = [];
        $notificationDetails = [];
        $notificationType = '';
        $apiMessageId = '';
        switch ($content['mailType']) {
            case 'ack':
                $notificationType = 1;
                $apiMessageId = 'smsmsg_' . $content['formDataId'] . '_1';
                break;
            case 'con':
                $notificationType = 2;
                $apiMessageId = 'smsmsg_' . $content['formDataId'] . '_2';
                break;
            case 'reg':
                $notificationType = 3;
                $apiMessageId = 'smsmsg_' . $content['formDataId'] . '_3';
                break;
            case 'marketing':
                $notificationType = 4;
                $apiMessageId = 'smsmsg_' . $content['formDataId'] . '_4';
                break;
        }
        $authkey = '353177AEcrLxSVdy9g60180912P1';
        $mobile = $content['mobile_code'] . $content['mobile_number'];
        $mobileNumber = str_replace("+", "", $mobile);
        $testmsg = str_replace("https://", "www.", trim($content['message']));
        $testmsg = str_replace("&amp;", "&", $testmsg);
        $msg_tmp = urlencode($testmsg);
        try {
            $url = "https://api.msg91.com/api/sendhttp.php?sender=ZAKWOF&route=default&mobiles=$mobileNumber&authkey=$authkey&unicode=1&message=$msg_tmp";
            //	dd($url);
            $crl = curl_init();
            curl_setopt($crl, CURLOPT_URL, $url);
            curl_setopt($crl, CURLOPT_FRESH_CONNECT, true);
            curl_setopt($crl, CURLOPT_RETURNTRANSFER, true);
            $data = curl_exec($crl);
            curl_close($crl);
            $response = json_decode($data, true);
            $notificationDetails['form_data_id'] = $content['formDataId'];
            $notificationDetails['notification_type'] = $notificationType;
            $notificationDetails['channel'] = 1;
            $notificationDetails['api'] = $content['provider'];
            $notificationDetails['message_id'] = $apiMessageId;
            $notificationDetails['message_status'] = 'Success';
            $notificationDetails['to_source'] = $mobile;
            $notificationDetails['info'] = 'SMS sent to the user via Msg91:' . $content['formDataId'];
            SmsEmailWhatsappReport::create($notificationDetails);
            Log::info("Sms sent to the user via SmsMsg:\n" . print_r($response, true));
            $res['status'] = 'success';
            $res['message'] = 'SMS sent successfully using Msg91 SMS API.';
            return $res;
        } catch (\Exception $e) {
            Log::error("Failed to send SmsMsg Sms to user ID {$content['formDataId']}: " . $e->getMessage());
            return $e->getMessage();
        }
    }
}
