<div class="modal fade" id="editSectionModal{{ $section->id }}" tabindex="-1" aria-labelledby="editSectionModalLabel{{ $section->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        {{-- FORMULARZ JEST TERAZ BEZPOŚREDNIO .modal-content --}}
        <form class="modal-content" action="{{ $action }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="type" value="{{ $section->type }}">
            {{-- HEADER --}}
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="editSectionModalLabel{{ $section->id }}">Edycja sekcji – {{ $section->name }}</h5>
                    <small class="text-muted">Typ sekcji: {{ $section->type }}</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zamknij"></button>
            </div>
            {{-- BODY --}}
            <div class="modal-body">
                {{-- ZAKŁADKI --}}
                <ul class="nav nav-pills nav-fill mb-4" id="sectionTabs{{ $section->id }}" role="tablist">
                    {{-- GŁÓWNE --}}
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="general-tab-{{ $section->id }}" data-bs-toggle="pill" data-bs-target="#general-{{ $section->id }}" type="button" role="tab" aria-controls="general-{{ $section->id }}" aria-selected="true">
                            <i class="bi bi-layout-text-window me-1"></i>
                            Główne
                        </button>
                    </li>
                    {{-- ELEMENTY ZALEŻNE OD TYPU --}}
                    @if(in_array($section->type, ['cards', 'image', 'cta', 'text']))
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="elements-tab-{{ $section->id }}" data-bs-toggle="pill" data-bs-target="#elements-{{ $section->id }}" type="button" role="tab" aria-controls="elements-{{ $section->id }}"aria-selected="false">
                                <i class="bi bi-grid me-1"></i>
                                @switch($section->type)
                                    @case('cards')
                                        Karty
                                        @break
                                    @case('image')
                                        Zdjęcia
                                        @break
                                    @case('cta')
                                        Elementy CTA
                                        @break
                                    @case('text')
                                        Tekst
                                        @break
                                @endswitch
                            </button>
                        </li>
                    @endif
                    {{-- USTAWIENIA --}}
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="settings-tab-{{ $section->id }}" data-bs-toggle="pill" data-bs-target="#settings-{{ $section->id }}" type="button" role="tab" aria-controls="settings-{{ $section->id }}" aria-selected="false">
                            <i class="bi bi-gear me-1"></i>
                            Ustawienia
                        </button>
                    </li>
                </ul>
                {{-- ZAWARTOŚĆ ZAKŁADEK --}}
                <div class="tab-content">
                    {{-- GŁÓWNE --}}
                    @include('panel.sections.forms._main', ['section' => $section])
                    {{-- END GŁÓWNE --}}
                    {{-- ELEMENTY ZALEŻNE OD TYPU --}}
                    @if(in_array($section->type, ['cards', 'image', 'cta', 'text']))
                        <div class="tab-pane fade" id="elements-{{ $section->id }}" role="tabpanel" aria-labelledby="elements-tab-{{ $section->id }}">
                            @if($section->type === 'cards')
                                @include('panel.sections.forms._cards', ['showDescription' => false,'section' => $section])
                            @elseif($section->type === 'image')
                                @include('panel.sections.forms._image', ['section' => $section])
                            @elseif($section->type === 'cta')
                                @include('panel.sections.forms._cta', ['section' => $section])
                            @elseif($section->type === 'text')
                                @include('panel.sections.forms._text', ['section' => $section])
                            @endif
                        </div>
                    @endif
                    {{-- Settings --}}
                    @include('panel.sections.forms._main-settings', ['section' => $section])
                    {{-- END SETTINGS --}}
                </div>
            </div>
            {{-- FOOTER --}}
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                <button type="submit"class="btn btn-primary">
                <i class="bi bi-check-lg"></i>Zapisz zmiany</button>
            </div>
        </form>
    </div>
</div>
