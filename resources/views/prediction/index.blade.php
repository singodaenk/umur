@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Prediksi Umur Anda</h3>
                </div>
                
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <div class="text-center mb-4">
                        <div class="display-4 text-primary">
                            {{ $predictedAge ?? 'Belum dihitung' }} Tahun
                        </div>
                        <p class="text-muted">Prediksi Harapan Hidup Anda</p>
                    </div>
                    
                    @if(isset($user) && $user->current_age)
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5>Informasi Dasar</h5>
                                    <p><strong>Usia Saat Ini:</strong> {{ $user->current_age }} tahun</p>
                                    <p><strong>Jenis Kelamin:</strong> {{ $user->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}</p>
                                    <p><strong>Golongan Darah:</strong> {{ $user->blood_type ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5>Gaya Hidup</h5>
                                    <p><strong>Perokok:</strong> {{ $user->smoker ? 'Ya' : 'Tidak' }}</p>
                                    <p><strong>Olahraga:</strong> {{ $user->exercise_hours_per_week }} jam/minggu</p>
                                    <p><strong>Kualitas Diet:</strong> 
                                        @php
                                            $dietLabels = [
                                                'poor' => 'Buruk',
                                                'average' => 'Cukup',
                                                'good' => 'Baik',
                                                'excellent' => 'Sangat Baik'
                                            ];
                                        @endphp
                                        {{ $dietLabels[$user->diet_quality] ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="alert alert-warning">
                        <h5>Data kesehatan belum lengkap!</h5>
                        <p class="mb-0">Silahkan lengkapi profil kesehatan Anda untuk mendapatkan prediksi yang akurat.</p>
                    </div>
                    @endif
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('health-history.index') }}" class="btn btn-info">
                            Lihat Riwayat Penyakit
                        </a>
                        <a href="{{ route('recommendations.index') }}" class="btn btn-success">
                            Lihat Rekomendasi Peningkatan
                        </a>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateProfileModal">
                            Update Profil Kesehatan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update Profile Modal -->
<div class="modal fade" id="updateProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('prediction.update-profile') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Update Profil Kesehatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="birth_date" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="birth_date" name="birth_date" 
                               value="{{ old('birth_date', $user->birth_date ? $user->birth_date->format('Y-m-d') : '') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="gender" class="form-label">Jenis Kelamin</label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="blood_type" class="form-label">Golongan Darah</label>
                        <select class="form-select" id="blood_type" name="blood_type">
                            <option value="">Pilih Golongan Darah</option>
                            <option value="A" {{ old('blood_type', $user->blood_type) == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ old('blood_type', $user->blood_type) == 'B' ? 'selected' : '' }}>B</option>
                            <option value="AB" {{ old('blood_type', $user->blood_type) == 'AB' ? 'selected' : '' }}>AB</option>
                            <option value="O" {{ old('blood_type', $user->blood_type) == 'O' ? 'selected' : '' }}>O</option>
                        </select>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="smoker" name="smoker" 
                               value="1" {{ old('smoker', $user->smoker) ? 'checked' : '' }}>
                        <label class="form-check-label" for="smoker">Perokok</label>
                    </div>
                    
                    <div class="mb-3">
                        <label for="alcohol_consumption" class="form-label">
                            Konsumsi Alkohol (gelas/minggu)
                        </label>
                        <input type="number" class="form-control" id="alcohol_consumption" 
                               name="alcohol_consumption" value="{{ old('alcohol_consumption', $user->alcohol_consumption) }}" min="0">
                    </div>
                    
                    <div class="mb-3">
                        <label for="exercise_hours_per_week" class="form-label">
                            Jam Olahraga per Minggu
                        </label>
                        <input type="number" class="form-control" id="exercise_hours_per_week" 
                               name="exercise_hours_per_week" value="{{ old('exercise_hours_per_week', $user->exercise_hours_per_week) }}" min="0" max="168">
                    </div>
                    
                    <div class="mb-3">
                        <label for="diet_quality" class="form-label">Kualitas Diet</label>
                        <select class="form-select" id="diet_quality" name="diet_quality" required>
                            <option value="poor" {{ old('diet_quality', $user->diet_quality) == 'poor' ? 'selected' : '' }}>Buruk</option>
                            <option value="average" {{ old('diet_quality', $user->diet_quality) == 'average' ? 'selected' : '' }}>Cukup</option>
                            <option value="good" {{ old('diet_quality', $user->diet_quality) == 'good' ? 'selected' : '' }}>Baik</option>
                            <option value="excellent" {{ old('diet_quality', $user->diet_quality) == 'excellent' ? 'selected' : '' }}>Sangat Baik</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="family_longevity" class="form-label">
                            Rata-rata Umur Keluarga (kematian alami)
                        </label>
                        <input type="number" class="form-control" id="family_longevity" 
                               name="family_longevity" value="{{ old('family_longevity', $user->family_longevity) }}" min="40" max="120">
                    </div>
                    
                    <div class="mb-3">
                        <label for="health_notes" class="form-label">Catatan Kesehatan</label>
                        <textarea class="form-control" id="health_notes" name="health_notes" rows="3">{{ old('health_notes', $user->health_notes) }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection