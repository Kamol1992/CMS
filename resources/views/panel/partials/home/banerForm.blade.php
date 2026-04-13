<form method="POST" action="{{ $baner ? route('panel.baner.update', $baner->id) : route('panel.baner.store') }}" enctype="multipart/form-data">
    @csrf
    @if($baner)
        @method('PUT')
    @endif
    <div class="mb-3">
        <label for="image" class="form-label">{{ __('baner.image') }}</label>
        @if(@!empty($baner) && $baner->image)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $baner->image) }}"
                    alt="{{ $baner->title }}"
                    class="img-fluid rounded"
                    style="max-height: 200px;">
            </div>
        @endif
        <p class="text-muted small mt-2">
            {{ basename($baner->image ??'') }}
        </p>
        <input type="file" class="form-control" id="image" name="image" accept="image/*">
        @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="title" class="form-label">{{ __('baner.title') }}</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $baner?->title) }}">
    </div>
    <div class="mb-3">
        <label for="title" class="form-label">{{ __('baner.subtitle') }}</label>
        <input type="text" class="form-control" id="excerpt" name="subtitle" value="{{ old('subtitle', $baner?->subtitle) }}">
    </div>
    <div class="mb-3">
        <label for="image_alt" class="form-label">{{ __('baner.description') }}</label>
        <input type="text" class="form-control" id="description" name="description" placeholder="" value="{{ old('description', $baner?->description) }}">
    </div>
    <div class="mb-3">
        <label for="title" class="form-label">{{ __('baner.button_text') }}</label>
        <input type="text" class="form-control" id="button_text" name="button_text" value="{{ old('button_text', $baner?->button_text) }}">
    </div>
    <div class="mb-3">
        <label for="title" class="form-label">{{ __('baner.button_url') }}</label>
        <input type="text" class="form-control" id="button_url" name="button_url" value="{{ old('button_url', $baner?->button_url) }}">
    </div>
    <button type="submit" class="btn btn-primary">{{ $baner ? __('baner.edit_baner') :  __('baner.create_baner') }}</button>
</form>
