<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';
    
    protected $fillable = [
        'user_id',
        'feedback_for_type',
        'feedback_for_id',
        'type',
        'message',
    ];
}

