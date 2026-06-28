<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
protected $fillable = [
    'ticket_number',
    'customer_name',
    'phone',
    'device_name',
    'problem',
    'cost',
    'status',
    'receive_date',
];
}