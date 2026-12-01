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
        Schema::create('services', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->string('slug')->unique();

            $table->string('category');

            $table->decimal('price',12,2);

            $table->decimal('discount_price',12,2)->nullable();

            $table->integer('duration');

            $table->string('unit')->default('Per Kunjungan');

            $table->string('image')->nullable();

            $table->string('icon')->nullable();

            $table->text('description')->nullable();

            $table->boolean('featured')->default(false);

            $table->boolean('status')->default(true);

            $table->string('meta_title')->nullable();

            $table->text('meta_description')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};