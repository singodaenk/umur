<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'disease_name',
        'age_when_diagnosed',
        'severity',
        'is_chronic',
        'treatment',
        'recovery_duration_months',
    ];

    protected $casts = [
        'is_chronic' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getDiseaseImpact()
    {
        $impact = 0;
        
        switch ($this->severity) {
            case 'low':
                $impact = -1;
                break;
            case 'medium':
                $impact = -3;
                break;
            case 'high':
                $impact = -7;
                break;
        }

        if ($this->is_chronic) {
            $impact *= 1.5;
        }

        return $impact;
    }
}