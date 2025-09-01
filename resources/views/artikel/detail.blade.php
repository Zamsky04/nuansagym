@extends('layouts.layouts')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/article-detail.css') }}">
@endpush

@section('content')
    <!-- Breadcrumb -->
    <section class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#"><i class="fas fa-home me-2"></i>Beranda</a></li>
                    <li class="breadcrumb-item"><a href="#">Artikel</a></li>
                    <li class="breadcrumb-item"><a href="#">Workout</a></li>
                    <li class="breadcrumb-item active" aria-current="page">5 Teknik Deadlift yang Wajib Dikuasai Pemula</li>
                </ol>
            </nav>
        </div>
    </section>
    <!-- Article Detail -->
    <section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <article class="article-detail">
                    <!-- Article Hero -->
                    <div class="article-hero">
                        <img src="{{ $article->featured_image_url }}" alt="{{ $article->seo_image_alt ?? ($article->title ?? 'Gambar Artikel') }}"/>
                        <div class="article-hero-overlay">
                            <h1 class="article-detail-title">{{ $article->title }}</h1>
                            <div class="article-detail-meta"></div>
                        </div>
                    </div>
                    <!-- Article Content -->
                    <div class="article-detail-content">
                        <div class="article-content-text">
                            {{-- Render konten artikel dari DB (sudah HTML) --}}
                            {!! $article->content !!}
                        </div>
                    </div>
                </article>

                <!-- Related Articles -->
                <div class="related-articles">
                    <h2 class="related-title">Artikel Terkait</h2>
                    <div class="row">
                        @foreach($relatedArticles as $rel)
                            @php
                                $relImage = $rel->thumbnail_url
                                    ?? $rel->cover_image_url
                                    ?? 'https://placehold.co/600x400?text=Artikel';
                                $relDateObj = $rel->published_at ?? $rel->created_at;
                                $relDate = $relDateObj ? \Carbon\Carbon::parse($relDateObj)->translatedFormat('d M Y') : '';
                            @endphp
                            <div class="col-md-4">
                                <a href="{{ route('artikel.show', $rel->slug) }}" class="related-card d-block text-decoration-none">
                                    <div class="related-image">
                                        <img src="{{ $relImage }}" alt="{{ $rel->seo_image_alt ?? $rel->title }}">
                                    </div>
                                    <div class="related-content">
                                        <h4 class="related-title-text">{{ $rel->title }}</h4>
                                        <div class="related-date">{{ $relDate }}</div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                        @if($relatedArticles->isEmpty())
                            <div class="col-12">
                                <p class="text-muted mb-0">Belum ada artikel terkait.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


    <!-- Back to Top Button -->
    <a href="#" class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </a>
@endsection
