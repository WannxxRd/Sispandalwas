<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boat_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('boat_name');
            $table->string('operator_name');
            $table->unsignedSmallInteger('current_passengers')->default(0);
            $table->timestamps();
        });

        Schema::create('landbase_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('homestay_name');
            $table->string('operator_name');
            $table->unsignedSmallInteger('max_guests')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landbase_profiles');
        Schema::dropIfExists('boat_profiles');
    }
};
