{{-- Settings --}}
<div class="tab-pane fade" id="settings-{{ $section->id }}" role="tabpanel" aria-labelledby="settings-tab-{{ $section->id }}">
    <h6 class="fw-bold mb-3">Ustawienia sekcji</h6>
    {{-- AKCTIVE --}}
    <div class="form-check form-switch mb-4">
        <input type="hidden" name="is_active" value="0">
        <input class="form-check-input" type="checkbox" id="sectionActive{{ $section->id }}" name="is_active" value="1" @checked(old('is_active', $section->is_active))>
        <label class="form-check-label" for="sectionActive{{ $section->id }}">Sekcja aktywna</label>
    </div>
    {{-- ORDER --}}
    <div class="mb-3">
        <label for="sortOrder{{ $section->id }}" class="form-label">Kolejność wyświetlania</label>
        <input type="number" min="0" class="form-control" id="sortOrder{{ $section->id }}" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}" required>
        <small class="text-muted">Określa kolejność wyświetlania sekcji na stronie.</small>
    </div>
    <hr class="my-4">
    {{-- STYLE --}}
    <h6 class="fw-bold mb-3"><i class="bi bi-palette me-1"></i>Wygląd sekcji</h6>
    {{-- BACKGROUND-COLOR --}}
    <div class="mb-3">
        <label for="backgroundColor{{ $section->id }}" class="form-label">Kolor tła</label>
        <input type="color" class="form-control form-control-color" id="backgroundColor{{ $section->id }}" name="styles[background_color]" value="{{ old('styles.background_color',data_get($section->styles, 'background_color', '#ffffff')) }}">
    </div>
    {{-- BACKGROUND-IMAGE --}}
    <div class="mb-3">
        <label for="backgroundImage{{ $section->id }}" class="form-label">Obraz tła</label>
        {{-- Aktualne zdjęcie --}}
        @if(data_get($section->styles, 'background_image'))
            <div class="mb-3">
                <img src="{{ asset('storage/' . data_get($section->styles, 'background_image')) }}" alt="Aktualne tło sekcji" class="img-fluid rounded border" style="max-height: 180px;">
            </div>
        @endif
        {{-- Upload nowego zdjęcia --}}
        <input type="file" class="form-control" id="backgroundImage{{ $section->id }}" name="background_image" accept="image/*">
        <small class="text-muted">Wybierz zdjęcie, które będzie tłem sekcji. Maksymalny rozmiar: 5 MB.</small>
    </div>
    {{-- USUWANIE ZDJĘCIA --}}
    @if(data_get($section->styles, 'background_image'))
        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="removeBackgroundImage{{ $section->id }}" name="remove_background_image" value="1">
            <label class="form-check-label" for="removeBackgroundImage{{ $section->id }}">Usuń aktualne zdjęcie tła</label>
        </div>
    @endif
    {{-- TEXT-ALIGN --}}
    <div class="mb-3">
        <label for="textAlign{{ $section->id }}" class="form-label">Wyrównanie tekstu</label>
        <select class="form-select" id="textAlign{{ $section->id }}" name="styles[text_align]">
            @foreach([
                'left' => 'Do lewej',
                'center' => 'Do środka',
                'right' => 'Do prawej'
            ] as $value => $label)
                <option value="{{ $value }}" @selected(old('styles.text_align',data_get($section->styles, 'text_align', 'left')) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
    </div>
</div>
