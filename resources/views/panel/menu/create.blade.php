
@include('panel.partials.head')

<body class="bg-light">

@include('panel.partials.menu')

<div class="d-flex">
    <!-- Sidebar -->
    @include('panel.partials.sidebar')
    <!-- END Sidebar -->
    <!-- Main content -->
    <main class="content p-4">
        <div class="container-fluid">

            <h2 class="mb-4">{{ __('menu.menu_manager') }}</h2>

            <div class="row">

                {{-- LEWA KOLUMNA – FORMULARZ --}}
                <div class="col-md-6">

                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            {{ __('menu.add_menu_item') }}
                        </div>

                        <div class="card-body">

                            @include('panel.menu.form', [
                                'action' => route('panel.menu.store'),
                                'method' => 'POST',
                                'submitLabel' => __('menu.add_menu_item'),
                            ])

                        </div>
                    </div>

                </div>

                {{-- PRAWA KOLUMNA – DRZEWO MENU --}}
                <div class="col-md-6">

                    <div class="card">
                        <div class="card-header bg-secondary text-white">
                            {{ __('menu.current_menu_items') }}
                        </div>

                        <div class="card-body">
                            <ul class="list-group">
                                @foreach ($menu_items as $item)
                                    @include('components.menu-item-panel', ['item' => $item])
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>



{{-- <script>
document.getElementById('menuType').addEventListener('change', function () {
    let type = this.value;

    document.getElementById('pageSelect').classList.add('d-none');
    document.getElementById('postSelect').classList.add('d-none');
    document.getElementById('customUrl').classList.add('d-none');

    if (type === 'page') document.getElementById('pageSelect').classList.remove('d-none');
    if (type === 'post') document.getElementById('postSelect').classList.remove('d-none');
    if (type === 'custom') document.getElementById('customUrl').classList.remove('d-none');
});
</script> --}}

</body>
