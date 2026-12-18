<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingNote extends Model
{
    protected $fillable = [
        'event_id',
        'meeting_title',
        'meeting_date',
        'summary',
    ];
}