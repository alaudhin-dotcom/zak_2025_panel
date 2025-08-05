<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use SoftDeletes;
    protected $fillable = ['event_id', 'status', 'ticket_name', 'form_template_id', 'ticket_category', 'ticket_type', 'sms_sender_id', 'from_email', 'from_name', 'cc_email', 'cc_name', 'start_datetime', 'end_datetime', 'timezone'];
}
