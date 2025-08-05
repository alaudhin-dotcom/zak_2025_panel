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

class StatusCallBackUpdateEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $accessKey;

    public function __construct($user, $accessKey)
    {
        $this->user = $user;
        $this->accessKey = $accessKey;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $response = '';
        $curl = curl_init();
        $curl_post_url = "https://api.sendgrid.com/v3/messages?limit=10&query=to_email%3D%22" . str_replace("@", "%40", $this->user->to_source) . "%22AND%20from_email%3D%22" . str_replace("@", "%40", $this->user->from_source) . "%22";
        curl_setopt_array($curl, array(
            CURLOPT_URL => $curl_post_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_POSTFIELDS => "{}",
            CURLOPT_HTTPHEADER => array("Authorization: Bearer " . $this->accessKey),
        ));
        // dd($curl_post_url);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $sendGridEmailMsgDet = [];
        if ($err) {
            $testMsg['curl_error'] = $err;
            echo "\n <br/>  Error : <pre>";
            print_r($testMsg);
            echo "</pre>";
        } else {
            $sendGridEmailMsgDet = json_decode($response, true);
            echo "\n <br/> Send Grid Response: <pre>";
            print_r($sendGridEmailMsgDet);
            echo "</pre>";
        }

        if (isset($sendGridEmailMsgDet['messages']) && count($sendGridEmailMsgDet['messages']) > 0) {
            $messagesArr = $sendGridEmailMsgDet['messages'];
            foreach ($messagesArr as $k => $senGridMsgStatusDet) {
                $msgIdParts = explode(".", $senGridMsgStatusDet['msg_id']);
                if (isset($msgIdParts[0]) && $msgIdParts[0] != '' && $msgIdParts[0] == $this->user->message_id) {
                    if ($senGridMsgStatusDet['to_email'] == $this->user->to_source && $senGridMsgStatusDet['from_email'] == $this->user->from_source) {
                        $apiMessageId = $msgIdParts[0];
                        $apiMessageStatus = $senGridMsgStatusDet['status'];
                        $apimessage_opens_count = $senGridMsgStatusDet['opens_count'];
                        $apimessage_clicks_count = $senGridMsgStatusDet['clicks_count'];
                        $support_info = 'Send Grid Email status updated';
                        echo "\n <br/> apiMessageId = " . $apiMessageId;
                        echo "\n <br/> apiMessageStatus = " . $apiMessageStatus;


                        // $fp = fopen('testingresponse.php', 'a'); //opens file in append mode.
                        // fwrite($fp, print_r($sendGridEmailMsgDet, true));
                        // fclose($fp);
                        // echo "<pre>";
                        // print_r($sendGridEmailMsgDet);
                        // echo "</pre>";
                        $updateArr = array(
                            'message_status' => $apiMessageStatus,
                            'click_count' => $apimessage_clicks_count,
                            'open_count' => $apimessage_opens_count,
                            'info' => $support_info,
                        );

                        SmsEmailWhatsappReport::where('message_id', $apiMessageId)->update($updateArr);
                    }
                }
            }
        } else {
            echo "\n <br/> Message Id not available";
        }
    }
}
