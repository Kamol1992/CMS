{{-- GŁÓWNE --}}
<div class="tab-pane fade show active" id="general-{{ $section->id }}" role="tabpanel" aria-labelledby="general-tab-{{ $section->id }}">
    <h6 class="fw-bold mb-3">Podstawowe informacje</h6>
    {{-- NAZWA Sekcji--}}
    <div class="mb-3">
        <label for="sectionName{{ $section->id }}" class="form-label">Nazwa sekcji</label>
        <input type="text" class="form-control" id="sectionName{{ $section->id }}" name="name" value="{{ old('name', $section->name) }}" maxlength="150" required>
    </div>
    {{-- TITLE --}}
    <div class="mb-3">
        <label for="sectionTitle{{ $section->id }}" class="form-label">Title</label>
        <input type="text" class="form-control" id="sectionTitle{{ $section->id }}" name="title" value="{{ old('title', $section->title) }}" placeholder="Tytuł sekcji">
    </div>
    {{-- SUBTITLE --}}
    <div class="mb-3">
        <label for="sectionSubtitle{{ $section->id }}" class="form-label">Subtitle</label>
        <input type="text" class="form-control" id="sectionSubtitle{{ $section->id }}" name="subtitle" value="{{ old('subtitle', $section->subtitle) }}" placeholder="Podtytuł / nadtytuł">
    </div>
    {{-- CONTENT --}}
    <div class="mb-3">
        <label for="sectionContent{{ $section->id }}" class="form-label">Content</label>
        <textarea class="form-control" id="sectionContent{{ $section->id }}" name="content" rows="7" placeholder="Wprowadź treść sekcji...">{{ old('content', $section->content) }}</textarea>
    </div>
</div>
{{-- END GŁÓWNE --}}
