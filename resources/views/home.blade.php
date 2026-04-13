@extends('layouts.app')

@section('title', $home->seo_title ?? "Strona Główna")

@section('content')

{{-- <?php
// dd($baner);
?> --}}

@include('partials.baner');
<!-- ABOUT -->
<section id="about" class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">{{ $home->title }}</h2>
        <p class="lead text-muted">
           {!! $home->content !!}
        </p>
    </div>
</section>

<!-- SERVICES -->
<section id="services" class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold text-center mb-5">Nasze usługi</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded service-card text-center">
                    <div class="mb-3"><i class="bi bi-laptop fs-1 text-primary"></i></div>
                    <h4>Projektowanie stron</h4>
                    <p>Nowoczesne, responsywne i szybkie strony internetowe.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 bg-white rounded service-card text-center">
                    <div class="mb-3"><i class="bi bi-code-slash fs-1 text-primary"></i></div>
                    <h4>Programowanie</h4>
                    <p>Tworzymy aplikacje webowe w Laravelu i innych technologiach.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 bg-white rounded service-card text-center">
                    <div class="mb-3"><i class="bi bi-bar-chart fs-1 text-primary"></i></div>
                    <h4>Marketing</h4>
                    <p>Pomagamy rozwijać Twój biznes w internecie.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Chcesz rozpocząć współpracę?</h2>
        <p class="lead mb-4">Skontaktuj się z nami, a przygotujemy ofertę dopasowaną do Twoich potrzeb.</p>
        <a href="#contact" class="btn btn-success btn-lg">Skontaktuj się</a>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="py-5 bg-dark text-light">
    <div class="container">
        <h2 class="fw-bold text-center mb-4">Kontakt</h2>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <p>Email: kontakt@twojastrona.pl</p>
                <p>Telefon: +48 123 456 789</p>
                <p>Adres: Poznań, Polska</p>
            </div>
        </div>
    </div>
</section>

@endsection
