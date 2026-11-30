<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class mail extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'mails';

    protected $fillable = [
        'type','subject', 'sender', 'receiver', 'body', 'created_at', 'status'
    ];
}
