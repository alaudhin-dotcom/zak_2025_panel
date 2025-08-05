<?php

namespace App\Jobs;

use App\Models\FormData;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Bus\Batchable;
use App\Services\SmsEmailWhatsappTemplateService;
use App\Services\SmsSenderService;
use Illuminate\Queue\{InteractsWithQueue, SerializesModels};
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Exception;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    protected $user;

    /**
     * Create a new job instance.
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(SmsEmailWhatsappTemplateService $sms_email_wa_service, SmsSenderService $sms_sender_service): void
    {
        try {
            // Replace placeholders
            $smsContent = $sms_email_wa_service->getSmsTemplate($this->user);
            if ($smsContent) {
                $sms_sender_service->sendSms($smsContent);

                Log::info("Sms sent to user ID {$this->user->id}");
            } else {
                Log::info("Sms didn't sent to user ID {$this->user->id}");
            }
        } catch (Exception $e) {
            Log::error("Failed to send Sms to user ID {$this->user->id}: " . $e->getMessage());
            throw $e; // Rethrow so the job is marked as failed
        }
    }
}
