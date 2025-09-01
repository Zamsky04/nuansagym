@extends('layouts.dashboard.master', ['title' => 'Detail Artikel'])

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <!-- Article Header -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detail Artikel</h5>
                    <div class="d-flex gap-2">
                        @if($article->isPublished())
                            <a href="{{ route('artikel.show', $article->slug) }}" target="_blank" class="btn btn-outline-info">
                                <i class="bx bx-link-external me-2"></i>Lihat di Website
                            </a>
                        @endif
                        <a href="{{ route('dashboard.articles.edit', $article) }}" class="btn btn-primary">
                            <i class="bx bx-edit me-2"></i>Edit
                        </a>
                        <a href="{{ route('dashboard.articles.index') }}" class="btn btn-outline-secondary">
                            <i class="bx bx-arrow-back me-2"></i>Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Article Info -->
                        <div class="col-lg-8">
                            <div class="d-flex align-items-center mb-3">
                                <h2 class="me-3 mb-0">{{ $article->title }}</h2>
                                @if($article->status === 'published')
                                    <span class="badge bg-success">Dipublikasikan</span>
                                @elseif($article->status === 'draft')
                                    <span class="badge bg-warning">Draft</span>
                                @else
                                    <span class="badge bg-secondary">Diarsipkan</span>
                                @endif
                            </div>

                            <div class="article-meta mb-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">
                                            <i class="bx bx-calendar me-1"></i>
                                            Dibuat: {{ $article->created_at->format('d M Y, H:i') }}
                                        </small>
                                        @if($article->published_at)
                                        <small class="text-muted d-block">
                                            <i class="bx bx-calendar-check me-1"></i>
                                            Dipublikasi: {{ $article->published_at->format('d M Y, H:i') }}
                                        </small>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">
                                            <i class="bx bx-edit me-1"></i>
                                            Diupdate: {{ $article->updated_at->format('d M Y, H:i') }}
                                        </small>
                                        <small class="text-muted d-block">
                                            <i class="bx bx-show me-1"></i>
                                            Views: {{ number_format($article->views) }}
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="article-url mb-4">
                                <label class="form-label fw-bold">URL Artikel:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="{{ route('artikel.show', $article->slug) }}" readonly>
                                    <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard('{{ route('artikel.show', $article->slug) }}')">
                                        <i class="bx bx-copy"></i>
                                    </button>
                                </div>
                            </div>

                            @if($article->excerpt)
                            <div class="article-excerpt mb-4">
                                <label class="form-label fw-bold">Ringkasan:</label>
                                <p class="text-muted">{{ $article->excerpt }}</p>
                            </div>
                            @endif
                        </div>

                        <!-- Article Stats -->
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Statistik</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Total Views:</span>
                                        <strong>{{ number_format($article->views) }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Waktu Baca:</span>
                                        <strong>{{ $article->reading_time }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Jumlah Kata:</span>
                                        <strong>{{ str_word_count(strip_tags($article->content)) }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Jumlah Karakter:</span>
                                        <strong>{{ strlen(strip_tags($article->content)) }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Image -->
            @if($article->featured_image)
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Gambar Unggulan</h6>
                </div>
                <div class="card-body text-center">
                    <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}"
                         class="img-fluid rounded" style="max-height: 400px;">
                </div>
            </div>
            @endif

            <!-- Article Content -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Konten Artikel</h6>
                </div>
                <div class="card-body">
                    <div class="article-content">
                        {!! \App\Helpers\ArticleHelper::formatContent($article->content) !!}
                    </div>
                </div>
            </div>

            <!-- SEO Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Informasi SEO</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Meta Title:</label>
                                <p class="text-muted">{{ $article->meta_title ?: $article->title }}</p>
                                <small class="text-muted">{{ strlen($article->meta_title ?: $article->title) }}/60 karakter</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Meta Description:</label>
                                <p class="text-muted">{{ $article->meta_description ?: $article->getExcerpt(160) }}</p>
                                <small class="text-muted">{{ strlen($article->meta_description ?: $article->getExcerpt(160)) }}/160 karakter</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Slug:</label>
                                <p class="text-muted">{{ $article->slug }}</p>
                            </div>

                            @if($article->meta_keywords)
                            <div class="mb-3">
                                <label class="form-label fw-bold">Keywords:</label>
                                <p class="text-muted">{{ $article->meta_keywords }}</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- SEO Preview -->
                    <div class="seo-preview mt-4">
                        <label class="form-label fw-bold">Preview di Google:</label>
                        <div class="border rounded p-3" style="max-width: 600px;">
                            <div class="text-primary" style="font-size: 18px; line-height: 1.3;">
                                {{ $article->meta_title ?: $article->title }}
                            </div>
                            <div class="text-success small">
                                {{ route('artikel.show', $article->slug) }}
                            </div>
                            <div class="text-muted small mt-1">
                                {{ $article->meta_description ?: $article->getExcerpt(160) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Articles -->
            @if($relatedArticles->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Artikel Terkait</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($relatedArticles as $related)
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <img src="{{ $related->featured_image_url }}"
                                     alt="{{ $related->title }}"
                                     class="card-img-top" style="height: 150px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">
                                        <a href="{{ route('dashboard.articles.show', $related) }}"
                                           class="text-decoration-none">
                                            {{ Str::limit($related->title, 50) }}
                                        </a>
                                    </h6>
                                    <p class="card-text text-muted small flex-grow-1">
                                        {{ Str::limit($related->excerpt, 80) }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <small class="text-muted">{{ $related->formatted_date }}</small>
                                        <span class="badge bg-info">{{ number_format($related->views) }} views</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show toast notification
        toastr.success('URL berhasil disalin!');
    }, function(err) {
        // Fallback for older browsers
        const textArea = document.createElement("textarea");
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            toastr.success('URL berhasil disalin!');
        } catch (err) {
            toastr.error('Gagal menyalin URL');
        }
        document.body.removeChild(textArea);
    });
}
</script>
@endsection
