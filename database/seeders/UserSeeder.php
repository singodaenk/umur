<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HealthHistory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
            'birth_date' => '1985-06-15',
            'gender' => 'male',
            'blood_type' => 'O',
            'smoker' => false,
            'alcohol_consumption' => 2,
            'exercise_hours_per_week' => 5,
            'diet_quality' => 'good',
            'family_longevity' => 78,
        ]);

        $user->calculateCurrentAge();

        // Add sample health histories
        HealthHistory::create([
            'user_id' => $user->id,
            'disease_name' => 'Hipertensi',
            'age_when_diagnosed' => 40,
            'severity' => 'medium',
            'is_chronic' => true,
            'treatment' => 'Obat antihipertensi, diet rendah garam',
            'recovery_duration_months' => null,
        ]);

        HealthHistory::create([
            'user_id' => $user->id,
            'disease_name' => 'Diabetes Tipe 2',
            'age_when_diagnosed' => 45,
            'severity' => 'high',
            'is_chronic' => true,
            'treatment' => 'Metformin, diet terkontrol',
            'recovery_duration_months' => null,
        ]);
    }
}