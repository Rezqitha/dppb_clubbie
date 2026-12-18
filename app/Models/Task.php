<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'event_id',
        'title',
        'assignee_name',
        'due_date',
        'status',
    ];
}