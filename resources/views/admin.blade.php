<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Admin - Logowanie</title>

    <!-- Bootstrap CDN (prosty szablon) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            @auth
                <div class="card">
                    <div class="card-header">Panel administracyjny</div>
                    <div class="card-body">
                        <p>Jesteś zalogowany jako <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}).</p>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-danger">Wyloguj</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="card shadow-sm">
                    <div class="card-header text-center">
                        <h4 class="mb-0">Logowanie — Panel Admin</h4>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Adres e-mail</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Hasło</label>
                                <input id="password" type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Zapamiętaj mnie</label>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Zaloguj</button>
                            </div>
                        </form>

                        <div class="mt-3 d-flex justify-content-between">
                            @if(Route::has('password.request'))
                                <a href="{{ route('password.request') }}">Nie pamiętasz hasła?</a>
                            @endif

                            @if(Route::has('register'))
                                <a href="{{ route('register') }}">Zarejestruj nowe konto</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endauth

        </div>
    </div>
</div>
