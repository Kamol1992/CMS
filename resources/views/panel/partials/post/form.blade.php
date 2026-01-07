<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @else
        @method('POST')
    @endif
    <div class="mb-3">
        <div class="mb-3">
        <label for="title" class="form-label">{{ __('post.seo_url') }}</label>
        <input type="text" class="form-control" id="url" name="url" value="{{ old('url', $post->url ?? '') }}">
    </div>
        <label for="title" class="form-label">{{ __('post.title') }}</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $post->title ?? '') }}" required>
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">{{ __('post.content') }}</label>
        <textarea name="content" id="ck_editor">{{ old('content', $post->content ?? '') }}</textarea>
    </div>
    <div class="mb-3">
        <label for="title" class="form-label">{{ __('post.excerpt') }}</label>
        <input type="text" class="form-control" id="excerpt" name="excerpt" value="{{ old('excerpt', $post->excerpt ?? '') }}">
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Obrazek wpisu</label>
        @if(@!empty($post) && $post->image)
            <div class="mb-3">
                <p>Aktualny obrazek:</p>
                <img src="{{ asset('storage/' . $post->image) }}"
                    alt="{{ $post->image_alt ?? $post->title }}"
                    class="img-fluid rounded"
                    style="max-height: 200px;">
            </div>
        @endif
        <p class="text-muted small mt-2">
            {{ basename($post->image ??'') }}
        </p>
        <input type="file" class="form-control" id="image" name="image" accept="image/*">
        @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="image_alt" class="form-label">Tekst alternatywny (ALT)</label>
        <input type="text" class="form-control" id="image_alt" name="image_alt" placeholder="Krótki opis obrazka">
    </div>

    <div class="mb-3">
        <label for="title" class="form-label">{{ __('post.seo_title') }}</label>
        <input type="text" class="form-control" id="seo_title" name="seo_title" value="{{ old('seo_title', $post->seo_title ??'') }}">
    </div>
    <div class="mb-3">
        <label for="title" class="form-label">{{ __('post.seo_description') }}</label>
        <input type="text" class="form-control" id="seo_description" name="seo_description" value="{{ old('seo_description', $post->seo_description ??'') }}">
    </div>
    <button type="submit" class="btn btn-primary">{{ $submitLabel}}</button>
</form>
