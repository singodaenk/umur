@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Riwayat Penyakit</div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('health-history.update', $healthHistory) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="disease_name" class="form-label">Nama Penyakit</label>
                            <input type="text" class="form-control" id="disease_name" name="disease_name" required value="{{ old('disease_name', $healthHistory->disease_name) }}">
                        </div>

                        <div class="mb-3">
                            <label for="age_when_diagnosed" class="form-label">Usia Saat Diagnosis</label>
                            <input type="number" class="form-control" id="age_when_diagnosed" name="age_when_diagnosed" min="0" max="120" required value="{{ old('age_when_diagnosed', $healthHistory->age_when_diagnosed) }}">
                        </div>

                        <div class="mb-3">
                            <label for="severity" class="form-label">Tingkat Keparahan</label>
                            <select name="severity" id="severity" class="form-select" required>
                                <option value="low" {{ old('severity', $healthHistory->severity)=='low' ? 'selected' : '' }}>Rendah</option>
                                <option value="medium" {{ old('severity', $healthHistory->severity)=='medium' ? 'selected' : '' }}>Sedang</option>
                                <option value="high" {{ old('severity', $healthHistory->severity)=='high' ? 'selected' : '' }}>Tinggi</option>
                            </select>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_chronic" name="is_chronic" value="1" {{ old('is_chronic', $healthHistory->is_chronic) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_chronic">Kronis</label>
                        </div>

                        <div class="mb-3">
                            <label for="treatment" class="form-label">Pengobatan / Catatan</label>
                            <textarea name="treatment" id="treatment" class="form-control" rows="3">{{ old('treatment', $healthHistory->treatment) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="recovery_duration_months" class="form-label">Durasi Pemulihan (bulan)</label>
                            <input type="number" class="form-control" id="recovery_duration_months" name="recovery_duration_months" min="0" value="{{ old('recovery_duration_months', $healthHistory->recovery_duration_months) }}">
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('health-history.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
