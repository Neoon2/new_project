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
        'service',
        'branch',
        'therapist',
        'status',
        'review_rating',
        'review_text',
        'reviewed_at',
    ];
    public function service()
    {
        return $this->belongsTo(Service::class, 'service', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function therapist()
    {
        return $this->belongsTo(Therapist::class, 'therapist', 'id');
    }
}
