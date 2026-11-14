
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
                    <h2 class="mb-0">{{ __('page.home_page') }}</h2>
                    <small class="text-muted">{{ __('page.create_home_page_heading') }}</small>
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
                    <div class="card-body">
                        <div class="card shadow-sm">
                    <div class="card-body">
                        {{-- <form method="POST" action="{{ $baner ? route('panel.baner.update', $baner->id) : route('panel.baner.store') }}" enctype="multipart/form-data">
                            @csrf
                            @if($baner)
                                @method('PUT')
                            @endif
                            <div class="mb-3">
                                <label for="image" class="form-label">Grafika baneru</label>
                                @if(@!empty($baner) && $baner->image)
                                    <div class="mb-3">
                                        <p>Aktualny obrazek:</p>
                                        <img src="{{ asset('storage/' . $baner->image) }}"
                                            alt="{{ $baner->title }}"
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
                                <label for="title" class="form-label">tytuł witryny</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $baner?->title) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="title" class="form-label">Podtytuł witryny</label>
                                <input type="text" class="form-control" id="subtitle" name="subtitle" value="{{ old('subtitle', $baner?->subtitle) }}">
                            </div>
                            <div class="mb-3">
                                <label for="image_alt" class="form-label">Opis witryny</label>
                                <input type="text" class="form-control" id="description" name="description" placeholder="Krótki opis obrazka" value="{{ old('description', $baner?->description) }}">
                            </div>
                            <div class="mb-3">
                                <label for="title" class="form-label">button text</label>
                                <input type="text" class="form-control" id="button_text" name="button_text" value="{{ old('button_text', $baner?->button_text) }}">
                            </div>
                            <div class="mb-3">
                                <label for="title" class="form-label">button url</label>
                                <input type="text" class="form-control" id="button_url" name="button_url" value="{{ old('button_url', $baner?->button_url) }}">
                            </div>
                            <button type="submit" class="btn btn-primary">Edit baner</button>
                        </form> --}}
                    </div>
                </div>
                <div class="card shadow-sm">
                    <div class="card-body"></div>
                        @include('panel.partials.page.form', [
                            'action' => route('panel.home.store'),
                            'method' => 'POST',
                            'submitLabel' => (__('page.create_home_page')),
                            'home' => true,
                        ])
                    </div>
                </div>
                </div>
            </section>
        </div>
    </main>
</div>

{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#ck_editor'))
        .catch(error => {
            console.error(error);
        });
</script> --}}
</body>
</html>
