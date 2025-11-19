<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wifi extends Model
{
    protected $table = 'wifi';

    protected $fillable = [
        'network_name',
        'network_password',
        'ip_address',
        'signal_strength',
        'network_status',
    ];
}
