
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
                    <h2 class="mb-0">Dashboard</h2>
                    <small class="text-muted">Podsumowanie aktywności</small>
                </div>
                <div>
                    <a href="{{ route('panel.post.create') }}" class="btn btn-primary">Stwórz wpis</a>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Wpisy</h5>
                            <p class="card-text">Liczba wpisów: <strong>12</strong></p>
                            <a href="#" class="btn btn-sm btn-outline-primary">Zobacz listę</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Komentarze</h5>
                            <p class="card-text">Oczekujących: <strong>3</strong></p>
                            <a href="#" class="btn btn-sm btn-outline-primary">Zarządzaj</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Ustawienia</h5>
                            <p class="card-text">Profil: <strong>Jan Kowalski</strong></p>
                            <a href="#" class="btn btn-sm btn-outline-primary">Edytuj profil</a>
                        </div>
                    </div>
                </div>
            </div>

            <section class="mt-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Najnowsze wpisy (przykład)</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Przykładowy wpis 1 — 2025-10-01</li>
                            <li class="list-group-item">Przykładowy wpis 2 — 2025-09-28</li>
                            <li class="list-group-item">Przykładowy wpis 3 — 2025-09-20</li>
                        </ul>
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
