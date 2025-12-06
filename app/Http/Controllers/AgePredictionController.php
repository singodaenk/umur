<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\HealthHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgePredictionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $predictedAge = $user->predicted_age ?? $this->predictAge($user);
        
        return view('prediction.index', compact('user', 'predictedAge'));
    }

    public function predictAge(User $user)
    {
        // Base age prediction (average life expectancy for Indonesia)
        $baseAge = $user->gender === 'female' ? 77 : 72;
        
        // Calculate current age
        $currentAge = $user->calculateCurrentAge();
        
        // Lifestyle factors
        $lifestyleScore = 0;
        
        // Smoking impact
        if ($user->smoker) {
            $lifestyleScore -= 10;
        }
        
        // Alcohol impact
        if ($user->alcohol_consumption > 14) {
            $lifestyleScore -= 5;
        } elseif ($user->alcohol_consumption < 7) {
            $lifestyleScore += 2;
        }
        
        // Exercise impact
        $lifestyleScore += min($user->exercise_hours_per_week / 2, 10);
        
        // Diet impact
        $dietScores = [
            'poor' => -5,
            'average' => 0,
            'good' => 5,
            'excellent' => 10
        ];
        $lifestyleScore += $dietScores[$user->diet_quality] ?? 0;
        
        // Family history impact
        if ($user->family_longevity) {
            $familyImpact = ($user->family_longevity - $baseAge) * 0.3;
            $lifestyleScore += $familyImpact;
        }
        
        // Health history impact
        $healthImpact = 0;
        foreach ($user->healthHistories as $history) {
            $healthImpact += $history->getDiseaseImpact();
        }
        
        // Calculate final predicted age
        $predictedAge = $baseAge + $lifestyleScore + $healthImpact;
        
        // Ensure realistic age range
        $predictedAge = max($currentAge + 5, min($predictedAge, 120));
        
        // Save prediction
        $user->predicted_age = round($predictedAge);
        $user->save();
        
        return $user->predicted_age;
    }

    public function updateHealthProfile(Request $request)
    {
        $validated = $request->validate([
            'birth_date' => 'required|date',
            'gender' => 'required|in:male,female',
            'blood_type' => 'nullable|in:A,B,AB,O',
            'smoker' => 'boolean',
            'alcohol_consumption' => 'integer|min:0',
            'exercise_hours_per_week' => 'integer|min:0|max:168',
            'diet_quality' => 'required|in:poor,average,good,excellent',
            'family_longevity' => 'nullable|integer|min:40|max:120',
            'health_notes' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $user->update($validated);
        $user->calculateCurrentAge();
        $this->predictAge($user);

        return redirect()->route('prediction.index')
            ->with('success', 'Profil kesehatan berhasil diperbarui dan prediksi umur dihitung ulang.');
    }

    public function getRecommendations(User $user)
    {
        $recommendations = [];
        $predictedAge = $user->predicted_age;
        $currentAge = $user->current_age;
        
        // Smoking recommendation
        if ($user->smoker) {
            $recommendations[] = [
                'category' => 'Gaya Hidup',
                'title' => 'Berhenti Merokok',
                'description' => 'Berhenti merokok dapat meningkatkan harapan hidup hingga 10 tahun.',
                'impact' => '+10 tahun'
            ];
        }
        
        // Exercise recommendation
        if ($user->exercise_hours_per_week < 3) {
            $recommendations[] = [
                'category' => 'Olahraga',
                'title' => 'Tingkatkan Aktivitas Fisik',
                'description' => 'Olahraga 30 menit sehari, 5 hari seminggu dapat meningkatkan harapan hidup 3-5 tahun.',
                'impact' => '+3-5 tahun'
            ];
        }
        
        // Diet recommendation
        if ($user->diet_quality === 'poor' || $user->diet_quality === 'average') {
            $recommendations[] = [
                'category' => 'Nutrisi',
                'title' => 'Perbaiki Pola Makan',
                'description' => 'Diet seimbang dengan buah, sayur, dan protein dapat meningkatkan harapan hidup 5-7 tahun.',
                'impact' => '+5-7 tahun'
            ];
        }
        
        // Health history recommendations
        $chronicDiseases = $user->healthHistories()->where('is_chronic', true)->count();
        if ($chronicDiseases > 0) {
            $recommendations[] = [
                'category' => 'Manajemen Penyakit',
                'title' => 'Kontrol Penyakit Kronis',
                'description' => 'Manajemen penyakit kronis yang baik dapat meningkatkan kualitas hidup dan harapan hidup.',
                'impact' => '+2-4 tahun'
            ];
        }
        
        return $recommendations;
    }
}