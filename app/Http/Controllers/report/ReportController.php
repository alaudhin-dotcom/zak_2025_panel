<?php

namespace App\Http\Controllers\report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Jobs\StatusCallBackUpdateEmail;
use App\Jobs\StatusCallBackUpdateSms;
use App\Models\SmsEmailWhatsappReport;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function getSendGridEmailDeliveryReport()
    {
        $testMsg = [];
        $emailApiDetails = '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';
        $accessKey = isset($emailApiDetails) ? $emailApiDetails : '';
        if ($accessKey != '') {
            $sendgridEmailStatusUpdateCronRunTime = 5;
            $sendgridEmailDet = SmsEmailWhatsappReport::select('id', 'message_id', 'message_status', 'from_source', 'to_source')->where('channel', 2)->where('api', 'sendgrid')->where('to_source', '!=', '')->where('cron_run_times', '<', $sendgridEmailStatusUpdateCronRunTime)->whereRaw('(( lower(message_status) = "accepted" || lower(message_status) = "processing") and lower(message_status) != "delivered" and lower(message_status) != "not_delivered")')->limit(10)->orderBy('id', 'DESC')->get();
            $sendGridEmailStatusArr = [];
            $jobSubmittedCount = 0;
            $cronExeUpArr = [];
            if ($sendgridEmailDet) {
                foreach ($sendgridEmailDet as $k => $sendgridEmailRow) {
                    StatusCallBackUpdateEmail::dispatch($sendgridEmailRow, $accessKey);
                    $cronExeUpArr[] = $sendgridEmailRow->message_id;
                    $jobSubmittedCount++;
                }
                $testMsg['Send_Grid_Staus_Update_Time'] = date('Y-m-dTH:i:s');
                $testMsg['Send_Grid_Staus_Update_Count'] = count($cronExeUpArr) . " Send grid Status Updated using cron job link by post the " . $jobSubmittedCount . " queue jobs.";
                $testMsg['Send_Grid_Staus_Update_Cronjob_Link'] = route('getSendGridEmailDeliveryReport');
                if (count($cronExeUpArr) > 0) {
                    $cronExeUpArrList = implode(",", $cronExeUpArr);
                    $msgIdStr = '';
                    foreach ($cronExeUpArr as $uk => $cronExeUpArr) {
                        $msgIdStr .= $msgIdStr != '' ? ',' : '';
                        $msgIdStr .= "'" . $cronExeUpArr . "'";
                    }
                    DB::insert("Update sms_email_whatsapp_reports SET cron_run_times = cron_run_times+1  where message_id in (" . $msgIdStr . ")");
                    $testMsg['Send_Grid_Staus_Update_message_ids'] = $cronExeUpArrList;
                }
                echo "<pre>";
                print_r($testMsg);
                echo "</pre>";
            }
        }
    }
    public function getSendGridEmailDeliveryReportFor_Accepted()
    {
        $testMsg = [];
        $emailApiDetails = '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';
        $accessKey = isset($emailApiDetails) ? $emailApiDetails : '';
        if ($accessKey != '') {
            $sendgridEmailStatusUpdateCronRunTime = 5;
            $sendgridEmailDet = SmsEmailWhatsappReport::select('id', 'message_id', 'message_status', 'from_source', 'to_source')->where('channel', 2)->where('api', 'sendgrid')->where('to_source', '!=', '')->where('cron_run_times', '<', $sendgridEmailStatusUpdateCronRunTime)->where('message_status', 'Accepted')->limit(10)->orderBy('id', 'DESC')->get();
            $sendGridEmailStatusArr = [];
            $jobSubmittedCount = 0;
            $cronExeUpArr = [];
            if ($sendgridEmailDet) {
                foreach ($sendgridEmailDet as $k => $sendgridEmailRow) {
                    StatusCallBackUpdateEmail::dispatch($sendgridEmailRow, $accessKey);
                    $cronExeUpArr[] = $sendgridEmailRow->message_id;
                    $jobSubmittedCount++;
                }
                $testMsg['Send_Grid_Staus_Update_Time'] = date('Y-m-dTH:i:s');
                $testMsg['Send_Grid_Staus_Update_Count'] = count($cronExeUpArr) . " Send grid Status Updated using cron job link by post the " . $jobSubmittedCount . " queue jobs.";
                $testMsg['Send_Grid_Staus_Update_Cronjob_Link'] = route('getSendGridEmailDeliveryReport');
                if (count($cronExeUpArr) > 0) {
                    $cronExeUpArrList = implode(",", $cronExeUpArr);
                    $msgIdStr = '';
                    foreach ($cronExeUpArr as $uk => $cronExeUpArr) {
                        $msgIdStr .= $msgIdStr != '' ? ',' : '';
                        $msgIdStr .= "'" . $cronExeUpArr . "'";
                    }
                    DB::insert("Update sms_email_whatsapp_reports SET cron_run_times = cron_run_times+1  where message_id in (" . $msgIdStr . ")");
                    $testMsg['Send_Grid_Staus_Update_message_ids'] = $cronExeUpArrList;
                }
                echo "<pre>";
                print_r($testMsg);
                echo "</pre>";
            }
        }
    }
    public function getSendGridEmailDeliveryReportFor_delivered()
    {
        $testMsg = [];
        $emailApiDetails = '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';
        $accessKey = isset($emailApiDetails) ? $emailApiDetails : '';
        if ($accessKey != '') {
            $sendgridEmailStatusUpdateCronRunTime = 10;
            $sendgridEmailDet = SmsEmailWhatsappReport::select('id', 'message_id', 'message_status', 'from_source', 'to_source')->where('channel', 2)->where('api', 'sendgrid')->where('to_source', '!=', '')->where('open_count', 0)->where('cron_run_times', '<', $sendgridEmailStatusUpdateCronRunTime)->whereRaw('(lower(message_status) = "delivered")')->limit(10)->orderBy('id', 'DESC')->get();
            $sendGridEmailStatusArr = [];
            $jobSubmittedCount = 0;
            $cronExeUpArr = [];
            if ($sendgridEmailDet) {
                foreach ($sendgridEmailDet as $k => $sendgridEmailRow) {
                    StatusCallBackUpdateEmail::dispatch($sendgridEmailRow, $accessKey);
                    $cronExeUpArr[] = $sendgridEmailRow->message_id;
                    $jobSubmittedCount++;
                }
                $testMsg['Send_Grid_Staus_Update_Time'] = date('Y-m-dTH:i:s');
                $testMsg['Send_Grid_Staus_Update_Count'] = count($cronExeUpArr) . " Send grid Status Updated using cron job link by post the " . $jobSubmittedCount . " queue jobs.";
                $testMsg['Send_Grid_Staus_Update_Cronjob_Link'] = route('getSendGridEmailDeliveryReport');
                if (count($cronExeUpArr) > 0) {
                    $cronExeUpArrList = implode(",", $cronExeUpArr);
                    $msgIdStr = '';
                    foreach ($cronExeUpArr as $uk => $cronExeUpArr) {
                        $msgIdStr .= $msgIdStr != '' ? ',' : '';
                        $msgIdStr .= "'" . $cronExeUpArr . "'";
                    }
                    DB::insert("Update sms_email_whatsapp_reports SET cron_run_times = cron_run_times+1  where message_id in (" . $msgIdStr . ")");
                    $testMsg['Send_Grid_Staus_Update_message_ids'] = $cronExeUpArrList;
                }
                echo "<pre>";
                print_r($testMsg);
                echo "</pre>";
            }
        }
    }
    public function getNettyfishSMSDeliveryReport()
    {
        $testMsg = [];
        $apiKey = 'cc2be142-6e93-449d-8e22-1f48139d814f';
        $apiSecret = 'ac1a77a1-9f03-4b5e-b758-c9e031066cbd';
        if ($apiKey != '') {
            $sendgridEmailStatusUpdateCronRunTime = 5;
            $nettyfishSMSDet = SmsEmailWhatsappReport::select('id', 'message_id', 'message_status')->where('channel', 1)->where('api', 'nettyfish')->where('cron_run_times', '<', $sendgridEmailStatusUpdateCronRunTime)->whereRaw('(( lower(message_status) = "success" || lower(message_status) = "processing") and lower(message_status) != "delivered")')->orderBy('id', 'DESC')->get();
            $sendGridEmailStatusArr = [];
            $jobSubmittedCount = 0;
            $cronExeUpArr = [];
            foreach ($nettyfishSMSDet as $k => $nettyfishSMSRow) {
                StatusCallBackUpdateSms::dispatch($nettyfishSMSRow, $apiKey, $apiSecret);
                $cronExeUpArr[] = $nettyfishSMSRow->message_id;
                $jobSubmittedCount++;
            }
            $testMsg['Nettyfish_Staus_Update_Time'] = date('Y-m-dTH:i:s');
            $testMsg['Nettyfish_Staus_Update_Count'] = count($cronExeUpArr) . " Nettyfish SMS Status Updated using cron job link by post the " . $jobSubmittedCount . " queue jobs.";
            $testMsg['Nettyfish_Staus_Update_Cronjob_Link'] = route('getNettyfishSMSDeliveryReport');
            if (count($cronExeUpArr) > 0) {
                $cronExeUpArrList = implode(",", $cronExeUpArr);
                $msgIdStr = '';
                foreach ($cronExeUpArr as $uk => $cronExeUpArr) {
                    $msgIdStr .= $msgIdStr != '' ? ',' : '';
                    $msgIdStr .= "'" . $cronExeUpArr . "'";
                }
                DB::insert("Update sms_email_whatsapp_reports SET cron_run_times = cron_run_times+1  where message_id in (" . $msgIdStr . ")");
                $testMsg['Nettyfish_Staus_Update_message_ids'] = $cronExeUpArrList;
            }
            echo "<pre>";
            print_r($testMsg);
            echo "</pre>";
        }
    }
}
