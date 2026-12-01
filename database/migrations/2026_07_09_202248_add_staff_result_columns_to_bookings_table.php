<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->string('before_photo')->nullable()->after('finished_at');

            $table->string('after_photo')->nullable()->after('before_photo');

            $table->text('staff_note')->nullable()->after('after_photo');

        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->dropColumn([
                'before_photo',
                'after_photo',
                'staff_note'
            ]);

        });
    }
};