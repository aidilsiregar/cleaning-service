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
        Schema::create('payments', function (Blueprint $table) {

            $table->id();

            // Relasi Booking
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            // Nomor Invoice
            $table->string('invoice_number')->unique();

            // Metode Pembayaran
            $table->string('payment_method');

            // Nama Bank
            $table->string('bank_name')->nullable();

            // Nomor Rekening Tujuan
            $table->string('account_number')->nullable();

            // Nama Pemilik Rekening
            $table->string('account_name')->nullable();

            // Nama Pengirim
            $table->string('sender_name')->nullable();

            // Nominal Transfer
            $table->decimal('amount',12,2);

            // Bukti Pembayaran
            $table->string('payment_proof')->nullable();

            // Tanggal Transfer
            $table->timestamp('paid_at')->nullable();

            // Status
            $table->enum('status',[
                'Pending',
                'Waiting Verification',
                'Paid',
                'Rejected',
                'Expired'
            ])->default('Pending');

            // Catatan Admin
            $table->text('note')->nullable();

            // Admin yang memverifikasi
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Waktu verifikasi
            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

            $table->index('invoice_number');
            $table->index('status');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};