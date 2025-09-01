@extends('layouts.dashboard.master', ['title' => 'Dashboard'])

@section('content')
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-lg-8 mb-4 order-0">
                    <div class="card">
                        <div class="d-flex align-items-end row">
                            <div class="col-sm-7">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">Selamat Datang, Admin 🎉</h5>
                                    <p class="mb-4">
                                        Dashboard GymFit Pro menampilkan overview website dan artikel terbaru.
                                        Kelola konten dan pantau performa artikel Anda di sini.
                                    </p>
                                    <a href="{{ route('dashboard.articles.create') }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bx bx-plus me-2"></i>Buat Artikel Baru
                                    </a>
                                </div>
                            </div>
                            <div class="col-sm-5 text-center text-sm-left">
                                <div class="card-body pb-0 px-0 px-md-4">
                                    <img src="{{ asset('admin/assets/img/illustrations/man-with-laptop-light.png') }}"
                                        height="140" alt="View Badge User"
                                        data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                        data-app-light-img="illustrations/man-with-laptop-light.png" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="col-lg-4 col-md-4 order-1">
                    <div class="row">
                        <div class="col-lg-6 col-md-12 col-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title d-flex align-items-start justify-content-between">
                                        <div class="avatar flex-shrink-0">
                                            <i class="bx bx-news rounded bg-warning text-white p-2"></i>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn p-0" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                                                <a class="dropdown-item" href="{{ route('dashboard.articles.index') }}">Lihat Semua</a>
                                                <a class="dropdown-item" href="{{ route('dashboard.articles.create') }}">Tambah Baru</a>
                                            </div>
                                        </div>
                                    </div>
                                    @php
                                        $articleStats = \App\Helpers\ArticleHelper::getStatistics();
                                    @endphp
                                    <span class="fw-semibold d-block mb-1">Total Artikel</span>
                                    <h3 class="card-title mb-2">{{ $articleStats['total'] }}</h3>
                                    <small class="text-success fw-semibold">
                                        <i class="bx bx-up-arrow-alt"></i> +{{ $articleStats['recent'] }} minggu ini
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="card-title d-flex align-items-start justify-content-between">
                                        <div class="avatar flex-shrink-0">
                                            <i class="bx bx-show rounded bg-info text-white p-2"></i>
                                        </div>
                                    </div>
                                    <span class="fw-semibold d-block mb-1">Total Views</span>
                                    <h3 class="card-title mb-2">{{ number_format($articleStats['total_views']) }}</h3>
                                    <small class="text-muted fw-semibold">Semua artikel</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Article Statistics Row (Simplified) -->
            <div class="row mb-4">
                <div class="col-xl-4 col-md-6 col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar flex-shrink-0 me-3">
                                    <i class="bx bx-check-circle text-success" style="font-size: 2rem;"></i>
                                </div>
                                <div>
                                    <span class="fw-semibold d-block">Artikel Aktif</span>
                                    <h4 class="mb-0">{{ $articleStats['active'] }}</h4>
                                    <small class="text-success">Tampil di website</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar flex-shrink-0 me-3">
                                    <i class="bx bx-x-circle text-warning" style="font-size: 2rem;"></i>
                                </div>
                                <div>
                                    <span class="fw-semibold d-block">Tidak Aktif</span>
                                    <h4 class="mb-0">{{ $articleStats['inactive'] }}</h4>
                                    <small class="text-warning">Disembunyikan</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar flex-shrink-0 me-3">
                                    <i class="bx bx-time text-primary" style="font-size: 2rem;"></i>
                                </div>
                                <div>
                                    <span class="fw-semibold d-block">Baru (7 hari)</span>
                                    <h4 class="mb-0">{{ $articleStats['recent'] }}</h4>
                                    <small class="text-primary">Artikel terbaru</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Latest Articles and Popular Articles -->
            <div class="row">
                <!-- Latest Articles -->
                <div class="col-md-6 col-lg-8 col-xl-8 order-0 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between pb-0">
                            <div class="card-title mb-0">
                                <h5 class="m-0 me-2">Artikel Terbaru</h5>
                            </div>
                            <div class="dropdown">
                                <button class="btn p-0" type="button" id="latestArticles" data-bs-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="latestArticles">
                                    <a class="dropdown-item" href="{{ route('dashboard.articles.index') }}">Lihat Semua</a>
                                    <a class="dropdown-item" href="{{ route('dashboard.articles.create') }}">Tambah Artikel</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @php
                                // Ambil artikel terbaru tanpa filter status (untuk dashboard admin)
                                $latestArticles = \App\Models\Article::latest()->limit(5)->get();
                            @endphp
                            @if($latestArticles->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($latestArticles as $article)
                                    <div class="list-group-item d-flex align-items-start border-0 px-0">
                                        <div class="avatar flex-shrink-0 me-3">
                                            <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}"
                                                 class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <a href="{{ route('dashboard.articles.show', $article) }}"
                                                   class="text-decoration-none">
                                                    {{ Str::limit($article->title, 40) }}
                                                </a>
                                            </h6>
                                            <p class="mb-1 text-muted small">{{ Str::limit($article->excerpt, 60) }}</p>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <small class="text-muted">{{ $article->created_at->diffForHumans() }}</small>
                                                <div class="d-flex align-items-center gap-2">
                                                    @if($article->is_active)
                                                        <span class="badge bg-success">Aktif</span>
                                                        <a href="{{ route('artikel.show', $article->slug) }}" target="_blank"
                                                           class="text-info" title="Lihat di website">
                                                            <i class="bx bx-link-external"></i>
                                                        </a>
                                                    @else
                                                        <span class="badge bg-warning">Tidak Aktif</span>
                                                    @endif
                                                    <small class="text-muted">{{ number_format($article->views) }} views</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="bx bx-news display-4 text-muted mb-2"></i>
                                    <p class="text-muted">Belum ada artikel</p>
                                    <a href="{{ route('dashboard.articles.create') }}" class="btn btn-primary btn-sm">
                                        <i class="bx bx-plus me-1"></i>Buat Artikel Pertama
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Popular Articles -->
                <div class="col-md-6 col-lg-4 order-1 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between pb-0">
                            <h5 class="card-title m-0 me-2">Artikel Populer</h5>
                            <small class="text-muted">Berdasarkan views</small>
                        </div>
                        <div class="card-body">
                            @php
                                $popularArticles = \App\Helpers\ArticleHelper::getPopularArticles(5);
                            @endphp
                            @if($popularArticles->count() > 0)
                                @foreach($popularArticles as $article)
                                <div class="d-flex align-items-center mb-3">
                                    <div class="me-3">
                                        <span class="badge bg-primary rounded-pill" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                            {{ $loop->iteration }}
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">
                                            <a href="{{ route('dashboard.articles.show', $article) }}"
                                               class="text-decoration-none text-dark">
                                                {{ Str::limit($article->title, 30) }}
                                            </a>
                                        </h6>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <small class="text-muted">
                                                <i class="bx bx-show me-1"></i>{{ number_format($article->views) }} views
                                            </small>
                                            @if($article->is_active)
                                                <a href="{{ route('artikel.show', $article->slug) }}" target="_blank"
                                                   class="text-success" title="Lihat di website">
                                                    <i class="bx bx-link-external"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="text-center py-3">
                                    <i class="bx bx-trending-up text-muted mb-2" style="font-size: 2rem;"></i>
                                    <p class="text-muted small">Belum ada artikel populer</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Aksi Cepat</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 col-6 mb-3">
                                    <a href="{{ route('dashboard.articles.create') }}" class="btn btn-outline-primary w-100 d-flex flex-column align-items-center py-3">
                                        <i class="bx bx-plus mb-2" style="font-size: 2rem;"></i>
                                        <span>Buat Artikel</span>
                                    </a>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <a href="{{ route('dashboard.articles.index') }}" class="btn btn-outline-info w-100 d-flex flex-column align-items-center py-3">
                                        <i class="bx bx-list-ul mb-2" style="font-size: 2rem;"></i>
                                        <span>Kelola Artikel</span>
                                    </a>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <a href="{{ route('dashboard.articles.index', ['status' => 'inactive']) }}" class="btn btn-outline-warning w-100 d-flex flex-column align-items-center py-3">
                                        <i class="bx bx-x-circle mb-2" style="font-size: 2rem;"></i>
                                        <span>Tidak Aktif ({{ $articleStats['inactive'] }})</span>
                                    </a>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <a href="{{ route('artikel.index') }}" target="_blank" class="btn btn-outline-success w-100 d-flex flex-column align-items-center py-3">
                                        <i class="bx bx-link-external mb-2" style="font-size: 2rem;"></i>
                                        <span>Lihat Website</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Website Performance Summary -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Ringkasan Website</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">Status Artikel</h6>
                                    <div class="progress-wrapper mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="small">Artikel Aktif</span>
                                            <span class="small">{{ $articleStats['active'] }}/{{ $articleStats['total'] }}</span>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-success"
                                                 style="width: {{ $articleStats['total'] > 0 ? ($articleStats['active'] / $articleStats['total']) * 100 : 0 }}%">
                                            </div>
                                        </div>
                                    </div>

                                    @if($articleStats['total'] > 0)
                                        <div class="small text-muted mb-3">
                                            {{ number_format(($articleStats['active'] / $articleStats['total']) * 100, 1) }}% artikel aktif di website
                                        </div>
                                    @endif

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('dashboard.articles.index', ['status' => 'active']) }}"
                                           class="btn btn-sm btn-success">
                                            {{ $articleStats['active'] }} Aktif
                                        </a>
                                        <a href="{{ route('dashboard.articles.index', ['status' => 'inactive']) }}"
                                           class="btn btn-sm btn-warning">
                                            {{ $articleStats['inactive'] }} Tidak Aktif
                                        </a>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">Aktivitas Terbaru</h6>
                                    @if($articleStats['recent'] > 0)
                                        <div class="alert alert-success">
                                            <i class="bx bx-check-circle me-2"></i>
                                            <strong>{{ $articleStats['recent'] }} artikel baru</strong> dalam 7 hari terakhir
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="bx bx-info-circle me-2"></i>
                                            Belum ada artikel baru minggu ini
                                        </div>
                                    @endif

                                    <div class="small text-muted">
                                        Total views: <strong>{{ number_format($articleStats['total_views']) }}</strong>
                                    </div>

                                    <div class="mt-2">
                                        <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bx bx-home me-1"></i>Homepage
                                        </a>
                                        <a href="{{ route('artikel.index') }}" target="_blank" class="btn btn-sm btn-outline-info">
                                            <i class="bx bx-news me-1"></i>Blog
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Timeline -->
            @if($latestArticles->count() > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Aktivitas Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                @foreach($latestArticles->take(3) as $article)
                                <div class="timeline-item">
                                    <div class="timeline-point timeline-point-{{ $article->is_active ? 'success' : 'warning' }}"></div>
                                    <div class="timeline-event">
                                        <div class="timeline-header mb-1">
                                            <h6 class="mb-0">
                                                Artikel "{{ $article->title }}"
                                                {{ $article->is_active ? 'dibuat dan aktif' : 'dibuat (tidak aktif)' }}
                                            </h6>
                                            <small class="text-muted">{{ $article->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-2">{{ Str::limit($article->excerpt, 100) }}</p>
                                        <div class="d-flex align-items-center gap-2">
                                            <a href="{{ route('dashboard.articles.show', $article) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bx bx-show me-1"></i>Lihat
                                            </a>
                                            <a href="{{ route('dashboard.articles.edit', $article) }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bx bx-edit me-1"></i>Edit
                                            </a>
                                            @if($article->is_active)
                                                <a href="{{ route('artikel.show', $article->slug) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                                    <i class="bx bx-link-external me-1"></i>Buka
                                                </a>
                                            @else
                                                <form method="POST" action="{{ route('dashboard.articles.toggle-status', $article) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-warning">
                                                        <i class="bx bx-check me-1"></i>Aktifkan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- SEO Tips Card -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0 text-white">
                                <i class="bx bx-bulb me-2"></i>Tips SEO untuk Artikel Gym & Fitness
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary">Keywords yang Direkomendasikan:</h6>
                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        <span class="badge bg-light text-dark">gymfit pro</span>
                                        <span class="badge bg-light text-dark">fitness center tangerang</span>
                                        <span class="badge bg-light text-dark">gym terbaik</span>
                                        <span class="badge bg-light text-dark">personal trainer</span>
                                        <span class="badge bg-light text-dark">workout tips</span>
                                        <span class="badge bg-light text-dark">diet sehat</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary">Tips Konten:</h6>
                                    <ul class="small mb-0">
                                        <li>Gunakan minimal 300 kata per artikel</li>
                                        <li>Sertakan gambar dengan alt text</li>
                                        <li>Buat judul yang menarik dan mengandung keywords</li>
                                        <li>Tulis meta description yang compelling</li>
                                        <li>Gunakan internal linking ke artikel lain</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
<style>
/* Timeline Styles */
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    top: 0;
    left: 15px;
    width: 2px;
    height: 100%;
    background: #e3e6f0;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-point {
    position: absolute;
    left: -23px;
    top: 0;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    border: 3px solid #e3e6f0;
    background: #fff;
}

.timeline-point-success {
    border-color: #28a745;
    background: #28a745;
}

.timeline-point-warning {
    border-color: #ffc107;
    background: #ffc107;
}

.timeline-event {
    background: #f8f9fa;
    padding: 15px 20px;
    border-radius: 8px;
    border-left: 3px solid #696cff;
}

.timeline-event.warning {
    border-left-color: #ffc107;
}

.timeline-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Card hover effects */
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
}

/* Progress wrapper */
.progress-wrapper .progress {
    background-color: #e9ecef;
    border-radius: 10px;
}

.progress-wrapper .progress-bar {
    border-radius: 10px;
}

/* Badge improvements */
.badge {
    font-size: 0.75rem;
}

/* List group improvements */
.list-group-item {
    transition: background-color 0.2s ease;
}

.list-group-item:hover {
    background-color: #f8f9fa;
}

/* Button improvements */
.btn-outline-primary:hover,
.btn-outline-info:hover,
.btn-outline-warning:hover,
.btn-outline-success:hover {
    transform: translateY(-1px);
}

/* Alert custom styling */
.alert {
    border-radius: 10px;
    border: none;
}

/* Stats card styling */
.avatar {
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .timeline-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .timeline-event {
        padding: 10px 15px;
    }

    .col-6.mb-3 {
        margin-bottom: 1rem !important;
    }
}

/* Enhanced badge colors */
.badge.bg-light {
    color: #495057 !important;
    background-color: #f8f9fa !important;
    border: 1px solid #dee2e6;
}

/* Link styling in timeline */
.timeline-event a.text-info,
.timeline-event a.text-success {
    text-decoration: none;
}

.timeline-event a.text-info:hover,
.timeline-event a.text-success:hover {
    text-decoration: underline;
}
</style>
@endsection
