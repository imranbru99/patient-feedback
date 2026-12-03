<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientFeedbackCash extends Model
{
    protected $table = 'b0297_cash';

    protected $fillable = ['reference_code', 'approved_flag', 'issued_on', 'due_on', 'paid_amount', 'method_name'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
