@extends('layouts.app')

@section('title', 'Lista wpisów')

@section('content')
<main class="blog-list-page">
    <section class="blog-list-hero">
        <div class="container">
            <span class="blog-list-eyebrow blog-list-eyebrow--light">WIEDZA I INSPIRACJE</span>
            <h1>Blog o technologiach <span>i internecie.</span></h1>
            <p>Poradniki, inspiracje i praktyczna wiedza o projektowaniu stron, programowaniu i marketingu online.</p>
            <nav class="blog-list-breadcrumb" aria-label="Ścieżka nawigacji">
                <a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Blog</span>
            </nav>
        </div>
    </section>

    @if($posts->count())
        @php($featuredPost = $posts->first())
        <section class="blog-list-featured-section">
            <div class="container">
                <div class="blog-list-section-heading">
                    <span class="blog-list-eyebrow">NA POCZĄTEK</span>
                    <h2>Wyróżniony artykuł</h2>
                </div>
                <article class="blog-list-featured row g-0">
                    <div class="col-lg-6">
                        <a class="blog-list-featured__image" href="{{ route('blog.show', $featuredPost->url ?: \Illuminate\Support\Str::slug($featuredPost->title)) }}">
                            @if($featuredPost->image)
                                <img src="{{ asset('storage/' . $featuredPost->image) }}" alt="{{ $featuredPost->image_alt ?? $featuredPost->title }}">
                            @else
                                <div class="blog-list-image-placeholder"><i class="bi bi-image" aria-hidden="true"></i><span>Brak zdjęcia</span></div>
                            @endif
                        </a>
                    </div>
                    <div class="col-lg-6 blog-list-featured__copy">
                        <span class="blog-list-eyebrow">ARTYKUŁ · {{ $featuredPost->created_at->format('d.m.Y') }}</span>
                        <h2>{{ $featuredPost->title }}</h2>
                        <p>{{ \Illuminate\Support\Str::limit($featuredPost->excerpt, 190) }}</p>
                        <span class="blog-list-featured__author">Autor: {{ $featuredPost->user->name ?? 'Anonim' }}</span>
                        <a class="btn btn-primary" href="{{ route('blog.show', $featuredPost->url ?: \Illuminate\Support\Str::slug($featuredPost->title)) }}">Przeczytaj artykuł <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
                    </div>
                </article>
            </div>
        </section>
    @endif

    <section class="blog-list-listing-section">
        <div class="container">
            <div class="blog-list-section-heading">
                <span class="blog-list-eyebrow">ODKRYWAJ WIĘCEJ</span>
                <h2>Wszystkie artykuły</h2>
            </div>
            @if($posts->count())
                <div class="row g-4">
                    @foreach($posts as $post)
                        <div class="col-md-6 col-xl-4">
                            <article class="blog-list-card">
                                <a class="blog-list-card__image" href="{{ route('blog.show', $post->url ?: \Illuminate\Support\Str::slug($post->title)) }}">
                                    @if($post->image)
                                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->image_alt ?? $post->title }}" loading="lazy">
                                    @else
                                        <div class="blog-list-image-placeholder"><i class="bi bi-image" aria-hidden="true"></i><span>Brak zdjęcia</span></div>
                                    @endif
                                </a>
                                <div class="blog-list-card__body">
                                    <span class="blog-list-eyebrow">ARTYKUŁ</span>
                                    <h3><a href="{{ route('blog.show', $post->url ?: \Illuminate\Support\Str::slug($post->title)) }}">{{ $post->title }}</a></h3>
                                    <p>{{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}</p>
                                    <div class="blog-list-card__meta">{{ $post->created_at->format('d.m.Y') }} · {{ $post->user->name ?? 'Anonim' }}</div>
                                    <a class="blog-list-card__link" href="{{ route('blog.show', $post->url ?: \Illuminate\Support\Str::slug($post->title)) }}">Czytaj artykuł <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                @if($posts->hasPages())
                    <nav class="blog-list-pagination" aria-label="Paginacja artykułów">
                        {{ $posts->links() }}
                    </nav>
                @endif
            @else
                <div class="blog-list-empty"><i class="bi bi-journal-text" aria-hidden="true"></i><p>Nie ma jeszcze opublikowanych artykułów.</p></div>
            @endif
        </div>
    </section>
</main>
@endsection
