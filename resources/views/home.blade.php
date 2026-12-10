@extends('layouts.app')

@section('title', $home->seo_title ?? 'Strona Główna')

@section('content')

@include('partials.baner')

{{-- SERVICES --}}
<main class="main-container" style="
    '--main-bg:{{ $globalSettings['main']['styles']['background_color'] ?? '' }};
    --main-color: {{ $globalSettings['main']['styles']['font_color'] ?? '' }};'
    --main-font-family: {{ $globalSettings['main']['styles']['font_family'] ?? 'inherit' }};
    --main-font-scale: {{ $globalSettings['main']['styles']['font_size'] ?? '' }};
    {{ $globalSettings['main']['value'] ? 'background-image: url(' . asset('storage/' . $globalSettings['main']['value']) . ');
        background-size: cover;
        ' : '' }}
    ">
    @foreach($sections as $section)
        <x-section :section="$section" />
    @endforeach
    @if($latestPosts->isNotEmpty())
        <section id="blog" class="section-padding blog-section">
            <div class="container">
                <div class="section-top">
                    <div>
                        <span class="eyebrow">WIEDZA I INSPIRACJE</span>
                        <h3>Najnowsze artykuły</h3>
                    </div>
                    <a href="{{ route('blog.index') }}" class="text-link">Więcej artykułów<i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="row g-4">
                    @foreach($latestPosts as $post)
                        <div class="col-md-4">
                            <x-blog-card :post="$post" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @endsection
</main>

