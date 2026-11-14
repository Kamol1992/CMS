
@extends('layouts.app')

@section('title', $post->seo_title ?? $post->title)
@section('meta_description', $post->seo_description ?? '')

@section('content')
<main class="blog-post-page">

    {{-- Nagłówek artykułu --}}
    <section class="post-header">
        <div class="container post-narrow">

            <nav class="post-breadcrumbs" aria-label="Okruszki nawigacyjne">
                <a href="{{ url('/') }}">Strona główna</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('blog.index') }}">Blog</a>
                <span aria-hidden="true">/</span>
                <span class="post-breadcrumb-current">
                    {{ $post->title }}
                </span>
            </nav>

            <span class="post-eyebrow">BLOG / ARTYKUŁ</span>

            <h1 class="post-title">
                {{ $post->title }}
            </h1>

            @if($post->seo_description)
                <p class="post-intro">
                    {{ $post->seo_description }}
                </p>
            @endif

            <div class="post-author-line">
                <div class="post-avatar" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($post->user->name ?? 'A', 0, 1)) }}
                </div>

                <div class="post-author-details">
                    <strong>{{ $post->user->name ?? 'Anonim' }}</strong>

                    <small>
                        @if($post->created_at)
                            Opublikowano
                            {{ $post->created_at->format('d.m.Y') }}
                        @endif
                    </small>
                </div>
            </div>

        </div>
    </section>

    {{-- Zdjęcie wyróżniające --}}
    @if($post->image)
        <div class="container post-cover-container">
            <img
                class="post-cover"
                src="{{ asset('storage/' . $post->image) }}"
                alt="{{ $post->title }}"
                fetchpriority="high"
            >
        </div>
    @endif

    {{-- Treść artykułu --}}
    <section class="post-main">
        <div class="container">
            <div class="row g-5">

                {{-- Panel boczny --}}
                <aside class="col-lg-3">
                    <div class="post-sidebar">

                        <span class="post-sidebar-label">
                            NAWIGACJA
                        </span>

                        <h2>Twój blog</h2>

                        <p>
                            Zapoznaj się z pozostałymi artykułami
                            i praktycznymi wskazówkami.
                        </p>

                        <a
                            href="{{ route('blog.index') }}"
                            class="post-sidebar-link"
                        >
                            <span aria-hidden="true">&larr;</span>
                            Wszystkie wpisy
                        </a>

                        <div class="post-sidebar-divider"></div>

                        <div class="post-sidebar-meta">
                            <span>Autor</span>
                            <strong>{{ $post->user->name ?? 'Anonim' }}</strong>
                        </div>

                        @if($post->created_at)
                            <div class="post-sidebar-meta">
                                <span>Data publikacji</span>
                                <strong>
                                    {{ $post->created_at->format('d.m.Y') }}
                                </strong>
                            </div>
                        @endif

                    </div>
                </aside>

                {{-- Główna treść --}}
                <article class="col-lg-8 post-article">

                    <div class="post-content">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    {{-- Informacja SEO dostępna w panelu redakcyjnym --}}
                    @if($post->seo_description)
                        <div class="post-seo-note">
                            <strong>Opis artykułu</strong>
                            <p>{{ $post->seo_description }}</p>
                        </div>
                    @endif

                    {{-- Udostępnianie --}}
                    <div class="post-share">
                        <div>
                            <strong>Podobał Ci się artykuł?</strong>
                            <span>Udostępnij go lub skopiuj link.</span>
                        </div>

                        <button
                            type="button"
                            class="btn btn-outline-primary btn-sm post-copy-button"
                            data-copy-url="{{ url()->current() }}"
                        >
                            <span aria-hidden="true">&#128279;</span>
                            Kopiuj link
                        </button>
                    </div>

                    {{-- Powrót do listy wpisów --}}
                    <div class="post-back">
                        <a href="{{ route('blog.index') }}" class="post-back-link">
                            <span aria-hidden="true">&larr;</span>
                            Powrót do wszystkich wpisów
                        </a>
                    </div>

                </article>

            </div>
        </div>
    </section>

</main>

{{-- Kopiowanie adresu bieżącego artykułu --}}
<script>
document.addEventListener('click', async function (event) {
    const button = event.target.closest('[data-copy-url]');

    if (!button) {
        return;
    }

    const url = button.dataset.copyUrl;
    const originalText = button.innerHTML;

    try {
        await navigator.clipboard.writeText(url);
        button.textContent = 'Skopiowano link';
    } catch (error) {
        window.prompt('Skopiuj adres artykułu:', url);
    }

    window.setTimeout(function () {
        button.innerHTML = originalText;
    }, 2000);
});
</script>
@endsection
