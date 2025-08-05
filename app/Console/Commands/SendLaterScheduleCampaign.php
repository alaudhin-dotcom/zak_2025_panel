<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\ScheduleCampaign;
use App\Models\EventMarketingCampaignDetails;
use App\Models\Event;
use App\Models\TimeZone;
use App\Models\FormData;
use Carbon\Carbon;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;

class SendLaterScheduleCampaign extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'campaign:send-later';
    protected $description = 'Send later campaign when their time arrives';


    /**
     * Execute the console command.
     */
    public function handle()
    {
        $nowUtc = Carbon::now('UTC');

        $campaign_details = EventMarketingCampaignDetails::where('status', 1)
            ->where('delivery_schedule_type', 'send_later')
            ->where('delivery_date_time', '<=', $nowUtc)
            ->first();  // make it to get() then only it will collect full rows. for testing purpose i used first() to trigger the scheduler
        if ($campaign_details) {
            Log::info("campaign_details - " . $campaign_details->id);
            $ticket_ids = json_decode($campaign_details->recipient_ticket_ids, true);
            $event_id = $campaign_details->event_id;
            $recipients_value = $campaign_details->receipient_status_type;
            $campaign_type = $campaign_details->type;

            $otherInputs['ticket_ids'] = json_decode($campaign_details->recipient_ticket_ids, true);
            $otherInputs['event_id'] = $campaign_details->event_id;
            $otherInputs['recipients_value'] = $campaign_details->receipient_status_type;
            $otherInputs['campaign_type'] = $campaign_details->type;
            $otherInputs['attach_pass'] = $campaign_details->add_pass_attachment;
            $otherInputs['attach_custom_pass'] = $campaign_details->add_custom_attachment;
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
            $event = Event::where('id', $event_id)->first();
            $time_zone = TimeZone::where('id', $event->timeZone)->first();
            $formDatas = FormData::whereIn('status', $status)->whereIn('ticket_id', $ticket_ids)->where('event_id', $event_id)->get();
            $jobs = [];
            if ($campaign_details->delivery_schedule_type === 'send_later') {
                foreach ($formDatas as $user) {
                    $jobs[] = new ScheduleCampaign($user,  $campaign_details, $otherInputs);
                }
                $batch = Bus::batch($jobs)
                    ->name('Send Later Campaign Scheduled')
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
                    'status' => 2
                );
                EventMarketingCampaignDetails::where('id', $campaign_details->id)->update($update_data);
                $this->info('Campaign scheduled successfully.');

                return Command::SUCCESS;
            }
        } else {
            Log::info("No Send Later jobs");
        }
    }
}
