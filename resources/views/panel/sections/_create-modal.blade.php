<div
    class="modal fade"
    id="createSectionModal"
    tabindex="-1"
    aria-labelledby="createSectionModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form
                action="{{ $action }}"
                method="POST"
            >
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="createSectionModalLabel">
                        Dodaj nową sekcję
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Zamknij"
                    ></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label for="sectionName" class="form-label">
                            Nazwa sekcji
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="sectionName"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Np. Nasze usługi"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="sectionType" class="form-label">
                            Typ sekcji
                        </label>

                        <select
                            class="form-select"
                            id="sectionType"
                            name="type"
                            required
                        >
                            <option value="">Wybierz typ</option>
                            <option value="text">Tekst</option>
                            <option value="cards">Karty</option>
                            <option value="image">Zdjęcie</option>
                            <option value="cta">CTA</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="sectionTitle" class="form-label">
                            Nagłówek sekcji
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="sectionTitle"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Np. Poznaj nasze usługi"
                        >
                    </div>

                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Anuluj
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i>
                        Zapisz sekcję
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
