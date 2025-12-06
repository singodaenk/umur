@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Riwayat Penyakit</h3>
                    <a href="{{ route('health-history.create') }}" class="btn btn-primary">
                        + Tambah Riwayat
                    </a>
                </div>
                
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    @if($healthHistories->isEmpty())
                        <div class="text-center py-4">
                            <p class="text-muted">Belum ada riwayat penyakit. Tambahkan riwayat untuk prediksi yang lebih akurat.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Nama Penyakit</th>
                                        <th>Usia Diagnosis</th>
                                        <th>Tingkat Keparahan</th>
                                        <th>Kronis</th>
                                        <th>Pengobatan</th>
                                        <th>Durasi Pemulihan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($healthHistories as $history)
                                    <tr>
                                        <td>{{ $history->disease_name }}</td>
                                        <td>{{ $history->age_when_diagnosed }} tahun</td>
                                        <td>
                                            @php
                                                $severityLabels = [
                                                    'low' => 'Rendah',
                                                    'medium' => 'Sedang',
                                                    'high' => 'Tinggi'
                                                ];
                                                $badgeClass = [
                                                    'low' => 'bg-success',
                                                    'medium' => 'bg-warning',
                                                    'high' => 'bg-danger'
                                                ];
                                            @endphp
                                            <span class="badge {{ $badgeClass[$history->severity] }}">
                                                {{ $severityLabels[$history->severity] }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $history->is_chronic ? 'bg-danger' : 'bg-success' }}">
                                                {{ $history->is_chronic ? 'Ya' : 'Tidak' }}
                                            </span>
                                        </td>
                                        <td>{{ $history->treatment ?? '-' }}</td>
                                        <td>
                                            @if($history->recovery_duration_months)
                                                {{ $history->recovery_duration_months }} bulan
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('health-history.edit', $history) }}" 
                                                   class="btn btn-sm btn-warning">Edit</a>
                                                <form action="{{ route('health-history.destroy', $history) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Hapus riwayat ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                    
                    <div class="mt-3">
                        <a href="{{ route('prediction.index') }}" class="btn btn-secondary">
                            ← Kembali ke Prediksi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection