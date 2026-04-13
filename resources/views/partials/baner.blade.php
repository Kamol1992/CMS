<!-- HERO -->
<section class="hero text-center"
    style="background-image: url({{ ($baner && $baner->image ? asset('storage/'.$baner->image): 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80')}});">
    <img src="{{ ($baner && $baner->image ? asset('storage/'.$baner->image): 'https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80')}}"
    alt="{{ $baner->image_alt ? $baner->image->alt : $baner->title }}"
    class="visually-hidden"
    >
    <div>
        <h1>{{ $baner->title }}</h1>
        <p class="lead mb-4">{{ $baner->subtitle }}</p>
        @if ($baner->button_text)
            <a href="{{ $baner->button_url }}" class="btn btn-primary btn-lg px-4" role="button">{{ $baner->button_text }}</a>
        @endif
    </div>
</section>
