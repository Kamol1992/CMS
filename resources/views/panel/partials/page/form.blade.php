<?php
// dd($home);
?>
<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @else
        @method('POST')
    @endif
    @if (!$home)
    <div class="mb-3">
        <label for="title" class="form-label">{{ __('page.seo_url') }}</label>
        <input type="text" class="form-control" id="url" name="url" value="{{ old('url', $page->url ??'') }}">
    </div>
    @endif
    <div class="mb-3">
        <label for="title" class="form-label">{{ __('page.title') }}</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $page->title ??'') }}" required>
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">{{ __('page.content') }}</label>
        <textarea name="content" id="ck_editor">{{ old('content', $page->content ?? '') }}</textarea>
    </div>
    @if (!$home)
    <div class="mb-3">
        <label for="title" class="form-label">{{ __('page.excerpt') }}</label>
        <input type="text" class="form-control" id="excerpt" name="excerpt" value="{{ old('excerpt', $page->excerpt ?? '') }}">
    </div>
    @endif
    <div class="mb-3">
        <label for="image" class="form-label">Obrazek wpisu</label>
        @if(@!empty($page) && $page->image)
            <div class="mb-3">
                <p>Aktualny obrazek:</p>
                <img src="{{ asset('storage/' . $page->image) }}"
                    alt="{{ $page->image_alt ?? $page->title }}"
                    class="img-fluid rounded"
                    style="max-height: 200px;">
            </div>
        @endif
        <p class="text-muted small mt-2">
            {{ basename($page->image ??'') }}
        </p>
        <input type="file" class="form-control" id="image" name="image" accept="image/*">
        @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="image_alt" class="form-label">Tekst alternatywny (ALT)</label>
        <input type="text" class="form-control" id="image_alt" name="image_alt" placeholder="Krótki opis obrazka">
    </div>

    <div class="mb-3">
        <label for="title" class="form-label">{{ __('page.seo_title') }}</label>
        <input type="text" class="form-control" id="seo_title" name="seo_title" value="{{ old('seo_title', $page->seo_title ?? '') }}">
    </div>
    <div class="mb-3">
        <label for="title" class="form-label">{{ __('page.seo_description') }}</label>
        <input type="text" class="form-control" id="seo_description" name="seo_description" value="{{ old('seo_description', $page->seo_description ?? '') }}">
    </div>
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
</form>
