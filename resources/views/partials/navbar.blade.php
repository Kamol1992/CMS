{{-- <?php
?>
<!-- NEW MULTI-LEVEL MENU -->
<nav class="pure-menu">
    <ul class="menu">
        @if(!empty($globalSettings['logo']))
        <img
            src="{{ asset('storage/' . $globalSettings['logo']) }}"
            alt="Logo strony"
            style="max-height: 60px;"
        >
        @endif
        @foreach ($menu_items as $item)
            @include('components.menu-item', ['item' => $item])
        @endforeach
    </ul>
</nav> --}}


<header class="site-header sticky-top"  style="
        --navbar-bg:{{ $navbar->styles['background_color'] ?? '' }};
        --navbar-color: {{ $navbar->styles['font_color'] ?? '' }};
        {{ $navbar->value ? 'background-image: url(' . asset('storage/' . $navbar->value) . ');
        background-size: cover;
        ' : '' }}
        ">

    <nav class="navbar navbar-expand-lg navbar-light" aria-label="Nawigacja główna">
        <div class="container">
            {{-- Logo --}}
            <a class="navbar-brand" href="{{ url('/') }}" aria-label="Strona główna">
                @if (!empty($globalSettings['logo']['value']))
                    <img src="{{ asset('storage/' . $globalSettings['logo']['value']) }}" alt="Logo strony" class="navbar-logo" style="--logo-width: {{ ($globalSettings['logo']['styles']['width'] ?? '3').'rem' }}; }};">
                @else
                    <span class="brand-mark">A<span>.</span></span>
                @endif
            </a>

            {{-- Przycisk mobilnego menu --}}
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNav"
                aria-controls="mainNav"
                aria-expanded="false"
                aria-label="Rozwiń menu"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Menu --}}
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto gap-lg-3" style="
                    --navbar-font-family: {{ $navbar->styles['font_family'] ?? 'inherit' }};
                    --navbar-font-scale: {{ $navbar->styles['font_size'] ?? '' }};
                    ">
                    @foreach ($menu_items as $item)
                        @include('components.menu-item', [
                            'item' => $item
                        ])
                    @endforeach
                </ul>
                {{-- Przycisk CTA --}}
                <a class="btn btn-primary btn-sm nav-cta" href="{{ url('/kontakt') }}">
                    Skontaktuj się
                    <i class="bi bi-arrow-up-right ms-1"></i>
                </a>

            </div>
        </div>
    </nav>
</header>



