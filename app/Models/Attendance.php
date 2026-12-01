<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_schedule_id',
        'staff_id',
        'attendance_date',
        'check_in',
        'check_out',
        'check_in_latitude',
        'check_in_longitude',
        'check_out_latitude',
        'check_out_longitude',
        'selfie',
        'status',
        'note'
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'check_in' => 'datetime',
        'check_out' => 'datetime',
    ];

    public function schedule()
    {
        return $this->belongsTo(StaffSchedule::class,'staff_schedule_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class,'staff_id');
    }
}