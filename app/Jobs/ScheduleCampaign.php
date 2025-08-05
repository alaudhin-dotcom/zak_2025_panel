<?php

namespace App\Jobs;

use App\Models\FormData;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Bus\Batchable;
use App\Services\SmsEmailWhatsappTemplateService;
use App\Services\SmsSenderService;
use App\Services\EmailSenderService;
use App\Services\WhatsAppSenderService;
use Illuminate\Queue\{InteractsWithQueue, SerializesModels};
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Exception;

class ScheduleCampaign implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    protected $user;
    protected $campaign_details;
    protected $otherInputs;


    /**
     * Create a new job instance.
     */
    public function __construct($user, $campaign_details, $otherInputs)
    {
        $this->user = $user;
        $this->campaign_details = $campaign_details;
        $this->otherInputs = $otherInputs;
    }

    /**
     * Execute the job.
     */
    public function handle(SmsEmailWhatsappTemplateService $sms_email_wa_service, SmsSenderService $sms_sender_service, EmailSenderService $email_sender_service, WhatsAppSenderService $whatsapp_sender_service): void
    {
        try {

            // Replace placeholders
            if ($this->otherInputs['campaign_type'] == 1) {
                $smsContent = $sms_email_wa_service->getSmsCampaignTemplate($this->user, $this->campaign_details, $this->otherInputs);
                if ($smsContent) {
                    $sms_sender_service->sendSms($smsContent);
                }
            } else if ($this->otherInputs['campaign_type'] == 2) {
                $emailContent = $sms_email_wa_service->getEmailCampaignTemplate($this->user, $this->campaign_details, $this->otherInputs);
                if ($emailContent) {
                    $email_sender_service->send($emailContent);
                }
            } else if ($this->otherInputs['campaign_type'] == 3) {
                $whatsAppContent = $sms_email_wa_service->getWhatsAppCampaignTemplate($this->user, $this->campaign_details, $this->otherInputs);
                if ($whatsAppContent) {
                    $whatsapp_sender_service->sendWhatsApp($whatsAppContent);
                }
            } else {
                Log::error("Channels not Matched");
            }
        } catch (Exception $e) {
            Log::error("Failed to Schedule Campaign {$this->user->id}: " . $e->getMessage());
            throw $e; // Rethrow so the job is marked as failed
        }
    }
}
