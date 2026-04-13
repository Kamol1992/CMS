<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">{{ __('menu.panel') }}</a>

        <div class="d-flex align-items-center">
           @guest
                @if (Route::has('login'))
                    <span class="me-3 text-muted"><a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a></span>
                @endif
                @if (Route::has('register'))
                    <span class="me-3 text-muted"><a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a></span>
                @endif
            @else
            <span class="me-3 text-muted">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm" href="{{ route('logout') }} " type="submit" class="btn btn-danger">{{ __('menu.logout') }}</button>
                        </form>
            @endguest
            <ul class="language-switcher list-inline mb-0 ms-3">
                <li class="list-inline-item">
                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('language.change', ['locale' => 'pl']) }}">{{ __('menu.pl') }}</a>
                </li>
                <li class="list-inline-item">
                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('language.change', ['locale' => 'en']) }}">{{ __('menu.en') }}</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
