<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorAvailability extends Model
{
    use HasFactory;

    protected $table = 'doctor_availability';

    protected $fillable = [
        'doctor_id',
        'date',
        'start_time',
        'end_time',
        'is_available',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'is_available' => 'boolean',
    ];

    // Relationships
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // Helper methods
    public function isAvailable(): bool
    {
        return $this->is_available;
    }

    public function markAsAvailable()
    {
        $this->is_available = true;
        $this->save();
    }

    public function markAsUnavailable()
    {
        $this->is_available = false;
        $this->save();
    }
}
