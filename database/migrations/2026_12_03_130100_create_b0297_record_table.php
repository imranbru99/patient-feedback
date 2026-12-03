<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0297_record', function (Blueprint $table) {
            $table->id();
            $table->string('chart_no');
            $table->string('clinician_name');
            $table->date('follow_up_on')->nullable();
            $table->decimal('fee_amount', 12, 2)->default(0);
            $table->string('priority_band');
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0297_record');
    }
};
