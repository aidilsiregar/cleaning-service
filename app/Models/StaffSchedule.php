<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StaffSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'staff_id',
        'schedule_date',
        'start_time',
        'end_time',
        'status',
        'note'
    ];

    protected $casts = [
        'schedule_date' => 'date',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class,'staff_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}