<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'phone',
        'email',
        'address',
        'logo',
        'favicon',
        'facebook',
        'instagram',
        'youtube',
        'whatsapp',
        'about'
    ];
}