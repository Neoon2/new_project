<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Therapist extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'title',
        'role',
        'specialties',
        'experience',
        'branch',
        'status',
        'phone',
        'email',
        'bio',
        'image_url',
        'is_active'
    ];

    protected $casts = [
        'specialties' => 'array',
        'is_active' => 'boolean',
        'experience' => 'integer'
    ];

    // Scope for active therapists
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Get full name
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // Get initials
    public function getInitialsAttribute()
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }

    // Get specialties as comma-separated string
    public function getSpecialtiesStringAttribute()
    {
        return is_array($this->specialties) ? implode(', ', $this->specialties) : '';
    }
}
