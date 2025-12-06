@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h3>Rekomendasi untuk Meningkatkan Harapan Hidup</h3>
                </div>
                
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5>Prediksi Umur Saat Ini: <strong>{{ $user->predicted_age }} tahun</strong></h5>
                        <p class="mb-0">Usia Saat Ini: {{ $user->current_age }} tahun | 
                           Potensi Peningkatan: {{ $user->predicted_age - $user->current_age }} tahun</p>
                    </div>
                    
                    @if(empty($recommendations))
                        <div class="text-center py-4">
                            <div class="display-1 text-success mb-3">🎉</div>
                            <h4>Selamat! Gaya Hidup Anda Sudah Baik</h4>
                            <p class="text-muted">Terus pertahankan pola hidup sehat untuk hasil yang optimal.</p>
                        </div>
                    @else
                        <div class="row">
                            @foreach($recommendations as $index => $rec)
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <span class="badge bg-primary">{{ $rec['category'] }}</span>
                                            <span class="badge bg-success">{{ $rec['impact'] }}</span>
                                        </div>
                                        <h5 class="card-title">{{ $rec['title'] }}</h5>
                                        <p class="card-text">{{ $rec['description'] }}</p>
                                    </div>
                                    <div class="card-footer bg-white border-top-0">
                                        <small class="text-muted">Rekomendasi {{ $index + 1 }}</small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                    
                    <div class="mt-4">
                        <h5>Tips Umum untuk Panjang Umur:</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">✅ Konsumsi buah dan sayuran minimal 5 porsi sehari</li>
                            <li class="list-group-item">✅ Olahraga minimal 150 menit per minggu</li>
                            <li class="list-group-item">✅ Tidur 7-8 jam per hari</li>
                            <li class="list-group-item">✅ Kelola stres dengan meditasi atau hobi</li>
                            <li class="list-group-item">✅ Rutin cek kesehatan minimal 1 tahun sekali</li>
                        </ul>
                    </div>
                    
                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('prediction.index') }}" class="btn btn-secondary">
                            ← Kembali ke Prediksi
                        </a>
                        <a href="{{ route('health-history.create') }}" class="btn btn-primary">
                            + Tambah Riwayat Kesehatan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection