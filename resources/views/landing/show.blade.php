@extends('layouts.app')

@section('title', $page->seo_title ?? $page->title)
@section('meta_description', $page->seo_description ?? '')

@section('content')
<main class="main-container subpage" style="
    '--main-bg:{{ $globalSettings['main']['styles']['background_color'] ?? '' }};
    --main-color: {{ $globalSettings['main']['styles']['font_color'] ?? '' }};'
    --main-font-family: {{ $globalSettings['main']['styles']['font_family'] ?? 'inherit' }};
    --main-font-scale: {{ $globalSettings['main']['styles']['font_size'] ?? '' }};
    ">
    <section class="subpage-hero">
        <div class="container">
            <div class="subpage-hero__inner">
                <span class="subpage-hero__eyebrow">{{ $page->title }}</span>
                <h1 class="subpage-hero__title">{{ $page->title }}</h1>
                @if(!empty($page->seo_description))
                    <p class="subpage-hero__description">{{ $page->seo_description }}</p>
                @endif
                <nav class="subpage-breadcrumbs" aria-label="Ścieżka nawigacji">
                    <a href="{{ url('/') }}">Strona główna</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $page->title }}</span>
                </nav>
            </div>
        </div>
    </section>

    <section class="subpage-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <div class="subpage-content__heading">
                        <span class="subpage-eyebrow">POZNAJ NASZĄ OFERTĘ</span>
                        <h2>{{ $page->title }}</h2>
                        <span class="subpage-heading-line"></span>
                    </div>
                    @if(!empty($page->image))
                        <figure class="subpage-featured">
                            <img src="{{ asset('storage/' . $page->image) }}" alt="{{ $page->title }}" loading="lazy">
                        </figure>
                    @endif
                    <article class="subpage-article">
                        <div class="subpage-article__body">{!! nl2br(e($page->content ?? '')) !!}</div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="subpage-cta">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="subpage-eyebrow">POROZMAWIAJMY</span>
                    <h2>Masz pomysł na projekt?</h2>
                    <p>Opowiedz nam o swoich potrzebach. Wspólnie znajdziemy rozwiązanie dopasowane do Twojego biznesu.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ url('/#contact') }}" class="btn btn-primary subpage-cta__button">Skontaktuj się z nami <i class="bi bi-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
