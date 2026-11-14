{{--
<li class="{{ $item->childrenRecursive->count() ? 'has-submenu' : '' }}">
    <a href="{{ $item->url }}">{{ $item->name }}</a>

    @if ($item->childrenRecursive->count())
        <ul class="submenu">
            @foreach ($item->childrenRecursive as $child)
                @include('components.menu-item', ['item' => $child])
            @endforeach
        </ul>
    @endif
</li> --}}


@php
    $hasChildren = $item->childrenRecursive->count() > 0;
@endphp

<li class="nav-item {{ $hasChildren ? 'has-submenu' : '' }}">

    <a
        class="nav-link"
        href="{{ $item->url }}"
    >
        {{ $item->name }}
    </a>

    @if ($hasChildren)
        <ul class="submenu">
            @foreach ($item->childrenRecursive as $child)
                @include('components.menu-item', [
                    'item' => $child
                ])
            @endforeach
        </ul>
    @endif

</li>

