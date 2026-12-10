
@props(['card'])
<?php
// dd($card->styles);
?>


@if($card->is_active)

    @php
        $styles = $card->styles ?? [];
        // dd($card->styles);
        $cssVariables = [
            '--card-bg' => $styles['background_color'] ?? null,
            '--card-text' => $styles['text_color'] ?? null,
            '--card-text-align' => $styles['text_align'] ?? null,
            '--card-radius' => $styles['border_radius'] ?? null,
            '--card-padding' => $styles['padding'] ?? null,
            '--card-border' => $styles['border'] ?? null,
            '--card-border-color' => $styles['border_color'] ?? null,
            '--card-font-scale' => $styles['font_scale'] ?? null,
        ];

        $inlineStyles = collect($cssVariables)
            ->filter(fn($value) => filled($value))
            ->map(fn($value, $key) => "{$key}: {$value}")
            ->implode('; ');
    @endphp

    <article
        class="dynamic-card"
        @if($inlineStyles)
            style="{{ $inlineStyles }}"
        @endif
    >

        {{-- Zdjęcie --}}
        @if($card->image_path)

            <div class="dynamic-card__image">

                <img
                    src="{{ asset('storage/' . $card->image_path) }}"
                    alt="{{ $card->image_alt ?? $card->title }}"
                    loading="lazy"
                >

            </div>

        @endif

        <div class="dynamic-card__body">

            {{-- Ikona --}}
            @if($card->icon)

                <div class="dynamic-card__icon">
                    <i class="{{ $card->icon }}"></i>
                </div>

            @endif

            {{-- Podtytuł --}}
            @if($card->subtitle)

                <span class="dynamic-card__subtitle">
                    {{ $card->subtitle }}
                </span>

            @endif

            {{-- Tytuł --}}
            @if($card->title)

                <h3 class="dynamic-card__title">
                    {{ $card->title }}
                </h3>

            @endif

            {{-- Opis --}}
            @if($card->description)

                <div class="dynamic-card__description">
                    {!! nl2br(e($card->description)) !!}
                </div>

            @endif

            {{-- Link --}}
            @if($card->link_url)

                <a
                    href="{{ $card->link_url }}"
                    class="dynamic-card__link"
                    target="{{ $card->link_target ?: '_self' }}"
                    @if($card->link_target === '_blank')
                        rel="noopener noreferrer"
                    @endif
                >
                    {{ $card->link_label ?: 'Czytaj więcej' }}

                    <i class="bi bi-arrow-right"></i>
                </a>

            @endif

        </div>

    </article>

@endif
