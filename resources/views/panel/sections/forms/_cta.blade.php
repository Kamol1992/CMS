<div class="mb-3">
    <label for="sectionContent{{ $section->id }}" class="form-label">
        Opis sekcji
    </label>

    <textarea
        class="form-control"
        id="sectionContent{{ $section->id }}"
        name="content"
        rows="4"
    >{{ $section->content }}</textarea>
</div>

<div class="mb-3">
    <label for="buttonText{{ $section->id }}" class="form-label">
        Tekst przycisku
    </label>

    <input
        type="text"
        class="form-control"
        id="buttonText{{ $section->id }}"
        name="settings[button_text]"
        value="{{ data_get($section->settings, 'button_text', '') }}"
        placeholder="Np. Skontaktuj się"
    >
</div>

<div class="mb-3">
    <label for="buttonUrl{{ $section->id }}" class="form-label">
        Adres URL przycisku
    </label>

    <input
        type="text"
        class="form-control"
        id="buttonUrl{{ $section->id }}"
        name="settings[button_url]"
        value="{{ data_get($section->settings, 'button_url', '') }}"
        placeholder="/kontakt"
    >
</div>

<div class="mb-3">
    <label for="buttonTarget{{ $section->id }}" class="form-label">
        Otwieranie odnośnika
    </label>

    <select
        class="form-select"
        id="buttonTarget{{ $section->id }}"
        name="settings[button_target]"
    >
        <option value="_self"
            @selected(data_get($section->settings, 'button_target', '_self') === '_self')
        >
            W tej samej karcie
        </option>

        <option value="_blank"
            @selected(data_get($section->settings, 'button_target') === '_blank')
        >
            W nowej karcie
        </option>
    </select>
</div>
