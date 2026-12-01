<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $fillable=[

        'name',
        'slug',
        'category',
        'price',
        'discount_price',
        'duration',
        'unit',
        'image',
        'icon',
        'description',
        'featured',
        'status',
        'meta_title',
        'meta_description'

    ];

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }

}