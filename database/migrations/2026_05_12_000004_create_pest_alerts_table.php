<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pest_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('crop_name');
            $table->string('pest_name');
            $table->string('risk_level');
            $table->text('symptoms');
            $table->text('prevention');
            $table->text('organic_treatment');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pest_alerts');
    }
};
