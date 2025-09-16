<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';
    protected $fillable = [
        'name', 
        'price', 
        'description', 
        'duration', 
        'difficulty', 
        'image_url', 
        'is_active', 
        'booking_count'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'duration' => 'integer',
        'booking_count' => 'integer',
    ];

    // Scope for active services
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Get formatted price
    public function getFormattedPriceAttribute()
    {
        return '₱' . number_format($this->price, 0);
    }

    // Get formatted duration
    public function getFormattedDurationAttribute()
    {
        return $this->duration . ' min';
    }

    // Relationship with appointments
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'service', 'id');
    }

    // Scope for popular services based on booking count
    public function scopePopular($query, $days = 7)
    {
        return $query->withCount(['appointments' => function ($query) use ($days) {
            $query->where('created_at', '>=', now()->subDays($days));
        }])->orderBy('appointments_count', 'desc');
    }
}
