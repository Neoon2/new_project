<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $table = 'appointments';

    protected $fillable = [
        'date',
        'name',
        'user_id',
        'time',
        'contact_number',
        'home_address',
        'type',
        'hotel_address',
        'landmark',
        'pax',
        'hours',
        'branch',
        'therapist',
        'status',
    ];
}
