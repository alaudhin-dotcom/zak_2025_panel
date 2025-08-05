<?php

namespace App\Jobs;

use App\Models\FormData;
use App\Models\SmsEmailWhatsappReport;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\{InteractsWithQueue, SerializesModels};
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Exception;


class StatusCallBackUpdateSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $apiKey;
    protected $apiSecret;

    public function __construct($user, $apiKey, $apiSecret)
    {
        $this->user = $user;
        $this->apiKey = $apiKey;
        $this->apiSecret = $apiSecret;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $response = '';


        $url = 'http://139.99.131.165/api/v2/MessageStatus?ApiKey=' . $this->apiKey . '&ClientId=' . $this->apiSecret . '&MessageId=' . $this->user->message_id;
        $crl = curl_init();
        curl_setopt($crl, CURLOPT_HTTPHEADER, array('Accept: text/json'));
        curl_setopt($crl, CURLOPT_URL, $url);
        curl_setopt($crl, CURLOPT_FRESH_CONNECT, true);
        curl_setopt($crl, CURLOPT_RETURNTRANSFER, true);
        $data = curl_exec($crl);
        curl_close($crl);
        $response = json_decode($data, true);
        if (isset($response['Data']) && is_array($response['Data'])) {
            $result_data = $response['Data'];
            // print_r($result_data);
            // echo $result_data['ErrorCode'] . '====';
            // $fp = fopen('testingnettyfishresponse.php', 'a'); //opens file in append mode.
            // fwrite($fp, print_r($data, true));
            // fwrite($fp, print_r($result_data, true));
            // fclose($fp);
            $apimessage_opens_count = "1";
            $apimessage_clicks_count = "1";
            $apiMessageStatus = '';



            $array1 = array("Success" => "0", "Account details cannot be blank" => "001", "SenderId cannot be blank" => "003", "Message cannot be blank" => "004", "Message properties cannot be blank" => "005", "Internal Server Error Occured" => "006", "Invalid ApiCredentials" => "007", "User account locked, contact your Administrator" => "009", "Unauthorized API access" => "010", "Unauthorized IP address" => "011", "Message length violation" => "012", "Invalid mobile numbers" => "013", "Invalid SenderId" => "015", "Invalid groupid" => "017", "Group Not Allowed in BulkSMS" => "018", "Invalid schedule date" => "019", "Message or mobile number cannot be blank" => "020", "Parameter missing" => "023", "Invalid template or template mismatch" => "024", "Invalid date range" => "026", "Group not found" => "028", "Record already exist" => "029", "Queue Connection Closed" => "033", "Unable to create campaign at this time please try again later." => "034", "Error While Publishing DLR." => "036", "Report Not Found." => "041", "Max Mobile Number limit exceeded" => "042", "Insufficient Credits" => "1025", "Invalid Template while message processing" => "1026", "Invalid SenderId while message processing" => "1029", "Spam Message Detected" => "1044", "User account inactive" => "1047", "Country not found in master data" => "1081", "Network not found" => "1082", "Price not found" => "1083", "Expired" => "1084", "Route not found" => "1085", "Failover route not found" => "1086", "Failover expired" => "1087", "Failover price not found" => "1088", "Failover failed" => "1089", "Account Validity Expired" => "1090", "Encoding Error" => "1091", "OA/DA Error" => "1092", "Queue Message Expired" => "1093", "Invalid HTTP gateway config" => "1094", "HTTP Request Exception" => "1095");




            $apiErrorCode = $result_data['ErrorCode'];
            $key_code = array_search($apiErrorCode, $array1);
            if ($key_code != "") {
                $support_info = $key_code;
            } else {
                $support_info = $apiErrorCode;
            }
            if ($apiErrorCode == 0) {
                $apiMessageStatus = 'Delivered';
            }
            if ($result_data['Status'] == 'DELIVRD') {
                $apiMessageStatus = 'Delivered';
            }

            $apiMessageId = $result_data['MessageId'];

            $updateArr = array(
                'message_status' => $apiMessageStatus,
                'click_count' => $apimessage_clicks_count,
                'open_count' => $apimessage_opens_count,
                'info' => $support_info,
            );

            SmsEmailWhatsappReport::where('message_id', $apiMessageId)->update($updateArr);
        } else {
            echo "\n <br/> Invalid or empty Data";
        }
    }
}
