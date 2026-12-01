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
        Schema::create('bookings', function (Blueprint $table) {

            $table->id();

            // Customer
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Petugas
            $table->foreignId('staff_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Nomor Booking
            $table->string('booking_code')->unique();

            // Data Customer (snapshot)
            $table->string('customer_name');
            $table->string('customer_phone');

            // Jadwal
            $table->date('booking_date');
            $table->time('booking_time');

            // Alamat
            $table->text('address');
            $table->string('city');
            $table->string('province');
            $table->string('postal_code')->nullable();

            // Koordinat (opsional)
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Detail Lokasi
            $table->integer('total_room')->default(1);
            $table->integer('total_bathroom')->default(1);

            // Estimasi Durasi (menit)
            $table->integer('estimated_duration')->default(60);

            // Harga
            $table->decimal('service_price', 12, 2)->default(0);
            $table->decimal('additional_price', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2)->default(0);

            // Pembayaran
            $table->string('payment_method')->nullable();

            $table->enum('payment_status', [
                'Pending',
                'Waiting Verification',
                'Paid',
                'Rejected',
                'Expired'
            ])->default('Pending');

            // Status Booking
            $table->enum('status', [
                'Pending',
                'Confirmed',
                'Staff Assigned',
                'On The Way',
                'Cleaning',
                'Completed',
                'Cancelled'
            ])->default('Pending');

            // Catatan Customer
            $table->text('note')->nullable();

            // Alasan Pembatalan
            $table->text('cancel_reason')->nullable();

            // Waktu Kerja
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            // Status Review
            $table->boolean('reviewed')->default(false);

            // Batas Waktu Pembayaran
            $table->timestamp('expired_at')->nullable();

            $table->timestamps();

            // Index
            $table->index('booking_code');
            $table->index('booking_date');
            $table->index('status');
            $table->index('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};