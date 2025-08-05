<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketPermission extends Model
{
    use SoftDeletes;
    protected $fillable = ['event_id', 'ticket_id', 'ticket_type', 'permission'];
}
