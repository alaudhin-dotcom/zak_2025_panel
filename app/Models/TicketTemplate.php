<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketTemplate extends Model
{
    use SoftDeletes;
    protected $fillable = ['event_id', 'ticket_id', 'ack_sms_content', 'ack_email_header_banner', 'ack_email_footer_image', 'ack_subject', 'ack_email_body', 'ack_email_footer', 'ack_whatsapp_content', 'con_sms_content', 'con_email_header_banner', 'con_email_footer_image', 'con_subject', 'calendar_code', 'share_url', 'con_email_body', 'con_email_footer',  'con_whatsapp_content', 'reg_sms_content', 'reg_email_header_banner', 'reg_email_footer_image', 'reg_subject', 'reg_email_body', 'reg_email_footer', 'reg_whatsapp_content', 'pass_1_header_image', 'pass_1_footer_image', 'pass_1_file_name'];
}
