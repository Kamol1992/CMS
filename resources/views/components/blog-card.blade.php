@props(['post'])

<article class="blog-card">
    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" loading="lazy">
    <div>
        <span>{{ $post->created_at->format('d.m.Y') }}</span>
        <h3>{{ $post->title }}</h3>
        <a href="{{ route('blog.show', $post) }}">
            Czytaj więcej
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</article>
