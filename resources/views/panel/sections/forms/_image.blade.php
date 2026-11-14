@php
    $imagePath = data_get($section->settings, 'image_path', '');
    $imageAlt = data_get($section->settings, 'image_alt', '');
@endphp

<div class="mb-3">
    <label for="sectionImage{{ $section->id }}" class="form-label">Zdjęcie sekcji</label>
    @if($imagePath)
        <div class="mb-3">
            <img src="{{ asset('storage/' . $imagePath) }}" alt="{{ $imageAlt }}" class="img-fluid rounded" style="max-height: 220px;">
        </div>
    @endif

    <input type="file" class="form-control" id="sectionImage{{ $section->id }}" name="image" accept="image/jpeg,image/png,image/webp">

    <small class="text-muted">Obsługę przesyłania zdjęć dodamy w kontrolerze aktualizacji.</small>
</div>
<div class="mb-3">
    <label for="sectionImageAlt{{ $section->id }}" class="form-label">Tekst alternatywny (ALT)</label>
    <input type="text" class="form-control" id="sectionImageAlt{{ $section->id }}" name="settings[image_alt]" value="{{ $imageAlt }}">
</div>
<div class="mb-3">
    <label for="sectionContent{{ $section->id }}" class="form-label">Opis zdjęcia</label>
    <textarea class="form-control" id="sectionContent{{ $section->id }}" name="content" rows="4">{{ $section->content }}</textarea>
</div>
