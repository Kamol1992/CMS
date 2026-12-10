
{{-- <?php
// dd($baner);
?> --}}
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
                    <small class="text-muted">{{ __('page.edit_home_page_heading') }}</small>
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
                <div class="card shadow-sm mb-4">
                    <div class="p-3">
                        <h2>{{ __('baner.baner') }}</h2>
                    </div>
                    <div class="card-body">
                        @include('panel.partials.home.banerForm', [
                            'baner' => $baner
                        ])
                    </div>
                </div>
                <div class="card shadow-sm">
                    <div class="p-3">
                        <h2>{{ __('page.home_page') }}</h2>
                    </div>
                    <div class="card-body">
                        @include('panel.partials.page.form', [
                            'action' => route('panel.home.update', $home->id),
                            'method' => 'PUT',
                            'submitLabel' => (__('page.edit_home_page')),
                            'home' => true,
                            'page' => $home
                        ])
                    </div>
                </div>
                {{-- <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Sekcje podstrony</h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSectionModal"><i class="bi bi-plus-lg"></i>Dodaj sekcję</button>
                    </div>
                    <div class="card-body">
                        @forelse($home->sections as $section)
                            <div class="border rounded p-3 mb-2 d-flex justify-content-between">
                                <div>
                                    <strong>{{ $section->name }}</strong>
                                    <small class="text-muted d-block">Typ: {{ $section->type }}</small>
                                    <small class="d-block text-warning fw-bold">{{ $section->is_active ? '' : 'Nieaktywna sekcja!' }}</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-secondary">#{{ $section->sort_order }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editSectionModal{{ $section->id }}"><i class="bi bi-pencil"></i>Edytuj</button>
                                    <form action="{{ route('panel.sections.destroy', $section->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-md btn-icon float-end" title="{{ __('page.delete_page') }}" onclick="return confirm('Czy na pewno chcesz usunąć tę sekcję oraz wszystkie elementy z nia związane?')"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </div>
                            </div>
                            @include('panel.sections._edit-modal', [
                                'section' => $section,
                                'action' => route('panel.sections.update', $section),
                            ])
                        @empty
                            <p class="text-muted mb-0">Ta podstrona nie posiada jeszcze żadnych sekcji.</p>
                        @endforelse
                    </div>
                </div>
            @include('panel.sections._create-modal', [
                'action' => route('panel.sections.store', [
                    'ownerType' => 'home',
                    'ownerId' => $home->id
                ])
            ]) --}}
             <x-sections-manager :owner="$home"/>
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


