<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('farmer_name');
            $table->string('village');
            $table->string('district');
            $table->string('state');
            $table->string('phone', 15);
            $table->decimal('land_area', 8, 2);
            $table->string('soil_type');
            $table->string('irrigation_source');
            $table->string('preferred_season');
            $table->string('soil_report_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmer_profiles');
    }
};
