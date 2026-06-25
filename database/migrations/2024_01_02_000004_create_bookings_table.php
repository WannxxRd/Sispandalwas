<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('area_id')->constrained();
            $table->string('booking_number')->unique();
            $table->date('entry_date');
            $table->dateTime('entry_at');
            $table->dateTime('exit_at');
            $table->unsignedSmallInteger('passenger_count');
            $table->string('pin_document_path');
            $table->string('pemkab_document_path');
            $table->enum('status', ['draft', 'pending', 'confirmed', 'cancelled', 'completed'])->default('confirmed');
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            $table->index(['entry_date', 'status']);
        });

        Schema::create('booking_clusters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cluster_id')->constrained();
            $table->unique('booking_id');
        });

        Schema::create('booking_dive_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dive_spot_session_id')->constrained();
            $table->date('session_date');
            $table->unsignedTinyInteger('total_divers');
            $table->timestamps();

            $table->index(['dive_spot_session_id', 'session_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_dive_sessions');
        Schema::dropIfExists('booking_clusters');
        Schema::dropIfExists('bookings');
    }
};
