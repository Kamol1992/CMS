@props(['post'])

<article class="blog-card">
    <a class="blog-list-card__image" href="{{ route('blog.show', $post->url ?: \Illuminate\Support\Str::slug($post->title)) }}">
        @if($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->image_alt ?? $post->title }}" loading="lazy">
        @else
            <div class="blog-list-image-placeholder"><i class="bi bi-image" aria-hidden="true"></i><span>Brak zdjęcia</span></div>
        @endif
    </a>

    <div class="blog-card-content">
        <span class="blog-card-meta">
            {{ $post->created_at->format('d.m.Y') }}
        </span>

        <h3>{{ $post->title }}</h3>

        <a href="{{ route('blog.show', $post) }}">
            Czytaj więcej
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</article>
