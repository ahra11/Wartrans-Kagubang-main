<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Publik - Wartrans Kagubang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-image: url('{{ asset('assets/img/wallpaper-wartrans.jpeg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .page-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7); /* Sedikit lebih gelap agar teks detail mudah dibaca */
            z-index: -1;
        }

        .navbar-custom {
            background: rgba(0, 0, 0, 0.6) !important;
            backdrop-filter: blur(8px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .hero-section {
            padding: 120px 0 60px 0;
            text-align: center;
        }
        
        .hero-section h1 {
            text-shadow: 2px 2px 4px rgba(0,0,0,0.6);
            letter-spacing: 1px;
        }

        /* Styling Kartu Statistik */
        .stat-card {
            background-color: #ffffff;
            color: #333333;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card .text-muted { color: #6c757d !important; }
        .stat-card h2 { color: #000000 !important; }
        .icon-box {
            width: 60px; height: 60px;
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: white;
            margin-bottom: 15px;
        }

        /* Styling Konten Informasi (Tentang & Tabel) */
        .content-section {
            background: rgba(255, 255, 255, 0.95); /* Putih semi transparan */
            color: #333;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        /* Styling Footer */
        footer {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            color: #ccc;
            padding: 40px 0 20px 0;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        footer h5 { color: white; font-weight: bold; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="page-overlay"></div>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3 fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-white d-flex align-items-center" href="{{ route('beranda.publik') }}">
                <img src="{{ asset('assets/img/logo.jpeg') }}" alt="Logo Wartrans" width="45" height="45" class="me-3 rounded-circle shadow-sm">
                WARTRANS KAGUBANG
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="d-flex gap-3 mt-3 mt-lg-0">
                    <a href="{{ route('register-farmer') }}" class="btn btn-primary px-4 rounded-pill fw-bold shadow-sm"><i class="fas fa-user-plus me-2"></i>Daftar Penduduk</a>
                    <a href="{{ route('login-admin') }}" class="btn btn-outline-light px-4 rounded-pill fw-bold"><i class="fas fa-sign-in-alt me-2"></i>Masuk Admin</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Portal Transparansi Data Transmigrasi</h1>
            <p class="lead text-light mb-5">Pantau progres pendataan penduduk dan penyaluran bantuan secara real-time dan transparan.</p>
        </div>
    </div>

    <div class="container pb-5">
        
        <div class="row g-4 justify-content-center mb-5">
            <div class="col-md-3">
                <div class="card stat-card h-100 p-4">
                    <div class="icon-box bg-primary shadow-sm"><i class="fas fa-users"></i></div>
                    <h5 class="text-muted mb-1">Total Penduduk Trans</h5>
                    <h2 class="fw-bold mb-0">{{ $totalPenduduk }} <small class="fs-6 text-muted">Orang</small></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card h-100 p-4">
                    <div class="icon-box bg-success shadow-sm"><i class="fas fa-user-check"></i></div>
                    <h5 class="text-muted mb-1">Penduduk Disetujui</h5>
                    <h2 class="fw-bold mb-0">{{ $pendudukDisetujui }} <small class="fs-6 text-muted">Orang</small></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card h-100 p-4">
                    <div class="icon-box bg-info shadow-sm"><i class="fas fa-people-group"></i></div>
                    <h5 class="text-muted mb-1">Kelompok Tani</h5>
                    <h2 class="fw-bold mb-0">{{ $totalKelompokTani }} <small class="fs-6 text-muted">Kelompok</small></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card h-100 p-4">
                    <div class="icon-box" style="background-color: #e91e63;"><i class="fas fa-hand-holding-heart"></i></div>
                    <h5 class="text-muted mb-1">Total Bantuan Disalurkan</h5>
                    <h2 class="fw-bold mb-0">{{ $totalBantuan }} <small class="fs-6 text-muted">Penerimaan</small></h2>
                </div>
            </div>
        </div>

        <div class="content-section">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="fw-bold mb-4" style="color: #e91e63;"><i class="fas fa-info-circle me-2"></i>Tentang Wartrans Kagubang</h3>
                    <p class="fs-5">
                        <strong>WARTRANS KAGUBANG</strong> (Warga Transmigrasi Kawasan Gula Habang) adalah sebuah inovasi tata kelola digital daerah. 
                        Aplikasi ini dirancang khusus untuk mengatasi permasalahan kurangnya data akurat mengenai warga transmigrasi dan penyaluran bantuan yang sebelumnya belum termonitoring dengan baik.
                    </p>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5 class="fw-bold text-primary"><i class="fas fa-bullseye me-2"></i>Tujuan & Sasaran</h5>
                            <p>Ditujukan untuk seluruh Warga Transmigrasi di Kawasan Gula Habang guna pendataan yang tertata rapi.</p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="fw-bold text-success"><i class="fas fa-check-circle me-2"></i>Manfaat Inovasi</h5>
                            <p>Menciptakan tata kelola administrasi yang akurat dan <em>paperless</em>, serta memastikan penyaluran bantuan tepat sasaran dan termonitoring.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center mt-4 mt-lg-0">
                    <img src="{{ asset('assets/img/logo.jpeg') }}" alt="Logo" class="img-fluid rounded-circle shadow-lg" style="max-width: 200px; border: 5px solid white;">
                </div>
            </div>
        </div>

        <div class="content-section">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0" style="color: #00bcd4;"><i class="fas fa-history me-2"></i>Riwayat Penyaluran Bantuan Terakhir</h3>
                <span class="badge bg-success px-3 py-2 fs-6">Transparansi Publik</span>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Tanggal Penyaluran</th>
                            <th scope="col">Jenis Bantuan</th>
                            <th scope="col">Penerima Bantuan</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatBantuan as $index => $bantuan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($bantuan->created_at)->translatedFormat('d F Y') }}</td>
                                <td class="fw-bold">{{ $bantuan->jenis_bantuan ?? 'Bantuan Program' }}</td>
                                <td>Penduduk Transmigrasi ID: {{ $bantuan->farmer_id ?? '-' }}</td>
                                <td><span class="badge bg-success">Disalurkan</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada data penyaluran bantuan terbaru yang tercatat di sistem.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-4">
                    <h5 class="d-flex align-items-center">
                        <img src="{{ asset('assets/img/logo.jpeg') }}" width="30" class="me-2 rounded-circle"> Wartrans Kagubang
                    </h5>
                    <p class="small">Inovasi tata kelola digital untuk mewujudkan pendataan warga dan penyaluran bantuan/hibah yang akurat, tepat sasaran, dan termonitoring dengan baik.</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5><i class="fas fa-map-marker-alt me-2 text-danger"></i>Informasi Kontak</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><strong>Instansi Pengelola:</strong><br>Dinas Koperasi Usaha Kecil dan Menengah dan Tenaga Kerja Kabupaten Balangan</li>
                        <li class="mb-2"><strong>Kawasan:</strong><br>Transmigrasi Gula Habang, Kab. Balangan, Kalimantan Selatan</li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h5><i class="fas fa-question-circle me-2 text-warning"></i>Bantuan Cepat</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('register-farmer') }}" class="text-decoration-none text-light"><i class="fas fa-angle-right me-1"></i> Cara Mendaftar</a></li>
                        <li class="mb-2"><a href="{{ route('login-admin') }}" class="text-decoration-none text-light"><i class="fas fa-angle-right me-1"></i> Portal Admin</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light"><i class="fas fa-angle-right me-1"></i> Hubungi Call Center</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary mt-4 mb-3">
            <div class="text-center small">
                &copy; {{ date('Y') }} Dinas Koperasi UKM & Tenaga Kerja Kab. Balangan. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>