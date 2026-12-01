<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {

            $table->id();

            $table->foreignId('staff_schedule_id')
                ->constrained('staff_schedules')
                ->cascadeOnDelete();

            $table->foreignId('staff_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('attendance_date');

            $table->timestamp('check_in')->nullable();

            $table->timestamp('check_out')->nullable();

            $table->decimal('check_in_latitude',10,7)->nullable();
            $table->decimal('check_in_longitude',10,7)->nullable();

            $table->decimal('check_out_latitude',10,7)->nullable();
            $table->decimal('check_out_longitude',10,7)->nullable();

            $table->string('selfie')->nullable();

            $table->enum('status',[
                'Present',
                'Late',
                'Leave',
                'Sick',
                'Absent'
            ])->default('Present');

            $table->text('note')->nullable();

            $table->timestamps();

            $table->index('attendance_date');
            $table->index('staff_id');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};