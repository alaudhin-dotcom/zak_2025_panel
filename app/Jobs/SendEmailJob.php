<?php

namespace App\Jobs;

use App\Models\FormData;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Bus\Batchable;
use App\Services\SmsEmailWhatsappTemplateService;
use App\Services\EmailSenderService;
use Illuminate\Queue\{InteractsWithQueue, SerializesModels};
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Exception;


class SendEmailJob implements ShouldQueue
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
    public function handle(SmsEmailWhatsappTemplateService $sms_email_wa_service, EmailSenderService $email_sender_service): void
    {
        try {

            // Replace placeholders
            $emailContent = $sms_email_wa_service->getEmailTemplate($this->user);
            if ($emailContent) {
                $email_sender_service->send($emailContent);

                Log::info("Email sent to user ID {$this->user->id}");
            } else {
                Log::info("Email didn't sent to user ID {$this->user->id}");
            }
        } catch (Exception $e) {
            Log::error("Failed to send email to user ID {$this->user->id}: " . $e->getMessage());
            throw $e; // Rethrow so the job is marked as failed
        }
    }
}
