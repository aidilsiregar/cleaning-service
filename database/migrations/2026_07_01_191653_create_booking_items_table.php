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
        Schema::create('booking_items', function (Blueprint $table) {

            $table->id();

            // Relasi Booking
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            // Relasi Service
            $table->foreignId('service_id')
                ->constrained('services')
                ->cascadeOnDelete();

            // Snapshot nama layanan
            $table->string('service_name');

            // Harga saat dipesan
            $table->decimal('price', 12, 2);

            // Jumlah
            $table->integer('quantity')->default(1);

            // Subtotal
            $table->decimal('subtotal', 12, 2);

            // Catatan khusus
            $table->text('note')->nullable();

            $table->timestamps();

            $table->index('booking_id');
            $table->index('service_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_items');
    }
};