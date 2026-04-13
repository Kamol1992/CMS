<div class="mb-3">
    <label class="form-label">{{ __('footer.title') }}</label>
    <input type="text"
           class="form-control"
           name="footer[{{ $index }}][title]"
           value="{{ old("footer.$index.title", $footer->title) }}">
</div>

<div class="mb-3">
    <label class="form-label">{{ __('footer.text') }}</label>
    <textarea class="form-control"
                id="ck_editor_{{ $index }}"
              name="footer[{{ $index }}][text]">{{ old("footer.$index.text", $footer->text) }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">{{ __('footer.image') }}</label>

    @if($footer->image_path)
        <img src="{{ asset('storage/' . $footer->image_path) }}" class="img-fluid rounded mb-2" style="max-height: 200px;">
    @endif

    <input type="file"
           class="form-control"
           name="footer[{{ $index }}][image_path]"
           accept="image/*">
</div>

<div class="mb-3">
    <label class="form-label">{{ __('footer.image_alt') }}</label>
    <input type="text"
           class="form-control"
           name="footer[{{ $index }}][image_alt]"
           value="{{ old("footer.$index.image_alt", $footer->image_alt) }}">
</div>

<input type="hidden" name="footer[{{ $index }}][id]" value="{{ $footer->id }}">


