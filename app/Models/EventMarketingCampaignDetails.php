<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventMarketingCampaignDetails extends Model
{
    use SoftDeletes;
    protected $fillable = ['event_id', 'campaign_name', 'campaign_description', 'type', 'recipient_ticket_ids', 'receipient_status_type', 'delivery_schedule_type', 'delivery_date_time', 'status', 'sms_sender_id', 'sms_body', 'from_email', 'from_name', 'cc_email', 'cc_name', 'email_header_banner', 'email_footer_image', 'email_subject', 'calendar_code', 'share_url', 'email_body', 'email_footer', 'add_pass_attachment', 'add_custom_attachment', 'email_custom_attachment_filename', 'email_custom_attachment', 'whatsapp_body'];
}
