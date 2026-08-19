<?php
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
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">
                    {{ session('info') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">{{ __('page.page_list') }}</h2>
                    <small class="text-muted">{{ __('menu.summary') }}</small>
                </div>
                <div>
                    <a href="{{ route('panel.page.create') }}" class="btn btn-primary">{{ __('menu.create_page') }}</a>
                </div>
            </div>

            <div class="row g-3">
                <x-dashboard-card
                    title="{{ __('menu.posts') }}"
                    :text="__('menu.count_pages') . ': <strong>' . $pages->total() . '</strong>'"
                    link="{{ route('panel.page.create')}}"
                    button="{{ __('page.create_page') }}"
                />
                <x-dashboard-card
                    title="{{ __('menu.comments') }}"
                    :text="__('menu.pending') . ': <strong>3</strong>'"
                    link="#"
                    button="{{ __('menu.manage') }}"
                />
                <x-dashboard-card
                    title="{{ __('menu.settings') }}"
                    :text="__('menu.profile') . ': <strong>Jan Kowalski</strong>'"
                    link="#"
                    button="{{ __('edit.profile') }}"
                />
            </div>
            @if ($pages->total() > 0)
                <section class="mt-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ __('page.latest_pages') }}</h5>
                            <ul class="list-group list-group-flush">
                                @foreach ($pages as $page)
                                    <li class="list-group-item">
                                        <strong><a href="{{ route('panel.page.edit', $page->url ? $page->url : $page->title) }}">{{ $page->title }}</strong></a><br> | Status: {{ $post->status->name ?? __('page.no_status') }}||
                                        <small>{{ __('page.author') }}: {{ $page->user->name ?? __('page.no_author') }} | {{ __('page.date') }}: {{ $page->created_at->format('Y-m-d') }}</small>
                                        <form action="{{ route('panel.page.remove', $page->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-md btn-icon float-end" title="{{ __('page.delete_page') }}" onclick="return confirm('Czy na pewno chcesz usunąć ten stronę?')"><i class="fa-solid fa-trash-can"></i></button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </section>
            @else
            <div class="card shadow-sm mt-4">
                <div class="card-title p-4">
                    <p class="fs-120">{{ __('page.not_created_yet') }} <a href="{{ route('panel.page.create') }}">{{ __('page.create_page') }}</a></p>
            @endif
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
