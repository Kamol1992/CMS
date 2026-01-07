<?php
// dd($posts);
?>

@extends('layouts.app')

@section('title', 'Lista wpisów')

@section('content')
<div class="container my-5">
    <h1 class="mb-5 text-center fw-bold">Najnowsze wpisy</h1>

    <div class="row g-4">
        @foreach ($posts as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">

                    <!-- Obrazek wpisu -->
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}"
                             class="card-img-top img-fluid rounded-top"
                             alt="{{ $post->image_alt ?? $post->title }}">
                    @else
                        <img src="https://via.placeholder.com/600x400?text=Brak+obrazka"
                             class="card-img-top img-fluid rounded-top"
                             alt="Brak obrazka">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <!-- Tytuł -->
                        <h5 class="card-title fw-bold">
                            <a href="{{ route('blog.show', $post->url ?: Str::slug($post->title)) }}"
                               class="text-decoration-none text-dark">
                                {{ $post->title }}
                            </a>
                        </h5>

                        <!-- Krótki opis -->
                        <p class="card-text text-muted mb-3">
                            {{ Str::limit($post->excerpt, 120) }}
                        </p>

                        <!-- Meta -->
                        <small class="text-muted mb-3">
                            Autor: {{ $post->user->name ?? 'Anonim' }} <br>
                            Opublikowano: {{ $post->created_at->format('d.m.Y') }}
                        </small>

                        <!-- Link -->
                        <div class="mt-auto">
                            <a href="{{ route('blog.show', $post->url ?: Str::slug($post->title)) }}"
                               class="btn btn-outline-primary w-100">
                                Czytaj dalej →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Paginacja -->
    <div class="d-flex justify-content-center mt-5">
        {{ $posts->links() }}
    </div>
</div>
@endsection


