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
                    <h2 class="mb-0">{{ __('post.post_list') }}</h2>
                    <small class="text-muted">{{ __('post.menu_summary') }}</small>
                </div>
                <div>
                    <a href="{{ route('panel.post.create') }}" class="btn btn-primary">{{ __('post.create_post') }}</a>
                </div>
            </div>

            <div class="row g-3">
                <x-dashboard-card
                    title="{{ __('menu.posts') }}"
                    :text="__('menu.count_posts') . ': <strong>' . $posts->total() . '</strong>'"
                    link="{{ route('panel.post.create')}}"
                    button="{{ __('post.create_post') }}"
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
            @if ($posts->total() > 0)
                <section class="mt-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ __('post.latest_posts') }}</h5>
                            <ul class="list-group list-group-flush">
                                @foreach ($posts as $post)
                                    <li class="list-group-item">
                                        <strong><a href="{{ route('panel.post.edit', $post->url ? $post->url : $post->title) }}">{{ $post->title }}</strong></a><br> | Status: {{ $post->status->name ?? __('post.no_status') }}||
                                        <small>{{__('post.author')}}: {{ $post->user->name ?? __('post.no_author') }} | {{ __('post.data') }}: {{ $post->created_at->format('Y-m-d') }}</small>
                                        <form action="{{ route('panel.post.remove', $post->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-md btn-icon float-end" title="{{ __('post.delete_post') }}" onclick="return confirm('Czy na pewno chcesz usunąć ten wpis?')"><i class="fa-solid fa-trash-can"></i></button>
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
                    <p class="fs-120">{{ __('post.not_posted_yet') }} <a href="{{ route('panel.post.create') }}">{{ __('post.create_post') }}</a></p>
                </div>

            </div>
            @endif

        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
