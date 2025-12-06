<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediksi Umur & Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .feature-box {
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            transition: transform 0.3s;
        }
        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .btn-get-started {
            background: white;
            color: #667eea;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1 class="display-4 mb-4">Website Prediksi Umur & Kesehatan</h1>
            <p class="lead mb-5">
                Prediksi harapan hidup Anda berdasarkan riwayat kesehatan dan gaya hidup.
                Dapatkan rekomendasi personal untuk meningkatkan kualitas hidup.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('login') }}" class="btn btn-get-started">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-light">
                    Daftar Gratis
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="container py-5">
        <div class="row">
            <div class="col-md-4">
                <div class="feature-box border">
                    <h3>🔍 Prediksi Akurat</h3>
                    <p>Prediksi harapan hidup berdasarkan data kesehatan dan statistik medis terkini.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box border">
                    <h3>📊 Riwayat Kesehatan</h3>
                    <p>Kelola riwayat penyakit dan pengobatan untuk pemantauan kesehatan yang lebih baik.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box border">
                    <h3>💡 Rekomendasi Personal</h3>
                    <p>Dapatkan saran yang dipersonalisasi untuk meningkatkan kualitas hidup.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>© 2024 Prediksi Umur & Kesehatan. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>