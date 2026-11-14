@extends('layouts.app')

@section('title', $home->seo_title ?? 'Strona Główna')

@section('content')

@include('partials.baner')

{{-- ABOUT --}}
<section id="about" class="why-section section-padding">
    <div class="container">

        <div class="section-heading text-center">
            <span class="eyebrow">O NAS</span>
            <h2>{{ $home->title }}</h2>
            <span class="heading-line"></span>
        </div>

        <div class="about-content">
            {!! $home->content !!}
        </div>

        <div class="row g-4 mt-5">

            <div class="col-sm-6 col-lg-3">
                <div class="feature-card">
                    <i class="bi bi-sliders"></i>
                    <h3>Indywidualne podejście</h3>
                    <p>Każdy projekt dopasowujemy do potrzeb klienta.</p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="feature-card">
                    <i class="bi bi-gear"></i>
                    <h3>Nowoczesne technologie</h3>
                    <p>Korzystamy ze sprawdzonych rozwiązań.</p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="feature-card">
                    <i class="bi bi-chat-dots"></i>
                    <h3>Stałe wsparcie</h3>
                    <p>Pomagamy również po zakończeniu projektu.</p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="feature-card">
                    <i class="bi bi-clock-history"></i>
                    <h3>Terminowość</h3>
                    <p>Realizujemy projekty zgodnie z harmonogramem.</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- SERVICES --}}
<section id="services" class="section-padding services-section">

    <div class="container">

        <div class="section-heading text-center">
            <span class="eyebrow">CO ROBIMY</span>
            <h2>Nasze usługi</h2>
            <p>
                Pomagamy firmom rozwijać się dzięki przemyślanym
                rozwiązaniom cyfrowym.
            </p>
            <span class="heading-line"></span>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <article class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-laptop"></i>
                    </div>

                    <h3>Projektowanie stron</h3>

                    <p>
                        Nowoczesne, responsywne witryny dopasowane
                        do Twojej marki.
                    </p>

                    #contact
                        Czytaj więcej
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </article>
            </div>

            <div class="col-md-4">
                <article class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-code-slash"></i>
                    </div>

                    <h3>Programowanie</h3>

                    <p>
                        Dedykowane aplikacje webowe,
                        integracje oraz systemy Laravel.
                    </p>

                    #contact
                        Czytaj więcej
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </article>
            </div>

            <div class="col-md-4">
                <article class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>

                    <h3>Marketing Internetowy</h3>

                    <p>
                        SEO, analityka oraz strategie zwiększające
                        widoczność firmy.
                    </p>

                    #contact
                        Czytaj więcej
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </article>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<section class="stats-section">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-lg-3">
                <div class="stat">
                    <i class="bi bi-folder-check"></i>
                    <strong>50+</strong>
                    <span>Projektów</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat">
                    <i class="bi bi-people"></i>
                    <strong>30+</strong>
                    <span>Klientów</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat">
                    <i class="bi bi-calendar-check"></i>
                    <strong>5+</strong>
                    <span>Lat doświadczenia</span>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat">
                    <i class="bi bi-heart"></i>
                    <strong>100%</strong>
                    <span>Zaangażowania</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="eyebrow">
                    POROZMAWIAJMY
                </span>
                <h2>
                    Gotowy na współpracę?
                </h2>
                <p>
                    Opowiedz nam o swoim projekcie,
                    a wspólnie przygotujemy rozwiązanie.
                </p>
                #contact
                    Skontaktuj się
                </a>
            </div>
            <div class="col-lg-5 text-center">
                <div class="cta-illustration">
                    <i class="bi bi-window-stack"></i>
                    <i class="bi bi-code-slash"></i>
                </div>
            </div>
        </div>
    </div>
</section>
<section>
    @foreach($latestPosts as $post)
        <div class="col-md-4">
            <x-blog-card :post="$post" />
        </div>
    @endforeach
</section>


@endsection
