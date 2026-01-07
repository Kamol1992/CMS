<?php
echo $post->title;
// dd($post);
?>
@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Tytuł wpisu -->
            <h1 class="mb-3">{{ $post->title }}</h1>

            <!-- Meta informacje -->
            <div class="text-muted mb-4">
                <small>
                    Autor: {{ $post->user->name ?? 'Anonim' }} |
                    Opublikowano: {{ $post->created_at->format('d.m.Y') }}
                </small>
            </div>

            <!-- Obrazek wyróżniający (opcjonalnie) -->
            @if(isset($post->image))
                <img src="{{ asset('storage/' . $post->image) }}"
                     class="img-fluid rounded mb-4"
                     alt="{{ $post->title }}">
            @endif

            <!-- Treść wpisu -->
            <div class="mb-5">
                {!! nl2br(e($post->content)) !!}
            </div>

            <!-- SEO sekcja (opcjonalnie) -->
            @if($post->seo_description)
                <div class="alert alert-info">
                    <strong>Opis SEO:</strong> {{ $post->seo_description }}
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

