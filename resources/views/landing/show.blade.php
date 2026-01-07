<?php
echo $page->title;
// dd($page);
?>
@extends('layouts.app')

@section('title', $page->title)

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Tytuł wpisu -->
            <h1 class="mb-3">{{ $page->title }}</h1>

            <!-- Meta informacje -->
            <div class="text-muted mb-4">
                <small>
                    Autor: {{ $page->user->name ?? 'Anonim' }} |
                    Opublikowano: {{ $page->created_at->format('d.m.Y') }}
                </small>
            </div>

            <!-- Obrazek wyróżniający (opcjonalnie) -->
            @if(isset($page->image))
                <img src="{{ asset('storage/' . $page->image) }}"
                     class="img-fluid rounded mb-4"
                     alt="{{ $page->title }}">
            @endif

            <!-- Treść wpisu -->
            <div class="mb-5">
                {!! nl2br(e($page->content)) !!}
            </div>

            <!-- SEO sekcja (opcjonalnie) -->
            @if($page->seo_description)
                <div class="alert alert-info">
                    <strong>Opis SEO:</strong> {{ $page->seo_description }}
                </div>
            @endif

            <!-- Powrót do listy -->
            <div class="mt-4">
                <a href="{{ route('blog.index') }}" class="btn btn-outline-primary">
                    ← Powrót do listy wpisów
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

