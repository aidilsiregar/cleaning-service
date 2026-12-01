<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BookingHistory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [

        'user_id',
        'service_id',
        'staff_id',

        'booking_code',

        'customer_name',
        'customer_phone',

        'booking_date',
        'booking_time',

        'address',
        'city',
        'province',
        'postal_code',

        'latitude',
        'longitude',

        'total_room',
        'total_bathroom',
        'estimated_duration',

        'service_price',
        'additional_price',
        'discount',
        'total_price',

        'payment_method',
        'payment_status',

        'status',

        'note',

        'cancel_reason',

        'started_at',
        'finished_at',

        'before_photo',
        'after_photo',
        'staff_note',

        'reviewed',

        'expired_at'
    ];

    protected $casts = [

        'booking_date' => 'date',

        'started_at' => 'datetime',

        'finished_at' => 'datetime',

        'expired_at' => 'datetime',

        'reviewed' => 'boolean'

    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function customer()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class,'staff_id');
    }

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function schedule()
    {
        return $this->hasOne(StaffSchedule::class);
    }

    public function histories()
    {
        return $this->hasMany(BookingHistory::class)->latest();
    }
}