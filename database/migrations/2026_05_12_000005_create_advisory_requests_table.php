<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advisory_requests', function (Blueprint $table) {
            $table->id();
            $table->string('farmer_name');
            $table->string('district');
            $table->string('soil_type');
            $table->string('season');
            $table->unsignedInteger('rainfall_mm');
            $table->decimal('temperature_c', 4, 1);
            $table->decimal('land_area', 8, 2);
            $table->json('recommendation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advisory_requests');
    }
};
