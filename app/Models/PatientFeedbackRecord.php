<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientFeedbackRecord extends Model
{
    protected $table = 'b0297_record';

    protected $fillable = ['chart_no', 'clinician_name', 'follow_up_on', 'fee_amount', 'priority_band', 'renewal_on'];

    protected $casts = ['follow_up_on' => 'date', 'fee_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
