<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientFeedbackCrew extends Model
{
    protected $table = 'b0297_crew';

    protected $fillable = ['emergency_name', 'language_name', 'shift_name', 'hourly_rate', 'active_crew', 'overtime_ok'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
