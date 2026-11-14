<div class="mb-3">
    <label for="sectionName{{ $section->id }}" class="form-label">
        Nazwa sekcji (w CMS)
    </label>

    <input
        type="text"
        class="form-control"
        id="sectionName{{ $section->id }}"
        name="name"
        value="{{ $section->name }}"
        required
        maxlength="150"
    >
</div>

<div class="mb-3">
    <label for="sectionTitle{{ $section->id }}" class="form-label">
        Nagłówek sekcji
    </label>

    <input
        type="text"
        class="form-control"
        id="sectionTitle{{ $section->id }}"
        name="title"
        value="{{ $section->title }}"
        maxlength="255"
    >
</div>

<div class="mb-3">
    <label for="sectionSubtitle{{ $section->id }}" class="form-label">
        Podtytuł sekcji
    </label>

    <input
        type="text"
        class="form-control"
        id="sectionSubtitle{{ $section->id }}"
        name="subtitle"
        value="{{ $section->subtitle }}"
        maxlength="255"
    >
</div>
