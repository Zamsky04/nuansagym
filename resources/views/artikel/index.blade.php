@extends('layouts.layouts')

@section('title', 'Artikel Nuansa Gym - Tips Fitness & Kesehatan')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/articel.css') }}">
<style>
    .hero-section{background:linear-gradient(rgba(26,26,26,.8),rgba(26,26,26,.8));padding:120px 0 80px;text-align:center}
    .hero-title{font-weight:800;font-size:3rem;background:linear-gradient(45deg,#ffd700,#fff8dc);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
    .article-card{border:1px solid rgba(255,215,0,.12);border-radius:14px;overflow:hidden;background:var(--secondary-black);transition:all .3s}
    .article-image{height:250px;overflow:hidden}
    .article-image img{width:100%;height:100%;object-fit:cover}
    .article-category{position:absolute;top:12px;left:12px;background:#ffd700;color:#1a1a1a;border-radius:20px;padding:4px 12px;font-weight:600;font-size:.8rem}
    .filter-btn{background:transparent;border:2px solid #ffd700;color:#ffd700;padding:10px 18px;border-radius:24px}
    .filter-btn.active,.filter-btn:hover{background:#ffd700;color:#1a1a1a}
</style>
@endpush

@section('content')
    {{-- Hero --}}
    <section class="hero-section">
        <div class="container">
        <h1 class="hero-title">Artikel Fitness & Kesehatan</h1>
        <p class="hero-subtitle">Dapatkan tips terbaru, panduan workout, dan inspirasi untuk mencapai tubuh ideal bersama Nuansa Gym</p>
        </div>
    </section>

    {{-- Search (GET → controller) --}}
    <section class="search-section">
        <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
            <form class="d-flex" action="{{ route('artikel.index') }}" method="GET">
                <input type="text" name="search" value="{{ request('search') }}"
                    class="form-control search-input"
                    placeholder="Cari artikel, tips workout, atau topik kesehatan...">
                <button class="search-btn ms-2" type="submit">
                <i class="fas fa-search me-2"></i>Cari
                </button>
                @if(request()->filled('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
            </form>
            </div>
        </div>
        </div>
    </section>

    {{-- Filter kategori via GET (controller) --}}
    <section class="filter-section">
        <div class="container text-center">
        @php
            $activeCat = request('category','all');
            $base = request()->except(['page']);
            $noCat = $base; unset($noCat['category']);
        @endphp
        <a class="filter-btn {{ $activeCat==='all' ? 'active' : '' }}"
            href="{{ url()->current() }}?{{ http_build_query($noCat) }}">Semua Artikel</a>
        <a class="filter-btn {{ $activeCat==='workout' ? 'active' : '' }}"
            href="{{ url()->current() }}?{{ http_build_query(array_merge($base,['category'=>'workout'])) }}">Workout</a>
        <a class="filter-btn {{ $activeCat==='nutrition' ? 'active' : '' }}"
            href="{{ url()->current() }}?{{ http_build_query(array_merge($base,['category'=>'nutrition'])) }}">Nutrisi</a>
        <a class="filter-btn {{ $activeCat==='motivation' ? 'active' : '' }}"
            href="{{ url()->current() }}?{{ http_build_query(array_merge($base,['category'=>'motivation'])) }}">Motivasi</a>
        <a class="filter-btn {{ $activeCat==='equipment' ? 'active' : '' }}"
            href="{{ url()->current() }}?{{ http_build_query(array_merge($base,['category'=>'equipment'])) }}">Equipment</a>
        <a class="filter-btn {{ $activeCat==='lifestyle' ? 'active' : '' }}"
            href="{{ url()->current() }}?{{ http_build_query(array_merge($base,['category'=>'lifestyle'])) }}">Lifestyle</a>
        </div>
    </section>

    {{-- Articles dari database --}}
    <section id="articles" class="py-5">
        <div class="container">
        <div class="row">
            @forelse($articles as $article)
            @php
                $img = $article->image_url ?? $article->featured_image ?? $article->thumbnail ?? $article->image ?? null;
                if ($img && !\Illuminate\Support\Str::startsWith($img, ['http://','https://'])) {
                try {
                    $img = \Illuminate\Support\Facades\Storage::exists($img)
                        ? \Illuminate\Support\Facades\Storage::url($img)
                        : asset('storage/'.$img);
                } catch (\Throwable $e) {
                    $img = asset('storage/'.$img);
                }
                }
                $img = $img ?? asset('images/article-placeholder.jpg');
                $date = optional($article->created_at)->format('d M Y');
                $excerpt = $article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content ?? ''), 140);
            @endphp

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="article-card h-100 d-flex flex-column">
                <div class="article-image position-relative">
                    <img src="{{ $img }}" alt="{{ $article->title }}">
                </div>
                <div class="article-content p-3 d-flex flex-column flex-grow-1">
                    <h3 class="article-title h5 mb-2">{{ $article->title }}</h3>
                    <p class="article-excerpt mb-3">{{ $excerpt }}</p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                    <span class="small"><i class="far fa-calendar me-2"></i>{{ $date }}</span>
                    <a href="{{ route('artikel.show', $article->slug) }}" class="read-more-btn">
                        Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                    </a>
                    </div>
                </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info">Belum ada artikel yang tersedia.</div>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if ($articles instanceof \Illuminate\Contracts\Pagination\Paginator)
            <div class="row mt-4">
            <div class="col-12 d-flex justify-content-center">
                {{ $articles->appends(request()->query())->links() }}
            </div>
            </div>
        @endif
        </div>
    </section>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/articel.js') }}"></script>
@endpush
