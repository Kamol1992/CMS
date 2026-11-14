<aside class="sidebar bg-white border-end vh-100 p-3">
        <div class="mb-4">
            <h6 class="mb-0">{{ __('menu.menu') }}</h6>
            <small class="text-muted">{{ __('menu.dashboard') }}</small>
        </div>

        <nav class="nav flex-column">
            <!-- Posty -->
    <a class="nav-link d-flex align-items-center mb-2 active" href="{{ route('panel.post.create') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle me-2" viewBox="0 0 16 16">
            <path d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14z"/>
            <path d="M8 4a.5.5 0 0 1 .5.5V7.5H11a.5.5 0 0 1 0 1H8.5V11a.5.5 0 0 1-1 0V8.5H5a.5.5 0 0 1 0-1h2.5V4.5A.5.5 0 0 1 8 4z"/>
        </svg>
        {{ __('post.create_post') }}
    </a>

    <a class="nav-link d-flex align-items-center mb-2" href="{{ route('panel.post.index') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-list-ul me-2" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M2 12.5a.5.5 0 0 1 .5-.5H3v1h-.5a.5.5 0 0 1-.5-.5zm0-5a.5.5 0 0 1 .5-.5H3v1h-.5a.5.5 0 0 1-.5-.5zm0-5A.5.5 0 0 1 2.5 2H3v1h-.5a.5.5 0 0 1-.5-.5zM4 3.5h10v-1H4v1zm0 5h10v-1H4v1zm0 5h10v-1H4v1z"/>
        </svg>
       {{ __('post.post_list') }}
    </a>

    <!-- Strony -->
    <a class="nav-link d-flex align-items-center mb-2" href="{{ route('panel.page.create') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-plus me-2" viewBox="0 0 16 16">
            <path d="M8 6a.5.5 0 0 1 .5.5V8h1.5a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V9H6a.5.5 0 0 1 0-1h1.5V6.5A.5.5 0 0 1 8 6z"/>
            <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5z"/>
        </svg>
        {{__('page.create_page') }}
    </a>

    <a class="nav-link d-flex align-items-center mb-2" href="{{ route('panel.page.index') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-list-ul me-2" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M2 12.5a.5.5 0 0 1 .5-.5H3v1h-.5a.5.5 0 0 1-.5-.5zm0-5a.5.5 0 0 1 .5-.5H3v1h-.5a.5.5 0 0 1-.5-.5zm0-5A.5.5 0 0 1 2.5 2H3v1h-.5a.5.5 0 0 1-.5-.5zM4 3.5h10v-1H4v1zm0 5h10v-1H4v1zm0 5h10v-1H4v1z"/>
        </svg>
       {{ __('page.page_list') }}
    </a>

    <!-- Strona główna -->
    <a class="nav-link d-flex align-items-center mb-2" href="{{ route('panel.home.create') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-door me-2" viewBox="0 0 16 16">
            <path d="M8.354 1.146a.5.5 0 0 0-.708 0L1 7.793V14.5A1.5 1.5 0 0 0 2.5 16h11a1.5 1.5 0 0 0 1.5-1.5V7.793l-6.646-6.647zM2 8.5V14a.5.5 0 0 0 .5.5H6v-4h4v4h3.5a.5.5 0 0 0 .5-.5V8.5l-6-6-6 6z"/>
        </svg>
        {{ __('menu.main_page') }}
    </a>

    <!-- Menu -->
    <a class="nav-link d-flex align-items-center mb-2" href="{{ route('panel.menu.create') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-list me-2" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1h-10a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1h-10a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1h-10a.5.5 0 0 1-.5-.5z"/>
        </svg>
        {{ __('menu.menu') }}
    </a>

     <!-- Footer -->
    <a class="nav-link d-flex align-items-center mb-2" href="{{ route('panel.footer.create') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
            class="bi bi-layout-sidebar-inset me-2" viewBox="0 0 16 16">
            <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm12 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12z"/>
            <path d="M4 2h1v12H4V2z"/>
        </svg>
        {{ __('footer.footer') }}
    </a>


    <!-- SEO -->
    <a class="nav-link d-flex align-items-center mb-2" href="">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search me-2" viewBox="0 0 16 16">
            <path d="M11 6a5 5 0 1 0-1.001 9.9A5 5 0 0 0 11 6zm0 1a4 4 0 1 1-1.001 7.9A4 4 0 0 1 11 7z"/>
            <path d="M12.5 11.5l3.5 3.5-1.5 1.5-3.5-3.5z"/>
        </svg>
        {{ __('menu.seo') }}
    </a>

            <a class="nav-link d-flex align-items-center" href="{{ route('panel.settings.index') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-gear me-2" viewBox="0 0 16 16">
                  <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"/>
                  <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-.58.58l-.316.094c-1.79.527-1.79 3.065 0 3.592l.319.094c.246.073.434.26.58.58l.094.316c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 .58-.58l.316-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.58-.58l-.094-.316z"/>
                </svg>
                {{ __('menu.settings') }}
            </a>
        </nav>

        <hr class="my-4">
    </aside>
