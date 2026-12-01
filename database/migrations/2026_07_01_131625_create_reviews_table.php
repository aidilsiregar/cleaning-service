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
        Schema::create('reviews', function (Blueprint $table) {

            $table->id();

            // Customer
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Booking
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            // Petugas
            $table->foreignId('staff_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Rating
            $table->unsignedTinyInteger('rating');

            // Judul Review
            $table->string('title')->nullable();

            // Isi Review
            $table->text('review');

            // Foto (Opsional)
            $table->string('image')->nullable();

            // Admin dapat menyembunyikan review
            $table->boolean('status')->default(true);

            // Admin memberi balasan
            $table->text('admin_reply')->nullable();

            $table->timestamp('replied_at')->nullable();

            $table->timestamps();

            // Index
            $table->index('rating');
            $table->index('status');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};