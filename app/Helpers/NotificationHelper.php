<?php

namespace App\Helpers;

use App\Models\Notification;

class NotificationHelper
{
    public static function send(
        $user,
        $title,
        $message,
        $type='info'
    ){

        Notification::create([

            'user_id'=>$user,

            'title'=>$title,

            'message'=>$message,

            'type'=>$type,

            'is_read'=>false

        ]);

    }
}