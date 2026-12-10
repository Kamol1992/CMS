
<hr>

{{-- NAGŁÓWEK LISTY KART --}}
<div class="d-flex justify-content-between align-items-center mt-4 mb-3">
    <div>
        <h6 class="fw-bold mb-1">Karty w sekcji</h6>
        <small class="text-muted">Dodawaj, edytuj i usuwaj poszczególne karty.</small>
    </div>
    <button type="button" class="btn btn-primary btn-sm" id="addCard{{ $section->id }}"><i class="bi bi-plus-lg me-1"></i>Dodaj kartę</button>
</div>

{{-- LISTA KART --}}
<div id="cardsContainer{{ $section->id }}">
    @forelse($section->cards as $index => $card)
        <div class="card border mb-3 section-card-item">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-card-text me-2"></i>Karta #{{ $index + 1 }}</strong>
                <button type="button" class="btn btn-sm btn-outline-danger remove-card"><i class="bi bi-trash"></i>Usuń</button>
            </div>
            <div class="card-body">
                {{-- ID ISTNIEJĄCEJ KARTY --}}
                <input type="hidden" name="cards[{{ $index }}][id]" value="{{ $card->id }}">

                {{-- TYTUŁ --}}
                <div class="mb-3">
                    <label class="form-label">Tytuł</label>
                    <input type="text" class="form-control" name="cards[{{ $index }}][title]" value="{{ old("cards.$index.title", $card->title) }}" placeholder="Tytuł karty">
                </div>

                {{-- PODTYTUŁ --}}
                <div class="mb-3">
                    <label class="form-label">Podtytuł</label>
                    <input type="text" class="form-control" name="cards[{{ $index }}][subtitle]" value="{{ old("cards.$index.subtitle", $card->subtitle) }}" placeholder="Podtytuł karty">
                </div>

                {{-- OPIS --}}
                <div class="mb-3">
                    <label class="form-label">Opis</label>
                    <textarea class="form-control" name="cards[{{ $index }}][description]" rows="3" placeholder="Opis karty...">{{ old("cards.$index.description", $card->description) }}</textarea>
                </div>

                <div class="row">
                    {{-- IKONA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ikona</label>

                        <input
                            type="text"
                            class="form-control"
                            name="cards[{{ $index }}][icon]"
                            value="{{ old("cards.$index.icon", $card->icon) }}"
                            placeholder="np. bi bi-house"
                        >

                        <small class="text-muted">
                            Możesz użyć klasy ikony Bootstrap Icons.
                        </small>
                    </div>

                    {{-- LINK URL --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Link URL</label>

                        <input
                            type="url"
                            class="form-control"
                            name="cards[{{ $index }}][link_url]"
                            value="{{ old("cards.$index.link_url", $card->link_url) }}"
                            placeholder="https://example.com"
                        >
                    </div>

                </div>

                {{-- ZDJĘCIE --}}
                <div class="mb-3">
                    <label class="form-label">Zdjęcie</label>

                    @if($card->image_path)
                        <div class="mb-2">
                            <img
                                src="{{ asset('storage/' . $card->image_path) }}"
                                alt="{{ $card->image_alt }}"
                                style="max-width: 150px; max-height: 100px; object-fit: cover;"
                                class="rounded border"
                            >
                        </div>
                    @endif

                    <input
                        type="file"
                        class="form-control"
                        name="cards[{{ $index }}][image]"
                        accept="image/*"
                    >

                    <small class="text-muted">
                        Pozostaw puste, aby zachować dotychczasowe zdjęcie.
                    </small>
                </div>

                {{-- TEKST ALTERNATYWNY --}}
                <div class="mb-3">
                    <label class="form-label">Tekst alternatywny zdjęcia</label>

                    <input
                        type="text"
                        class="form-control"
                        name="cards[{{ $index }}][image_alt]"
                        value="{{ old("cards.$index.image_alt", $card->image_alt) }}"
                        placeholder="Opis zdjęcia"
                    >
                </div>

                <hr>

                {{-- USTAWIENIA CSS --}}
                <h6 class="fw-semibold mb-3">
                    <i class="bi bi-palette me-1"></i>
                    Ustawienia CSS
                </h6>

                <div class="row">

                    {{-- KOLOR TŁA --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kolor tła</label>

                        <input
                            type="color"
                            class="form-control form-control-color"
                            name="cards[{{ $index }}][styles][background_color]"
                            value="{{ data_get($card->styles, 'background_color', '#ffffff') }}"
                        >
                    </div>

                    {{-- KOLOR TEKSTU --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kolor tekstu</label>

                        <input
                            type="color"
                            class="form-control form-control-color"
                            name="cards[{{ $index }}][styles][text_color]"
                            value="{{ data_get($card->styles, 'text_color', '#172233') }}"
                        >
                    </div>

                    {{-- WYRÓWNANIE --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Wyrównanie tekstu</label>

                        <select
                            class="form-select"
                            name="cards[{{ $index }}][styles][text_align]"
                        >
                            @foreach([
                                'left' => 'Do lewej',
                                'center' => 'Do środka',
                                'right' => 'Do prawej',
                            ] as $value => $label)

                                <option
                                    value="{{ $value }}"
                                    @selected(data_get($card->styles, 'text_align', 'left') === $value)
                                >
                                    {{ $label }}
                                </option>

                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Font-scale</label>
                        <input type="text" min="0" max="100" class="form-control" name="cards[{{ $index }}][styles][font_scale]" value="{{ data_get($card->styles, 'font_scale', '1') }}">
                    </div>

                    {{-- BORDER --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Border</label>
                        <input type="text" min="0" max="100" class="form-control" name="cards[{{ $index }}][styles][border]" value="{{ data_get($card->styles, 'border', '0px') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Border Color</label>
                        <input type="color" min="0" max="100" class="form-control" name="cards[{{ $index }}][styles][border_color]" value="{{ data_get($card->styles, 'border_color', '#e8edf4') }}">
                    </div>
                    {{-- ZAOKRĄGLENIE --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Zaokrąglenie rogów</label>
                        <input type="text" min="0" max="100" class="form-control" name="cards[{{ $index }}][styles][border_radius]" value="{{ data_get($card->styles, 'border_radius', '10px') }}">
                    </div>

                    {{-- PADDING --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Odstęp wewnętrzny (padding)</label>
                        <input type="text" class="form-control" name="cards[{{ $index }}][styles][padding]" value="{{ data_get($card->styles, 'padding', '20px') }}" placeholder="np. 20px">
                    </div>

                </div>

            </div>
        </div>

    @empty

        <div class="alert alert-light border text-center empty-cards-message">
            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
            Ta sekcja nie posiada jeszcze żadnych kart.
            <br>
            Kliknij „Dodaj kartę”, aby utworzyć pierwszą.
        </div>

    @endforelse

</div>

{{-- SZABLON NOWEJ KARTY --}}
<template id="cardTemplate{{ $section->id }}">

    <div class="card border mb-3 section-card-item">

        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <strong>
                <i class="bi bi-card-text me-2"></i>
                Nowa karta
            </strong>

            <button
                type="button"
                class="btn btn-sm btn-outline-danger remove-card"
            >
                <i class="bi bi-trash"></i>
                Usuń
            </button>
        </div>

        <div class="card-body">

            {{-- TYTUŁ --}}
            <div class="mb-3">
                <label class="form-label">Tytuł</label>

                <input
                    type="text"
                    class="form-control"
                    name="cards[__INDEX__][title]"
                    placeholder="Tytuł karty"
                >
            </div>

            {{-- PODTYTUŁ --}}
            <div class="mb-3">
                <label class="form-label">Podtytuł</label>

                <input
                    type="text"
                    class="form-control"
                    name="cards[__INDEX__][subtitle]"
                    placeholder="Podtytuł karty"
                >
            </div>

            {{-- OPIS --}}
            <div class="mb-3">
                <label class="form-label">Opis</label>

                <textarea
                    class="form-control"
                    name="cards[__INDEX__][description]"
                    rows="3"
                    placeholder="Opis karty..."
                ></textarea>
            </div>

            <div class="row">

                {{-- IKONA --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Ikona</label>

                    <input
                        type="text"
                        class="form-control"
                        name="cards[__INDEX__][icon]"
                        placeholder="np. bi bi-house"
                    >
                </div>

                {{-- LINK URL --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Link URL</label>

                    <input
                        type="url"
                        class="form-control"
                        name="cards[__INDEX__][link_url]"
                        placeholder="https://example.com"
                    >
                </div>

            </div>

            {{-- ZDJĘCIE --}}
            <div class="mb-3">
                <label class="form-label">Zdjęcie</label>

                <input
                    type="file"
                    class="form-control"
                    name="cards[__INDEX__][image]"
                    accept="image/*"
                >
            </div>

            {{-- TEKST ALTERNATYWNY --}}
            <div class="mb-3">
                <label class="form-label">Tekst alternatywny zdjęcia</label>

                <input
                    type="text"
                    class="form-control"
                    name="cards[__INDEX__][image_alt]"
                    placeholder="Opis zdjęcia"
                >
            </div>

            <hr>

            {{-- USTAWIENIA CSS --}}
            <h6 class="fw-semibold mb-3">
                <i class="bi bi-palette me-1"></i>
                Ustawienia CSS
            </h6>

            <div class="row">

                {{-- KOLOR TŁA --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kolor tła</label>

                    <input
                        type="color"
                        class="form-control form-control-color"
                        name="cards[__INDEX__][styles][background_color]"
                        value="#ffffff"
                    >
                </div>

                {{-- KOLOR TEKSTU --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kolor tekstu</label>

                    <input
                        type="color"
                        class="form-control form-control-color"
                        name="cards[__INDEX__][styles][text_color]"
                        value="#172233"
                    >
                </div>

                {{-- WYRÓWNANIE --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Wyrównanie tekstu</label>

                    <select
                        class="form-select"
                        name="cards[__INDEX__][styles][text_align]"
                    >
                        <option value="left">Do lewej</option>
                        <option value="center">Do środka</option>
                        <option value="right">Do prawej</option>
                    </select>
                </div>

                {{-- ZAOKRĄGLENIE --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Zaokrąglenie rogów</label>

                    <input
                        type="number"
                        min="0"
                        max="100"
                        class="form-control"
                        name="cards[__INDEX__][styles][border_radius]"
                        value="10"
                    >
                </div>

                {{-- PADDING --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Odstęp wewnętrzny (padding)</label>

                    <input
                        type="text"
                        class="form-control"
                        name="cards[__INDEX__][styles][padding]"
                        value="20px"
                        placeholder="np. 20px"
                    >
                </div>

            </div>

        </div>
    </div>

</template>

{{-- OBSŁUGA DODAWANIA I USUWANIA KART --}}
<script>
(function () {

    const sectionId = @json($section->id);

    const container = document.getElementById('cardsContainer' + sectionId);
    const addButton = document.getElementById('addCard' + sectionId);
    const template = document.getElementById('cardTemplate' + sectionId);

    if (!container || !addButton || !template) {
        return;
    }

    // Pobieramy największy istniejący indeks, aby nowe pola
    // nie nadpisywały nazw pól istniejących kart.
    let nextIndex = container.querySelectorAll('.section-card-item').length;

    // DODAWANIE KARTY
    addButton.addEventListener('click', function () {

        const emptyMessage = container.querySelector('.empty-cards-message');

        if (emptyMessage) {
            emptyMessage.remove();
        }

        const html = template.innerHTML.replaceAll('__INDEX__', nextIndex);

        container.insertAdjacentHTML('beforeend', html);

        nextIndex++;

    });

    // USUWANIE KARTY
    container.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-card');

        if (!removeButton) {
            return;
        }

        const card = removeButton.closest('.section-card-item');

        if (card) {
            card.remove();
        }

        // Komunikat, gdy nie ma już żadnej karty.
        if (container.querySelectorAll('.section-card-item').length === 0) {

            container.insertAdjacentHTML('beforeend', `
                <div class="alert alert-light border text-center empty-cards-message">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    Ta sekcja nie posiada jeszcze żadnych kart.
                    <br>
                    Kliknij „Dodaj kartę”, aby utworzyć pierwszą.
                </div>
            `);

        }

    });

})();
</script>
