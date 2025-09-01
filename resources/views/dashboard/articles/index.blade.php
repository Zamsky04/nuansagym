@extends('layouts.dashboard.master', ['title' => 'Kelola Artikel'])

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-md-3 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <i class="bx bx-news rounded bg-primary text-white p-2"></i>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Total Artikel</span>
                            <h3 class="card-title mb-2">{{ $statistics['total'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <i class="bx bx-check-circle rounded bg-success text-white p-2"></i>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Aktif</span>
                            <h3 class="card-title mb-2">{{ $statistics['active'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <i class="bx bx-x-circle rounded bg-warning text-white p-2"></i>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Tidak Aktif</span>
                            <h3 class="card-title mb-2">{{ $statistics['inactive'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <i class="bx bx-show rounded bg-info text-white p-2"></i>
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Total Views</span>
                            <h3 class="card-title mb-2">{{ number_format($statistics['total_views']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Articles Management -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Kelola Artikel</h5>
            <a href="{{ route('dashboard.articles.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-2"></i>Tambah Artikel
            </a>
        </div>

        <div class="card-body">
            <!-- Filters and Search -->
            <form method="GET" class="row mb-4">
                <div class="col-md-4">
                    <div class="form-group">
                        <input type="text" name="search" class="form-control"
                               placeholder="Cari artikel..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="sort_by" class="form-control">
                        <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>Tanggal Dibuat</option>
                        <option value="title" {{ request('sort_by') === 'title' ? 'selected' : '' }}>Judul</option>
                        <option value="views" {{ request('sort_by') === 'views' ? 'selected' : '' }}>Views</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                </div>
            </form>

            <!-- Bulk Actions -->
            <form id="bulkForm" method="POST" action="{{ route('dashboard.articles.bulk-action') }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <select name="action" class="form-control me-2" style="width: auto;">
                                <option value="">Pilih Aksi</option>
                                <option value="activate">Aktifkan</option>
                                <option value="deactivate">Nonaktifkan</option>
                                <option value="delete">Hapus</option>
                            </select>
                            <button type="submit" class="btn btn-outline-secondary" id="bulkSubmit" disabled>
                                Terapkan
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <small class="text-muted">
                            Menampilkan {{ $articles->firstItem() ?? 0 }} - {{ $articles->lastItem() ?? 0 }}
                            dari {{ $articles->total() }} artikel
                        </small>
                    </div>
                </div>

                <!-- Articles Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="30">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th width="80">Gambar</th>
                                <th>Judul</th>
                                <th width="100">Status</th>
                                <th width="80">Views</th>
                                <th width="120">Tanggal</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($articles as $article)
                            <tr>
                                <td>
                                    <input type="checkbox" name="articles[]" value="{{ $article->id }}"
                                           class="form-check-input article-checkbox">
                                </td>
                                <td>
                                    <div class="avatar-wrapper">
                                        <div class="avatar">
                                            <img src="{{ $article->featured_image_url }}"
                                                 alt="{{ $article->title }}"
                                                 class="rounded" style="width: 60px; height: 40px; object-fit: cover;">
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <h6 class="mb-1">
                                            <a href="{{ route('dashboard.articles.show', $article) }}"
                                               class="text-dark text-decoration-none">
                                                {{ Str::limit($article->title, 50) }}
                                            </a>
                                        </h6>
                                        <small class="text-muted">{{ Str::limit($article->excerpt, 80) }}</small>
                                        <br>
                                        <small class="text-info">
                                            <i class="bx bx-link"></i>
                                            <a href="{{ route('artikel.show', $article->slug) }}" target="_blank" class="text-info">
                                                Lihat di Website
                                            </a>
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    @if($article->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-warning">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ number_format($article->views) }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $article->formatted_date }}<br>
                                        {{ $article->created_at->diffForHumans() }}
                                    </small>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle"
                                                data-bs-toggle="dropdown">
                                            Aksi
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('dashboard.articles.show', $article) }}">
                                                <i class="bx bx-show me-2"></i>Detail
                                            </a>
                                            <a class="dropdown-item" href="{{ route('dashboard.articles.edit', $article) }}">
                                                <i class="bx bx-edit me-2"></i>Edit
                                            </a>
                                            <a class="dropdown-item" href="{{ route('artikel.show', $article->slug) }}" target="_blank">
                                                <i class="bx bx-link-external me-2"></i>Lihat di Website
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <form method="POST" action="{{ route('dashboard.articles.toggle-status', $article) }}"
                                                  class="d-inline">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    @if($article->is_active)
                                                        <i class="bx bx-x me-2"></i>Nonaktifkan
                                                    @else
                                                        <i class="bx bx-check me-2"></i>Aktifkan
                                                    @endif
                                                </button>
                                            </form>
                                            <div class="dropdown-divider"></div>
                                            <form method="POST" action="{{ route('dashboard.articles.destroy', $article) }}"
                                                  class="d-inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bx bx-trash me-2"></i>Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="bx bx-news display-4 text-muted mb-2"></i>
                                        <p class="text-muted">Belum ada artikel yang dibuat</p>
                                        <a href="{{ route('dashboard.articles.create') }}" class="btn btn-primary">
                                            <i class="bx bx-plus me-2"></i>Buat Artikel Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            <!-- Pagination -->
            @if($articles->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $articles->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Quick Actions Card -->
<div class="row mt-4">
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
                            <span>Buat Artikel Baru</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('artikel.index') }}" target="_blank" class="btn btn-outline-success w-100 d-flex flex-column align-items-center py-3">
                            <i class="bx bx-link-external mb-2" style="font-size: 2rem;"></i>
                            <span>Lihat Website</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('dashboard.articles.index', ['status' => 'active']) }}" class="btn btn-outline-info w-100 d-flex flex-column align-items-center py-3">
                            <i class="bx bx-check-circle mb-2" style="font-size: 2rem;"></i>
                            <span>Artikel Aktif ({{ $statistics['active'] }})</span>
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('dashboard.articles.index', ['status' => 'inactive']) }}" class="btn btn-outline-warning w-100 d-flex flex-column align-items-center py-3">
                            <i class="bx bx-x-circle mb-2" style="font-size: 2rem;"></i>
                            <span>Tidak Aktif ({{ $statistics['inactive'] }})</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    // Select all functionality
    $('#selectAll').change(function() {
        $('.article-checkbox').prop('checked', $(this).prop('checked'));
        toggleBulkSubmit();
    });

    // Individual checkbox change
    $('.article-checkbox').change(function() {
        const totalCheckboxes = $('.article-checkbox').length;
        const checkedCheckboxes = $('.article-checkbox:checked').length;

        $('#selectAll').prop('checked', totalCheckboxes === checkedCheckboxes);
        toggleBulkSubmit();
    });

    // Toggle bulk submit button
    function toggleBulkSubmit() {
        const checkedCount = $('.article-checkbox:checked').length;
        $('#bulkSubmit').prop('disabled', checkedCount === 0);
    }

    // Bulk form submission
    $('#bulkForm').submit(function(e) {
        const selectedAction = $('select[name="action"]').val();
        const checkedCount = $('.article-checkbox:checked').length;

        if (!selectedAction) {
            e.preventDefault();
            alert('Pilih aksi yang ingin dilakukan');
            return;
        }

        if (checkedCount === 0) {
            e.preventDefault();
            alert('Pilih minimal satu artikel');
            return;
        }

        let confirmMessage = '';
        switch(selectedAction) {
            case 'delete':
                confirmMessage = `Yakin ingin menghapus ${checkedCount} artikel yang dipilih?`;
                break;
            case 'activate':
                confirmMessage = `Yakin ingin mengaktifkan ${checkedCount} artikel yang dipilih?`;
                break;
            case 'deactivate':
                confirmMessage = `Yakin ingin menonaktifkan ${checkedCount} artikel yang dipilih?`;
                break;
        }

        if (!confirm(confirmMessage)) {
            e.preventDefault();
            return;
        }
    });

    // Auto refresh statistics every 30 seconds
    setInterval(function() {
        // You can add AJAX call here to refresh statistics if needed
    }, 30000);
});
</script>
@endsection
