<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'birth_date',
        'current_age',
        'predicted_age',
        'gender',
        'blood_type',
        'smoker',
        'alcohol_consumption',
        'exercise_hours_per_week',
        'diet_quality',
        'family_longevity',
        'health_notes',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'birth_date' => 'date',
        'smoker' => 'boolean',
    ];

    public function healthHistories()
    {
        return $this->hasMany(HealthHistory::class);
    }

    public function calculateCurrentAge()
    {
        if ($this->birth_date) {
            $this->current_age = now()->diffInYears($this->birth_date);
            $this->save();
        }
        return $this->current_age;
    }
}