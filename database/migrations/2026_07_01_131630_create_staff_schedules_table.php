<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('staff_schedules', function (Blueprint $table) {

            $table->id();

            // Booking
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            // Petugas
            $table->foreignId('staff_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Tanggal kerja
            $table->date('work_date');

            // Jam mulai
            $table->time('start_time');

            // Jam selesai
            $table->time('end_time');

            // Status jadwal
            $table->enum('status',[
                'Scheduled',
                'On Going',
                'Completed',
                'Cancelled'
            ])->default('Scheduled');

            // Catatan Admin
            $table->text('note')->nullable();

            $table->timestamps();

            // Index
            $table->index('work_date');
            $table->index('status');
            $table->index('staff_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_schedules');
    }
};