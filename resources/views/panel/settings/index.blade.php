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
                            <div class="mb-3">
                                <label for="logo" class="form-label">Logo</label>
                                @if(@!empty($logo) && $logo->value)
                                    <div class="mb-3">
                                        <p>logo:</p>
                                        <img src="{{ asset('storage/' . $logo->value) }}"
                                            alt="Logo"
                                            class="img-fluid rounded"
                                            style="max-height: 200px;">
                                    </div>
                                @endif
                                <p class="text-muted small mt-2">
                                    {{ basename($logo->value ??'') }}
                                </p>
                                <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                                {{-- @error('image') <div class="text-danger small">{{ $message }}</div> @enderror --}}
                            </div>
                            <div class="mb-3">
                                <label for="favicon" class="form-label">Favicon</label>
                                @if(@!empty($favicon) && $favicon->value)
                                    <div class="mb-3">
                                        <p>Favicon:</p>
                                        <img src="{{ asset('storage/' . $favicon->value) }}"
                                            alt="Favicon"
                                            class="img-fluid rounded"
                                            style="max-height: 200px;">
                                    </div>
                                @endif
                                <p class="text-muted small mt-2">
                                    {{ basename($favicon->value ??'') }}
                                </p>
                                <input type="file" class="form-control" id="favicon" name="favicon" accept="image/*">
                                {{-- @error('favicon') <div class="text-danger small">{{ $message }}</div> @enderror --}}
                            </div>
                            <button type="submit" class="btn btn-primary">Zapisz</button>
                        </form>

                    </div>
                </div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
