<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientFeedbackParty extends Model
{
    protected $table = 'b0297_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'open_balance', 'sequence_no'];

    protected $casts = ['balance_due' => 'decimal:2', 'open_balance' => 'decimal:2'];
}
