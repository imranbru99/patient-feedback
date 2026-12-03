<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientFeedbackSupply extends Model
{
    protected $table = 'b0297_supply';

    protected $fillable = ['sku_code', 'last_cost', 'lead_days', 'preferred', 'quality_ok', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
