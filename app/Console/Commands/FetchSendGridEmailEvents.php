<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class FetchSendGridEmailEvents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sendgrid:fetch-events';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $response = '';
        $accessKey = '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';
        //$sendgridUrlToFetchEmailStatus = "https://api.sendgrid.com/v3/messages/".trim($sendgridEmailRow->api_message_id);
        $curl = curl_init();
        $curl_post_url = "https://api.sendgrid.com/v3/messages?limit=10&query=to_email%3D%22" . str_replace("@", "%40", 'kishore@zakconferences.com') . "%22AND%20from_email%3D%22" . str_replace("@", "%40", 'info@zakgroup.com') . "%22";
        curl_setopt_array($curl, array(
            CURLOPT_URL => $curl_post_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_POSTFIELDS => "{}",
            CURLOPT_HTTPHEADER => array("Authorization: Bearer " . $accessKey),
        ));
        // dd($curl_post_url);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $sendGridEmailMsgDet = [];
        if ($err) {
            $testMsg['curl_error'] = $err;
            echo "\n <br/>  Error : <pre>";
            Log::info(" Error :\n" . print_r($testMsg));
            // print_r($testMsg);
            echo "</pre>";
        } else {
            $sendGridEmailMsgDet = json_decode($response, true);
            echo "\n <br/> Send Grid Response reg zak glass : <pre>";
            Log::info(" Send Grid Response reg zak glass :\n" . print_r($sendGridEmailMsgDet));
            // print_r($sendGridEmailMsgDet);
            echo "</pre>";
        }
    }
}
