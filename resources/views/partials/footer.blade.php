
<?php
// dd($footer);
?>

@php
    $active = $footer->filter(function($item) {
        return(
        $item->is_active === 1 ||
        !empty($item->title) ||
        !empty($item->text) ||
        !empty($item->image_path) ||
        !empty($item->image_alt)
        );
    });

    $count = $active->count();

    // Ustal szerokość kolumny w zależności od liczby aktywnych sekcji
    $col = match($count) {
        1 => 'col-md-6',   // jedna sekcja – szeroka i wyśrodkowana
        2 => 'col-md-4',   // dwie sekcje – ładnie wyśrodkowane
        default => 'col-md-4', // trzy sekcje – klasyczny układ 3 kolumn
    };
@endphp

<footer class="footer-section text-light py-5 mt-5" style="
        --footer-bg: {{ $footer_styles->styles['background_color'] ?? '' }};
        --footer-color: {{ $footer_styles->styles['font_color'] ?? '' }};
        --footer-scale: {{ $footer_styles->styles['font_size'] ?? '' }};
        --footer-font-family: {{ $footer_styles->styles['font_family'] ?? '' }};
        {{ $footer_styles->value ? 'background-image: url(' . asset('storage/' . $footer_styles->value) . ');
        background-size: cover;
        ' : ''}}
        ">
    <div class="container">
        <div class="row justify-content-center">

            @foreach ($active as $item)
                <div class="{{ $col }} mb-4 text-center">
                    @if($item->image_path)
                        <img src="{{ asset('storage/' . $item->image_path) }}"
                             alt="{{ $item->image_alt }}"
                             class="img-fluid mb-3"
                             style="max-height: 120px;">
                    @endif
                    @if($item->title)
                        <h5 class="fw-bold mb-3">{{ $item->title }}</h5>
                    @endif
                    @if($item->text)
                        <div class="">
                            {!! $item->text !!}
                        </div>
                    @endif

                </div>
            @endforeach

        </div>

        <div class="text-center text-secondary mt-4 pt-3 border-top border-secondary">
            <small>&copy; {{ date('Y') }} {{ __('footer.footer_corporate') }}</small>
        </div>
    </div>
</footer>

{{--
<footer class="text-center">
    <div class="container">
        <p class="mb-0">© 2024 LaravelSite — Wszystkie prawa zastrzeżone</p>
    </div>
</footer> --}}
