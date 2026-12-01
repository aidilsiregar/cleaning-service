<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [

        'name',
        'email',
        'phone',
        'address',
        'birth_date',
        'gender',
        'avatar',
        'role',
        'status',
        'password'

    ];

    protected $hidden = [

        'password',
        'remember_token'

    ];

    protected function casts(): array
    {
        return [

            'password' => 'hashed',
            'email_verified_at' => 'datetime'

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | CUSTOMER
    |--------------------------------------------------------------------------
    */

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class)
                    ->latest();
    }

    /*
    |--------------------------------------------------------------------------
    | STAFF
    |--------------------------------------------------------------------------
    */

    public function schedules()
    {
        return $this->hasMany(StaffSchedule::class,'staff_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class,'staff_id');
    }

    /*
    |--------------------------------------------------------------------------
    | BLOG
    |--------------------------------------------------------------------------
    */

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

}