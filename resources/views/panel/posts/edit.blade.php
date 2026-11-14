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
                        @include('panel.partials.post.form', [
                            'action' => route('panel.post.update', $post),
                            'method' => 'PUT',
                            'submitLabel' => __('post.edit_post'),
                            'post' => $post,
                        ])
                    </div>
                </div>
                <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Sekcje podstrony</h5>
                    <button
                        type="button"
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#createSectionModal"
                    >
                        <i class="bi bi-plus-lg"></i>
                        Dodaj sekcję
                    </button>
                </div>
                <div class="card-body">
                    @forelse($post->sections as $section)
                        <div class="border rounded p-3 mb-2 d-flex justify-content-between">
                            <div>
                                <strong>{{ $section->name }}</strong>
                                <small class="text-muted d-block">
                                    Typ: {{ $section->type }}
                                </small>
                            </div>
                            <span class="badge bg-secondary">
                                #{{ $section->sort_order }}
                            </span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Ta podstrona nie posiada jeszcze żadnych sekcji.
                        </p>
                    @endforelse
                </div>
            </div>
            @include('panel.sections._create-modal', [
                'action' => route('panel.sections.store', [
                    'ownerType' => 'post',
                    'ownerId' => $post->id
                ])
            ])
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
