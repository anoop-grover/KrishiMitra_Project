<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weather_logs', function (Blueprint $table) {
            $table->id();
            $table->string('district');
            $table->dateTime('logged_at');
            $table->unsignedInteger('rainfall_mm');
            $table->decimal('temperature_c', 4, 1);
            $table->unsignedTinyInteger('humidity');
            $table->decimal('wind_speed', 5, 1);
            $table->string('condition');
            $table->string('source')->default('Manual Entry');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weather_logs');
    }
};
