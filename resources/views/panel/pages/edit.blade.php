<?php
// dd($page);
?>
<!doctype html>
<html lang="pl">
<!-- HEAD -->
@include('panel.partials.head')
<!--END HEAD -->
<body class="bg-light">
<!-- MENU -->
@include('panel.partials.menu')
<!-- END MENU -->
<div class="d-flex">
    <!-- Sidebar -->
    @include('panel.partials.sidebar')
    <!-- END Sidebar -->
    <!-- Main content -->
    <main class="content p-4">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">{{ __('page.edit_page') }}</h2>
                    <small class="text-muted">{{ __('page.create_page_heading') }}</small>
                </div>
            </div>
            <section class="mt-4">
                {{-- @if(session('success'))
                    <p style="color: green;">{{ session('success') }}</p>
                @endif --}}
                @if ($errors->any())
                    <div class="alert alert-danger bg-danger text-white">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @elseif(session('success'))
                    <div class="p-3 mb-2 bg-success text-white">{{ session('success') }}</div>
                @endif
                <div class="card shadow-sm">
                    {{-- <div class="card-body">
                        <form method="POST" action="{{ route('panel.page.update', $page) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <div class="mb-3">
                                <label for="title" class="form-label">{{ __('page.seo_url') }}</label>
                                <input type="text" class="form-control" id="url" name="url" value="{{ old('url', $page->url) }}">
                            </div>
                                <label for="title" class="form-label">{{ __('page.title') }}</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $page->title) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">{{ __('page.content') }}</label>
                                <textarea name="content" id="ck_editor">{{ old('content', $page->content) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="title" class="form-label">{{ __('page.excerpt') }}</label>
                                <input type="text" class="form-control" id="excerpt" name="excerpt" value="{{ old('excerpt', $page->excerpt) }}">
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Obrazek wpisu</label>
                                @if($page->image)
                                    <div class="mb-3">
                                        <p>Aktualny obrazek:</p>
                                        <img src="{{ asset('storage/' . $page->image) }}"
                                            alt="{{ $page->image_alt ?? $page->title }}"
                                            class="img-fluid rounded"
                                            style="max-height: 200px;">
                                    </div>
                                @endif
                                <p class="text-muted small mt-2">
                                    {{ basename($page->image) }}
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
                                <input type="text" class="form-control" id="seo_title" name="seo_title" value="{{ old('seo_title', $page->seo_title) }}">
                            </div>
                            <div class="mb-3">
                                <label for="title" class="form-label">{{ __('page.seo_description') }}</label>
                                <input type="text" class="form-control" id="seo_description" name="seo_description" value="{{ old('seo_description', $page->seo_description) }}">
                            </div>
                            <button type="submit" class="btn btn-primary">{{ __('page.edit_page') }}</button>
                        </form> --}}
                    <div class="card-body">
                        @include('panel.partials.page.form', [
                            'action' => route('panel.page.update', $page),
                            'method' => 'PUT',
                            'page' => $page,
                            'submitLabel' => __('page.edit_page'),
                            'home' => false
                        ])
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
        ClassicEditor
            .create(document.querySelector('#ck_editor'))
            .catch(error => {
                console.error(error);
            });
    </script>
</body>
</html>
