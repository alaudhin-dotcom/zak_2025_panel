<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventMarketingCampaignDetails;
use App\Models\Ticket;
use App\Models\TicketPermission;
use App\Models\TimeZone;
use App\Models\TicketTemplate;
use App\Models\FormData;
use App\Jobs\ScheduleCampaign;
use App\Http\Requests\MarketingCampaignDetails;
use Illuminate\Support\Facades\Storage;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class MarketingController extends Controller
{
    public function index(Request $request)
    {
        $event = Event::findOrFail($request->event_id);
        $event_id = $request->event_id;
        $event_campaigns = EventMarketingCampaignDetails::where('event_id', $event_id)->get();
        $time_zone = TimeZone::where('id', $event->timeZone)->first();
        return view('marketing.list', compact('event_id', 'event_campaigns', 'time_zone'));
    }

    public function CreateCampaign(Request $request)
    {
        $event = Event::findOrFail($request->event_id);
        $event_id = $request->event_id;
        return view('marketing.marketing-create', compact('event_id'));
    }
    public function StoreCampaignDetails(MarketingCampaignDetails $request)
    {
        $marketing_details = new EventMarketingCampaignDetails();
        $marketing_details->event_id = $request->event_id;
        $marketing_details->campaign_name = $request->campaign_name;
        $marketing_details->campaign_description = $request->campaign_description;
        $marketing_details->type = $request->channel_type;
        $marketing_details->status = 1;
        if ($request->channel_type == 1) {
            $marketing_details->sms_sender_id = $request->sender_id;
            $marketing_details->sms_body = $request->marketing_sms_body;
        } else if ($request->channel_type == 2) {
            $marketing_details->from_email = $request->marketing_from_email;
            $marketing_details->from_name = $request->marketing_from_name;
            $marketing_details->cc_email = $request->marketing_cc_email;
            $marketing_details->cc_name = $request->marketing_cc_name;
            $marketing_details->email_subject = $request->marketing_email_subject;
            $marketing_details->calendar_code = $request->add_to_event_code;
            $marketing_details->share_url = $request->share_url;
            $marketing_details->email_body  = $request->marketing_email_body;
            $marketing_details->email_footer = $request->marketing_email_footer;
            $marketing_details->email_custom_attachment_filename = $request->marketing_custom_file_name;
        } else if ($request->channel_type == 3) {
            $marketing_details->whatsapp_body = $request->marketing_whatsapp_body;
        }
        $marketing_details->save();

        if ($request->hasFile('marketing_email_header_banner')) {
            $imageName = 'marketing_email_header_' . time() . '_' . $marketing_details->id . '.' . $request->marketing_email_header_banner->extension();
            $request->marketing_email_header_banner->storeAs('/public/marketing-template/', $imageName);
            $marketing_details->update(['email_header_banner' => $imageName]);
        }
        if ($request->hasFile('marketing_email_footer_image')) {
            $imageName = 'marketing_email_footer_' . time() . '_' . $marketing_details->id . '.' . $request->marketing_email_footer_image->extension();
            $request->marketing_email_footer_image->storeAs('/public/marketing-template/', $imageName);
            $marketing_details->update(['email_footer_image' => $imageName]);
        }
        if ($request->hasFile('marketing_custom_file')) {
            $imageName = 'marketing_custom_attachment_' . time() . '_' . $marketing_details->id . '.' . $request->marketing_custom_file->extension();
            $request->marketing_custom_file->storeAs('/public/marketing-template/', $imageName);
            $marketing_details->update(['email_custom_attachment' => $imageName]);
        }
        if ($marketing_details) {
            return response()->json([
                'status' => 'success',
                'message' => 'Marketing Campaign created successfully!'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create Marketing Campaign.'
            ], 400);
        }
    }
    public function EditCampaign(Request $request)
    {
        $event = Event::findOrFail($request->event_id);
        $event_id = $request->event_id;
        $event_campaign = EventMarketingCampaignDetails::findOrFail($request->marketing_id);
        return view('marketing.marketing-edit', compact('event', 'event_campaign', 'event_id'));
    }
    public function UpdateCampaignDetails(MarketingCampaignDetails $request)
    {
        $data = array();
        $marketing_details = EventMarketingCampaignDetails::find($request->campaign_id);
        $data['campaign_name'] = $request->campaign_name;
        $data['campaign_description'] = $request->campaign_description;
        if ($request->channel_type == 1) {
            $data['sms_sender_id'] = $request->sender_id;
            $data['sms_body'] = $request->marketing_sms_body;
        } else if ($request->channel_type == 2) {
            $data['from_email']  = $request->marketing_from_email;
            $data['from_name'] = $request->marketing_from_name;
            $data['cc_email'] = $request->marketing_cc_email;
            $data['cc_name'] = $request->marketing_cc_name;
            $data['email_subject']  = $request->marketing_email_subject;
            $data['calendar_code']  = $request->add_to_event_code;
            $data['share_url']  = $request->share_url;
            $data['email_body']  = $request->marketing_email_body;
            $data['email_footer']  = $request->marketing_email_footer;
            $data['email_custom_attachment_filename'] = $request->marketing_custom_file_name;
        } else if ($request->channel_type == 3) {
            $data['whatsapp_body'] = $request->marketing_whatsapp_body;
        }
        $marketing_details->update($data);
        if ($request->hasFile('marketing_email_header_banner')) {
            if (@$marketing_details->email_header_banner) {
                Storage::delete('public/marketing-template/' . @$marketing_details->email_header_banner);
            }
            $imageName = 'marketing_email_header_' . time() . '_' . $marketing_details->id . '.' . $request->marketing_email_header_banner->extension();
            $request->marketing_email_header_banner->storeAs('/public/marketing-template/', $imageName);
            $marketing_details->update(['email_header_banner' => $imageName]);
        }
        if ($request->hasFile('marketing_email_footer_image')) {
            if (@$marketing_details->email_footer_image) {
                Storage::delete('public/marketing-template/' . @$marketing_details->email_footer_image);
            }
            $imageName = 'marketing_email_footer_' . time() . '_' . $marketing_details->id . '.' . $request->marketing_email_footer_image->extension();
            $request->marketing_email_footer_image->storeAs('/public/marketing-template/', $imageName);
            $marketing_details->update(['email_footer_image' => $imageName]);
        }
        if ($request->hasFile('marketing_custom_file')) {
            if (@$marketing_details->email_custom_attachment) {
                Storage::delete('public/marketing-template/' . @$marketing_details->email_custom_attachment);
            }
            $imageName = 'marketing_custom_attachment_' . time() . '_' . $marketing_details->id . '.' . $request->marketing_custom_file->extension();
            $request->marketing_custom_file->storeAs('/public/marketing-template/', $imageName);
            $marketing_details->update(['email_custom_attachment' => $imageName]);
        }
        if ($marketing_details) {
            return response()->json([
                'status' => 'success',
                'message' => 'Marketing Campaign Updated successfully!'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create Marketing Campaign.'
            ], 400);
        }
    }
    public function ScheduleCampaign(Request $request)
    {
        $event = Event::findOrFail($request->event_id);
        $event_id = $request->event_id;
        $event_campaign = EventMarketingCampaignDetails::findOrFail($request->marketing_id);
        $tickets = Ticket::where('event_id', $event_id)->get();
        $time_zone = TimeZone::where('id', $event->timeZone)->first();
        return view('marketing.campaign', compact('event', 'event_campaign', 'event_id', 'tickets', 'time_zone'));
    }
    public function previewEmailCounts(Request $request)
    {
        $ticket_ids = $request->ticket_id;
        $event_id = $request->event_id;
        $recipients_value = $request->recipients_value;
        $status = [];
        if ($recipients_value == 'allconfirmedattendees') {
            $status[] = 2;
        } else if ($recipients_value == 'allincompleteattendees') {
            $status[] = 0;
        } else if ($recipients_value == 'allsubmittedattendees') {
            $status[] = 1;
        } else if ($recipients_value == 'allcheckinattendees') {
            $status[] = 5;
        } else if ($recipients_value == 'allcanceledattendees') {
            $status[] = 4;
        } else if ($recipients_value == 'allrejectedattendees') {
            $status[] = 3;
        }
        $formData = FormData::select('id', 'status', 'serial_no', 'email', 'phone')->whereIn('status', $status)->whereIn('ticket_id', $ticket_ids)->where('event_id', $event_id)->get();
        // echo '<pre>';
        // print_r($formData);
        return json_encode($formData);
    }
    public function getTestCampaignData(Request $request)
    {
        $ticket_ids = $request->ticket_id;
        $event_id = $request->event_id;
        $recipients_value = $request->recipients_value;
        $campaign_type = $request->campaign_type;
        // if ($campaign_type == 1 || $campaign_type == 3) {
        //     $type = 'phone';
        // } else if ($campaign_type == 2) {
        //     $type = 'email';
        // }
        $status = [];
        if ($recipients_value == 'allconfirmedattendees') {
            $status[] = 2;
        } else if ($recipients_value == 'allincompleteattendees') {
            $status[] = 0;
        } else if ($recipients_value == 'allsubmittedattendees') {
            $status[] = 1;
        } else if ($recipients_value == 'allcheckinattendees') {
            $status[] = 5;
        } else if ($recipients_value == 'allcanceledattendees') {
            $status[] = 4;
        } else if ($recipients_value == 'allrejectedattendees') {
            $status[] = 3;
        }
        $formData = FormData::select('id', 'email', 'phone')->whereIn('status', $status)->whereIn('ticket_id', $ticket_ids)->where('event_id', $event_id)->get();
        // echo '<pre>';
        // print_r($formData);
        return json_encode($formData);
    }
    public function sendCampaign(Request $request)
    {
        $otherInputs = [];

        $ticket_ids = $request->ticket_id;
        $event_id = $request->event_id;
        $recipients_value = $request->recipients_value;
        $campaign_type = $request->campaign_type;

        $otherInputs['ticket_ids'] = $request->ticket_id;
        $otherInputs['event_id'] = $request->event_id;
        $otherInputs['recipients_value'] = $request->recipients_value;
        $otherInputs['campaign_type'] = $request->campaign_type;
        $otherInputs['attach_pass'] = $request->attach_pass;
        $otherInputs['attach_custom_pass'] = $request->attach_custom_pass;
        $campaign_details = EventMarketingCampaignDetails::where('id', $request->campaign_id)->first();
        // if ($campaign_type == 1 || $campaign_type == 3) {
        //     $type = 'phone';
        // } else if ($campaign_type == 2) {
        //     $type = 'email';
        // }
        $status = [];
        if ($recipients_value == 'allconfirmedattendees') {
            $status[] = 2;
        } else if ($recipients_value == 'allincompleteattendees') {
            $status[] = 0;
        } else if ($recipients_value == 'allsubmittedattendees') {
            $status[] = 1;
        } else if ($recipients_value == 'allcheckinattendees') {
            $status[] = 5;
        } else if ($recipients_value == 'allcanceledattendees') {
            $status[] = 4;
        } else if ($recipients_value == 'allrejectedattendees') {
            $status[] = 3;
        }
        $event = Event::where('id', $request->event_id)->first();
        $time_zone = TimeZone::where('id', $event->timeZone)->first();
        $formDatas = FormData::whereIn('status', $status)->whereIn('ticket_id', $ticket_ids)->where('event_id', $event_id)->get();
        $jobs = [];
        if ($request->select_duration === 'send_now') {
            foreach ($formDatas as $user) {
                $jobs[] = new ScheduleCampaign($user,  $campaign_details, $otherInputs);
            }
            $batch = Bus::batch($jobs)
                ->name('Campaign Scheduling')
                ->then(function ($batch) {
                    Log::info("Batch {$batch->id} completed successfully.");
                })
                ->catch(function ($batch, $e) {
                    Log::error("Batch {$batch->id} failed: " . $e->getMessage());
                })
                ->finally(function ($batch) {
                    Log::info("Batch {$batch->id} finished (success or failure).");
                })
                ->dispatch();
            $update_data = array(
                'recipient_ticket_ids' => json_encode($ticket_ids),
                'receipient_status_type' => $recipients_value,
                'delivery_schedule_type' => $request->select_duration,
                'status' => 2,
                'add_pass_attachment' => $request->attach_pass,
                'add_custom_attachment' => $request->attach_custom_pass,
                'delivery_date_time' => Carbon::now()
            );
            EventMarketingCampaignDetails::where('id', $campaign_details->id)->update($update_data);
            return response()->json([
                'status' => 'success',
                'message' => 'Campaign Scheduled successfully!'
            ]);
        } else if ($request->select_duration === 'send_later') {
            $converted_time = convertToUTC($request->send_later_date_time, $time_zone->label);
            $update_data = array(
                'recipient_ticket_ids' => json_encode($ticket_ids),
                'receipient_status_type' => $recipients_value,
                'delivery_schedule_type' => $request->select_duration,
                'delivery_date_time' => $converted_time,
                'add_pass_attachment' => $request->attach_pass,
                'add_custom_attachment' => $request->attach_custom_pass,
            );
            EventMarketingCampaignDetails::where('id', $campaign_details->id)->update($update_data);
            return response()->json([
                'status' => 'success',
                'message' => 'Send Later Campaign Scheduled successfully!'
            ]);
        }
    }
    public function sendTestCampaign(Request $request)
    {
        $otherInputs = [];

        $ticket_ids = $request->ticket_id;
        $user_id = $request->ids;
        $event_id = $request->event_id;
        $recipients_value = $request->recipients_value;
        $campaign_type = $request->campaign_type;

        $otherInputs['ticket_ids'] = $request->ticket_id;
        $otherInputs['event_id'] = $request->event_id;
        $otherInputs['recipients_value'] = $request->recipients_value;
        $otherInputs['campaign_type'] = $request->campaign_type;
        $otherInputs['attach_pass'] = $request->attach_pass;
        $otherInputs['attach_custom_pass'] = $request->attach_custom_pass;
        $campaign_details = EventMarketingCampaignDetails::where('id', $request->campaign_id)->first();
        // if ($campaign_type == 1 || $campaign_type == 3) {
        //     $type = 'phone';
        // } else if ($campaign_type == 2) {
        //     $type = 'email';
        // }
        $status = [];
        if ($recipients_value == 'allconfirmedattendees') {
            $status[] = 2;
        } else if ($recipients_value == 'allincompleteattendees') {
            $status[] = 0;
        } else if ($recipients_value == 'allsubmittedattendees') {
            $status[] = 1;
        } else if ($recipients_value == 'allcheckinattendees') {
            $status[] = 5;
        } else if ($recipients_value == 'allcanceledattendees') {
            $status[] = 4;
        } else if ($recipients_value == 'allrejectedattendees') {
            $status[] = 3;
        }
        $formDatas = FormData::whereIn('status', $status)->whereIn('ticket_id', $ticket_ids)->whereIn('id', $user_id)->where('event_id', $event_id)->get();
        $jobs = [];
        if ($formDatas) {
            foreach ($formDatas as $user) {
                $jobs[] = new ScheduleCampaign($user,  $campaign_details, $otherInputs);
            }
            $batch = Bus::batch($jobs)
                ->name('Test Campaign Scheduling')
                ->then(function ($batch) {
                    Log::info("Batch {$batch->id} completed successfully.");
                })
                ->catch(function ($batch, $e) {
                    Log::error("Batch {$batch->id} failed: " . $e->getMessage());
                })
                ->finally(function ($batch) {
                    Log::info("Batch {$batch->id} finished (success or failure).");
                })
                ->dispatch();
            return response()->json([
                'status' => 'success',
                'message' => 'Test Campaign Sent successfully!'
            ]);
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => 'Failed to send Test Campaign!'
            ]);
        }
    }
    public function PreviewMarketingEmailTemplate(Request $request)
    {
        $campaign_template = '';
        $emailText = '';
        $headerText = '';
        $footerText = '';
        $headerImage = '';
        $footerImage = '';
        $calendar_code = '';
        $share_url = '';
        $headerImageS = '';
        $footerImageS = '';
        $campaign_template = EventMarketingCampaignDetails::where('id', $request->campaign_id)->where('event_id', $request->event_id)->select('email_header_banner', 'email_footer_image', 'email_subject', 'email_body', 'email_footer')->first();
        $emailText = $campaign_template->email_body;
        $footerText = $campaign_template->email_footer;
        $headerImage = $campaign_template->email_header_banner;
        $footerImage = $campaign_template->email_footer_image;
        $headerImageS = asset('storage/marketing-template/' . $headerImage);
        $footerImageS = asset('storage/marketing-template/' . $footerImage);

        // $campaign_template = $campaign_template;
        if ($campaign_template) {
            return view('ticket/email_template', compact('emailText', 'footerText', 'headerImage', 'footerImage', 'headerImageS', 'footerImageS'));
        } else {
            echo 'no data found';
        }
    }
}
