<?php
// dd($menu_items);
?>

{{-- <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">LaravelSite</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Strona główna</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">O nas</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Usługi</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Kontakt</a></li>
            </ul>
        </div>
    </div>
</nav> --}}


<!-- NEW MULTI-LEVEL MENU -->
<nav class="pure-menu">
    <ul class="menu">
        @foreach ($menu_items as $item)
            @include('components.menu-item', ['item' => $item])
        @endforeach
    </ul>
</nav>


{{-- <style>
/* Styl submenu */
.dropdown-submenu {
    position: relative;
}

.dropdown-submenu > .dropdown-menu {
    top: 0;
    left: 100%;
    margin-left: .1rem;
    margin-right: .1rem;
}

/* Strzałka wskazująca submenu */
.dropdown-submenu > a::after {
    content: "›";
    float: right;
    margin-top: 5px;
    font-size: 14px;
}

/* Mobile – submenu otwiera się pod spodem */
@media (max-width: 991px) {
    .dropdown-submenu > .dropdown-menu {
        left: 0;
        margin-left: 0;
    }
}

</style> --}}

