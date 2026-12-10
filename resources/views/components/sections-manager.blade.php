<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Sekcje podstrony</h5>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSectionModal"><i class="bi bi-plus-lg"></i>Dodaj sekcję</button>
    </div>
    <div class="card-body">
        @forelse($owner->sections as $section)
            <div class="border rounded p-3 mb-2 d-flex justify-content-between">
                <div>
                    <strong>{{ $section->name }}</strong>
                    <small class="text-muted d-block">Typ: {{ $section->type }}</small>
                    @unless($section->is_active)
                        <small class="d-block text-warning fw-bold">Nieaktywna sekcja!</small>
                    @endunless
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-secondary">#{{ $section->sort_order }}</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editSectionModal{{ $section->id }}"><i class="bi bi-pencil"></i>Edytuj</button>
                    <form action="{{ route('panel.sections.destroy', $section) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-md btn-icon" onclick="return confirm('Czy na pewno chcesz usunąć tę sekcję oraz wszystkie elementy z nią związane?')">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>
            @include('panel.sections._edit-modal', ['section' => $section,'action' => route('panel.sections.update', $section),])
        @empty
            <p class="text-muted mb-0">Ta podstrona nie posiada jeszcze żadnych sekcji.</p>
        @endforelse
    </div>
</div>

@include('panel.sections._create-modal', [
    'action' => route('panel.sections.store', [
        'ownerType' => $ownerType,
        'ownerId' => $owner->id,
    ]),
])
