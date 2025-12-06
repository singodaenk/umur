<?php

namespace App\Http\Controllers;

use App\Models\HealthHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HealthHistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $healthHistories = $user->healthHistories()->orderBy('age_when_diagnosed', 'desc')->get();
        
        return view('health-history.index', compact('healthHistories'));
    }

    public function create()
    {
        return view('health-history.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'disease_name' => 'required|string|max:255',
            'age_when_diagnosed' => 'required|integer|min:0|max:120',
            'severity' => 'required|in:low,medium,high',
            'is_chronic' => 'boolean',
            'treatment' => 'nullable|string|max:1000',
            'recovery_duration_months' => 'nullable|integer|min:0',
        ]);

        $validated['user_id'] = Auth::id();
        
        HealthHistory::create($validated);
        
        // Recalculate age prediction
        $user = Auth::user();
        app(AgePredictionController::class)->predictAge($user);
        
        return redirect()->route('health-history.index')
            ->with('success', 'Riwayat penyakit berhasil ditambahkan.');
    }

    public function edit(HealthHistory $healthHistory)
    {
        $this->authorize('update', $healthHistory);
        
        return view('health-history.edit', compact('healthHistory'));
    }

    public function update(Request $request, HealthHistory $healthHistory)
    {
        $this->authorize('update', $healthHistory);
        
        $validated = $request->validate([
            'disease_name' => 'required|string|max:255',
            'age_when_diagnosed' => 'required|integer|min:0|max:120',
            'severity' => 'required|in:low,medium,high',
            'is_chronic' => 'boolean',
            'treatment' => 'nullable|string|max:1000',
            'recovery_duration_months' => 'nullable|integer|min:0',
        ]);

        $healthHistory->update($validated);
        
        // Recalculate age prediction
        $user = Auth::user();
        app(AgePredictionController::class)->predictAge($user);
        
        return redirect()->route('health-history.index')
            ->with('success', 'Riwayat penyakit berhasil diperbarui.');
    }

    public function destroy(HealthHistory $healthHistory)
    {
        $this->authorize('delete', $healthHistory);
        
        $healthHistory->delete();
        
        // Recalculate age prediction
        $user = Auth::user();
        app(AgePredictionController::class)->predictAge($user);
        
        return redirect()->route('health-history.index')
            ->with('success', 'Riwayat penyakit berhasil dihapus.');
    }
}