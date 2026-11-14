

 <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @else
        @method('POST')
    @endif

    {{-- NAZWA --}}
    <div class="mb-3">
        <label class="form-label">{{ __('menu.name') }}</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $item->name ?? '') }}" required>
    </div>

    {{-- TYP LINKU --}}
    <div class="mb-3">
        <label class="form-label">{{ __('menu.type_link') }}</label>
        <select name="link_type_id" id="menuType" class="form-select menuType" required>
            <option value="">-- {{ __('menu.chosen_url') }} --</option>
            @foreach($link_types as $type)
                <option value="{{ $type->id }}" {{ old('link_type_id', $item->link_type_id ?? '') == $type->id ? 'selected' : '' }}>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>
    </div>


    {{-- WYBÓR STRONY --}}
    <div class="mb-3 {{ isset($item) && $item->link_type_id == 1 ? '' : 'd-none' }} pageSelect" id="pageSelect">
        <label class="form-label">{{ __('menu.chosen_page') }}</label>
        <select name="page_id" class="form-select">
            @foreach ($pages as $page)
                <option value="{{ $page->id }}" {{ old('page_id', $item->page_id ?? '') == $page->id ? 'selected' : '' }}>
                    {{ $page->title }} ({{ $page->url }})
                </option>
            @endforeach
        </select>
    </div>

    {{-- WYBÓR WPISU --}}
    <div class="mb-3 {{ isset($item) && $item->link_type_id == 2 ? '' : 'd-none' }} postSelect" id="postSelect">
        <label class="form-label">{{ __('menu.chosen_post') }}</label>
        <select name="post_id" class="form-select">
            @foreach ($posts as $post)
                <option value="{{ $post->id }}" {{ old('post_id', $item->post_id ?? '') == $post->id ? 'selected' : '' }}>
                    {{ $post->title }} ({{ $post->url }})
                </option>
            @endforeach
        </select>
    </div>

    {{-- CUSTOM LINK --}}
    <div class="mb-3 {{ isset($item) && $item->link_type_id == 3 ? '' : 'd-none' }} customUrl" id="customUrl">
        <label class="form-label">{{ __('menu.custom_url') }}</label>
        <input type="text" name="custom_url" class="form-control customUrlInput" value="{{ old('custom_url', $item->url ?? '') }}" placeholder="https://example.com">
    </div>

    {{-- RODZIC --}}
    <div class="mb-3">
        <label class="form-label">{{ __('menu.parent_menu') }}</label>
        <select name="parent_id" class="form-select">
            <option value=""{{ old('parent_id', $item->parent_id ?? '') == '' ? 'selected' : '' }}">Brak (poziom 1)</option>
            @foreach ($menus as $menu)
                @if(!isset($item) || $item->id !== $menu->id) {{-- Nie pokazuj samego siebie jako rodzica --}}
                    <option value="{{ $menu->id }}"{{ old('parent_id', $item->parent_id ?? '') == $menu->id ? 'selected' : '' }}>{{ $menu->name }}</option>
                @endif
            @endforeach
        </select>
    </div>

    {{-- KOLEJNOŚĆ --}}
    <div class="mb-3">
        <label class="form-label">{{ __('menu.order') }}</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $item->order ?? '') }}" value="0" required>
    </div>

    {{-- AKTYWNOŚĆ --}}
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active ?? '') ? 'checked' : '' }}>
        <label class="form-check-label">{{ __('menu.active_menu') }}</label>
    </div>

    <button type="submit" class="btn btn-primary w-100">{{ $submitLabel }}</button>

{{-- <?php
// @dd($pages, $posts, $menus, $menu_items)
?> --}}

</form>


<script>
//     console.log('menu!');
// document.addEventListener('change', function (e) {
//     if (!e.target.classList.contains('menuType')) return;

//     let wrapper = e.target.closest('form'); // działa w każdym formularzu
//     let type = e.target.value;

//     wrapper.querySelector('.pageSelect').classList.add('d-none');
//     wrapper.querySelector('.postSelect').classList.add('d-none');
//     wrapper.querySelector('.customUrl').classList.add('d-none');

//     if (type === '1') wrapper.querySelector('.pageSelect').classList.remove('d-none');
//     if (type === '2') wrapper.querySelector('.postSelect').classList.remove('d-none');
//     if (type === '3') {
//         wrapper.querySelector('.customUrl').classList.remove('d-none');
//         wrapper.querySelector('.customUrlInput').setAttribute('required', 'required');
//     } else {
//         wrapper.querySelector('.customUrlInput').removeAttribute('required');
//     }
// });
// </script>
{{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
