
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
                    <h2 class="mb-0">{{ __('page.create_page') }}</h2>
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
                    <div class="card-body">
                        @include('panel.partials.page.form', [
                            'action' => route('panel.page.store'),
                            'method' => 'POST',
                            'submitLabel' => __('page.create_page'),
                            'home' => false,
                        ])
                    </div>
                </div>

            </section>
        </div>
    </main>
</div>

{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> --}}
{{-- <script>
        ClassicEditor
            .create(document.querySelector('#ck_editor'))
            .catch(error => {
                console.error(error);
            });
    </script> --}}
</body>
</html>
