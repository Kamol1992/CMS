<div class="tab-panel fade show active" id="text-{{ $section->id }}" role="tabpanel" aria-labelledby="text-tab-{{ $section->id }}">
    <h6 class="fw-bold mb-3"><i class="bi bi-text-paragraph me-1"></i>Treść sekcji</h6>
    {{-- DESCRIPTION --}}
    <div class="mb-3">
        <label for="sectionText{{ $section->id }}" class="form-label">Text</label>
        <textarea class="form-control" id="sectionText{{ $section->id }}" name="description" rows="7" placeholder="Wprowadź treść sekcji...">{{ old('description', $section->description) }}</textarea>
    </div>
    <hr class="my-4">
    {{-- WYGLĄD --}}
    <h6 class="fw-bold mb-3"><i class="bi bi-palette me-1"></i>Wygląd sekcji</h6>
    {{-- KOLOR TŁA --}}
    <div class="mb-3">
        <label for="backgroundColor{{ $section->id }}" class="form-label">Kolor tła</label>
        <input type="color" class="form-control form-control-color" id="backgroundColor{{ $section->id }}" name="styles[background_color]" value="{{ old('styles.background_color',data_get($section->styles, 'background_color', '#ffffff')) }}">
    </div>
    {{-- WYRÓWNANIE --}}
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
