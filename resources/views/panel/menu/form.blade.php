

 <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @else
        @method('POST')
    @endif

    {{-- NAZWA --}}
    <div class="mb-3">
        <label class="form-label">Nazwa wyświetlana w menu</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $item->name ?? '') }}" required>
    </div>

    {{-- TYP LINKU --}}
    <div class="mb-3">
        <label class="form-label">Typ linku</label>
        <select name="link_type_id" id="menuType" class="form-select" required>
            @foreach($link_types as $type)
                <option value="{{ $type->id }}" {{ old('link_type_id', $item->link_type_id ?? '') == $type->id ? 'selected' : '' }}>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- WYBÓR STRONY --}}
    <div class="mb-3" id="pageSelect">
        <label class="form-label">Wybierz stronę</label>
        <select name="page_id" class="form-select">
            <option value="">-- Wybierz stronę --</option>
            @foreach ($pages as $page)
                <option value="{{ $page->id }}" {{ old('page_id', $item->page_id ?? '') == $page->id ? 'selected' : '' }}>
                    {{ $page->title }} ({{ $page->url }})
                </option>
            @endforeach
        </select>
    </div>

    {{-- WYBÓR WPISU --}}
    <div class="mb-3 d-none" id="postSelect">
        <label class="form-label">Wybierz wpis</label>
        <select name="post_id" class="form-select">
            <option value="">-- Wybierz wpis --</option>
            @foreach ($posts as $post)
                <option value="{{ $post->id }}" {{ old('post_id', $item->post_id ?? '') == $post->id ? 'selected' : '' }}>
                    {{ $post->title }} ({{ $post->url }})
                </option>
            @endforeach
        </select>
    </div>

    {{-- CUSTOM LINK --}}
    <div class="mb-3 d-none" id="customUrl">
        <label class="form-label">Adres URL</label>
        <input type="text" name="custom_url" class="form-control" value="{{ old('custom_url', $item->url ?? '') }}" placeholder="https://example.com">
    </div>

    {{-- RODZIC --}}
    <div class="mb-3">
        <label class="form-label">Rodzic (poziom menu)</label>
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
        <label class="form-label">Kolejność</label>
        <input type="number" name="order" class="form-control" value="{{ old('order', $item->order ?? '') }}" value="0">
    </div>

    {{-- AKTYWNOŚĆ --}}
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active ?? '') ? 'checked' : '' }}>
        <label class="form-check-label">Widoczne w menu</label>
    </div>

    <button type="submit" class="btn btn-primary w-100">{{ $submitLabel }}</button>

{{-- <?php
// @dd($pages, $posts, $menus, $menu_items)
?> --}}

</form>


<script>
document.getElementById('menuType').addEventListener('change', function () {
    let type = this.value;

    document.getElementById('pageSelect').classList.add('d-none');
    document.getElementById('postSelect').classList.add('d-none');
    document.getElementById('customUrl').classList.add('d-none');

    if (type === '1') document.getElementById('pageSelect').classList.remove('d-none');
    if (type === '2') document.getElementById('postSelect').classList.remove('d-none');
    if (type === '3') document.getElementById('customUrl').classList.remove('d-none');
});
</script>
