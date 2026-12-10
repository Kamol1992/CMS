
@props(['section'])

@if($section->is_active)

    @php
        $styles = $section->styles ?? [];

        $cssVariables = [
            '--section-bg' => $styles['background_color'] ?? null,
            '--section-text' => $styles['text_color'] ?? null,
            '--section-padding-top' => $styles['padding_top'] ?? null,
            '--section-padding-bottom' => $styles['padding_bottom'] ?? null,
        ];

        $inlineStyles = collect($cssVariables)
            ->filter(fn($value) => filled($value))
            ->map(fn($value, $key) => "{$key}: {$value}")
            ->implode('; ');

        if (!empty($styles['background_image'])) {
            $inlineStyles .= '; background-image: url("' .
                asset('storage/' . $styles['background_image']) . '")';
        }
    @endphp

    <section
        id="section-{{ $section->id }}"
        class="dynamic-section dynamic-section--{{ $section->type }}"
        @if($inlineStyles)
            style="{{ $inlineStyles }}"
        @endif
    >

        <div class="dynamic-section__container">

            {{-- Nagłówek sekcji --}}
            @if($section->title || $section->subtitle)

                <div class="dynamic-section__heading">

                    @if($section->subtitle)
                        <span class="dynamic-section__subtitle">
                            {{ $section->subtitle }}
                        </span>
                    @endif

                    @if($section->title)
                        <h2 class="dynamic-section__title">
                            {{ $section->title }}
                        </h2>
                    @endif

                </div>

            @endif

            {{-- Treść sekcji --}}
            @if($section->content)

                <div class="dynamic-section__content">
                    {!! nl2br(e($section->content)) !!}
                </div>

            @endif

            {{-- Karty --}}
            @if($section->type === 'cards' && $section->cards->isNotEmpty())

                <div class="dynamic-section__cards">

                    @foreach($section->cards as $card)

                        <x-section-card :card="$card" />

                    @endforeach

                </div>

            @endif

        </div>

    </section>

@endif
