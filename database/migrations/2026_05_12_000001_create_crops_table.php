<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crops', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('season');
            $table->string('soil_type');
            $table->unsignedInteger('min_rainfall');
            $table->unsignedInteger('max_rainfall');
            $table->decimal('min_temperature', 4, 1);
            $table->decimal('max_temperature', 4, 1);
            $table->string('water_need');
            $table->text('description')->nullable();
            $table->decimal('expected_yield', 8, 2)->default(0);
            $table->string('sowing_month')->nullable();
            $table->string('harvest_month')->nullable();
            $table->string('image_path')->nullable();
            $table->text('sustainability_tip');
            $table->text('precautions');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crops');
    }
};
