<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientFeedbackDiary extends Model
{
    protected $table = 'b0297_diary';

    protected $fillable = ['location_name', 'closed_flag', 'attachment_ref', 'minutes_spent', 'diary_note', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_at' => 'datetime'];
}
