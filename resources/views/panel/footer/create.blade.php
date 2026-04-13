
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
                    <h2 class="mb-0">{{ __('footer.footer') }}</h2>
                    <small class="text-muted">{{ __('footer.create_footer') }}</small>
                </div>
            </div>
            <section class="mt-4">
                @if(session('success'))
                    <p style="color: green;">{{ session('success') }}</p>
                @endif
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
                        <form method="POST" action="{{ route('panel.footer.store')}}" enctype="multipart/form-data">
                                @csrf
                                @method('POST')

                                <div class="d-flex flex-wrap gap-3">
                                    @foreach (range(0,2) as $index)
                                        <div class="card shadow-sm" style="width: 32%;">
                                            <div class="card-body">
                                                @include('panel.footer.form', [
                                                    'footer' => new \App\Models\Footer(),
                                                    'index' => $index
                                                ])
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="submit" class="btn btn-primary mt-3">{{ __('footer.create_footer') }}</button>
                            </form>
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
        document.querySelectorAll('textarea[id^="ck_editor_"]').forEach(textarea =>
        { ClassicEditor
            .create(textarea)
            .catch(error => console.error(error));
        });
    </script>
</body>
</html>
