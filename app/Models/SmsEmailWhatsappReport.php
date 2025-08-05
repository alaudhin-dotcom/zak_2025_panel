<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SmsEmailWhatsappReport extends Model
{
    use SoftDeletes;
    protected $fillable = ['form_data_id', 'notification_type', 'channel', 'api', 'message_id', 'message_status', 'from_source', 'to_source', 'info', 'open_count', 'click_count', 'cron_run_times'];
}
