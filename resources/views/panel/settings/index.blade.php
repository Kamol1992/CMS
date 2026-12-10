<?php
// dd($post);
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
                    <h2 class="mb-0">{{ __('post.edit_post') }}</h2>
                    <small class="text-muted">{{ __('post.create_post_heading') }}</small>
                </div>
            </div>
            <section class="mt-4">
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
                        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- SEKCJA LOGO -->
                            <div class="card mb-4 shadow-sm">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Logo strony</h5>
                                </div>
                                <div class="card-body">
                                    @if(!empty($logo) && $logo->value)
                                        <div class="mb-3">
                                            <img src="{{ asset('storage/' . $logo->value) }}" alt="Logo" class="img-fluid rounded border p-2" style="max-height: 150px;">
                                            <div class="text-muted small mt-1">{{ basename($logo->value) }}</div>
                                        </div>
                                    @endif

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="logo" class="form-label">Wgraj nowe logo</label>
                                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="logo_size" class="form-label">Wielkość Logo (px / %)</label>
                                            <input type="text" class="form-control" id="logo_size" name="logo_size" value="{{ data_get($logo->styles ?? [], 'width', '1') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- SEKCJA FAVICON -->
                            <div class="card mb-4 shadow-sm">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Favicon (ikona w karcie przeglądarki)</h5>
                                </div>
                                <div class="card-body">
                                    @if(!empty($favicon) && $favicon->value)
                                        <div class="mb-3">
                                            <img src="{{ asset('storage/' . $favicon->value) }}" alt="Favicon" class="img-fluid rounded border p-2" style="max-height: 64px;">
                                            <div class="text-muted small mt-1">{{ basename($favicon->value) }}</div>
                                        </div>
                                    @endif
                                    <div class="col-md-6">
                                        <label for="favicon" class="form-label">Wgraj nowy favicon</label>
                                        <input type="file" class="form-control" id="favicon" name="favicon" accept="image/*">
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-4 shadow-sm">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Main</h5>
                                </div>
                                <div class="card-body">
                                        @if(!empty($main) && $main->value)
                                            <div class="mb-3">
                                                <img src="{{ asset('storage/' . $main->value) }}" alt="Main" class="img-fluid rounded border p-2" style="max-height: 64px;">
                                                <div class="text-muted small mt-1">{{ basename($main->value) }}</div>
                                            </div>
                                            <button type="submit" name="remove_image" value="main" class="btn btn-danger btn-sm mt-2">
                                                <i class="bi bi-trash"></i> Usuń zdjęcie
                                            </button>
                                        @endif
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label for="main_background_image" class="form-label">Wgraj zdjęcie tła</label>
                                                <input type="file" class="form-control" id="main_background_image" name="main_background_image" accept="image/*">
                                            </div>
                                            <div class="col-md-1">
                                                <label class="form-label">Background color</label>
                                                <input type="color" class="form-control" id="main_background_color" name="main_background_color" value="{{ data_get($main->styles ?? [], 'background_color', '#ffffff') }}">
                                            </div>
                                            <div class="col-md-1">
                                                <label class="form-label">font color</label>
                                                <input type="color" class="form-control" id="main_font_color" name="main_font_color" value="{{ data_get($main->styles ?? [], 'font_color', '#000000') }}">
                                            </div>
                                            <div class="col-md-1">
                                                <label class="form-label">font size</label>
                                                <input type="number" class="form-control" id="main_font_size" name="main_font_size" value="{{ data_get($main->styles ?? [], 'font_size', '1') }}" min="0.1" max="5.0" step="0.01">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">font family</label>
                                                <select class="form-select" id="main_font_family" name="main_font_family">
                                                    @foreach($fonts['font_families'] as $value => $label)
                                                        <option value="{{ $value }}" style="font-family: {{ $value }}" {{ data_get($main->styles ?? [], 'font_family') == $value ? 'selected' : '' }}>
                                                            {{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                </div>
                            </div>
                                <div class="card mb-4 shadow-sm">

                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Navigation</h5>
                                    </div>
                                    <div class="card-body">
                                        @if(!empty($nav) && $nav->value)
                                            <div class="mb-3">
                                                <img src="{{ asset('storage/' . $nav->value) }}" alt="Navigation" class="img-fluid rounded border p-2" style="max-height: 64px;">
                                                <div class="text-muted small mt-1">{{ basename($nav->value) }}</div>
                                            </div>
                                            <button type="submit" name="remove_image" value="nav" class="btn btn-danger btn-sm mt-2">
                                                <i class="bi bi-trash"></i> Usuń zdjęcie
                                            </button>
                                        @endif
                                        <div class="row g-3">
                                            <div class="col-md-3 mb-2">
                                                <label for="nav_background_image" class="form-label">Wgraj zdjęcie tła</label>
                                                <input type="file" class="form-control" id="nav_background_image" name="nav_background_image" accept="image/*">
                                            </div>
                                            <div class="col-md-1 mb-2">
                                                <label class="form-label">Background color</label>
                                                <input type="color" class="form-control" id="nav_background_color" name="nav_background_color" value="{{ data_get($nav->styles ?? [], 'background_color', '#ffffff') }}">
                                            </div>
                                            <div class="col-md-1 mb-2">
                                                <label class="form-label">Font color</label>
                                                <input type="color" class="form-control" id="nav_font_color" name="nav_font_color" value="{{ data_get($nav->styles ?? [], 'font_color', '#000000') }}">
                                            </div>
                                            <div class="col-md-1 mb-2">
                                                <label class="form-label">Font scale</label>
                                                <input type="number" class="form-control" id="nav_font_size" name="nav_font_size" value="{{ data_get($nav->styles ?? [], 'font_size', '1') }}" min="0.1" max="5.0" step="0.01">
                                            </div>
                                            <div class="col-md-2 mb-2">
                                                <label class="form-label">Font family</label>
                                                <select class="form-select" id="nav_font_family" name="nav_font_family">
                                                    @foreach($fonts['font_families'] as $value => $label)
                                                        <option value="{{ $value }}" style="font-family: {{ $value }}" {{ data_get($nav->styles ?? [], 'font_family') == $value ? 'selected' : '' }}>
                                                            {{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card mb-4 shadow-sm">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Footer</h5>
                                </div>
                                <div class="card-body">
                                    @if(!empty($footer) && $footer->value)
                                            <div class="mb-3">
                                                <img src="{{ asset('storage/' . $footer->value) }}" alt="Footer" class="img-fluid rounded border p-2" style="max-height: 64px;">
                                                <div class="text-muted small mt-1">{{ basename($footer->value) }}</div>
                                            </div>
                                            <button type="submit" name="remove_image" value="footer" class="btn btn-danger btn-sm mt-2">
                                                <i class="bi bi-trash"></i> Usuń zdjęcie
                                            </button>
                                        @endif
                                    <div class="row g-3">
                                            <div class="col-md-3 mb-2">
                                                <label for="footer_background_image" class="form-label">Wgraj zdjęcie tła</label>
                                                <input type="file" class="form-control" id="footer_background_image" name="footer_background_image" accept="image/*">
                                            </div>
                                            <div class="col-md-1 mb-3">
                                                <label class="form-label">Background color</label>
                                                <input type="color" class="form-control" id="footer_background_color" name="footer_background_color" value="{{ data_get($footer->styles ?? [], 'background_color', '#ffffff') }}">
                                            </div>
                                            <div class="col-md-1 mb-3">
                                            <label class="form-label">Font color</label>
                                            <input type="color" class="form-control" id="footer_font_color" name="footer_font_color" value="{{ data_get($footer->styles ?? [], 'font_color', '#000000') }}">
                                        </div>
                                        <div class="col-md-1 mb-3">
                                            <label class="form-label">Font Scale</label>
                                            <input type="number" class="form-control" id="footer_font_size" name="footer_font_size" value="{{ data_get($footer->styles ?? [], 'font_size', '1') }}" min="0.1" max="5.0" step="0.01">
                                        </div>
                                        <div class="col-md-2 mb-3">
                                            <label class="form-label">Font Family</label>
                                            <select class="form-select" id="footer_font_family" name="footer_font_family">
                                                @foreach($fonts['font_families'] as $value => $label)
                                                    <option value="{{ $value }}" style="font-family: {{ $value }}" {{ data_get($footer->styles ?? [], 'font_family') == $value ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary px-4">Zapisz ustawienia</button>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
