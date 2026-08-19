<li class="list-group-item">
    <div class="d-flex justify-content-between align-items-center">
        {{ $item->name }}
        <div>
            <button class="btn btn-md btn-icon" onclick="toggleEdit({{ $item->id }})">
                <i class="fa-solid fa-pen-to-square"></i>
            </button>
            <form action="{{ route('panel.menu.remove', $item->id) }}" method="POST" class="d-inline float-end">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-md btn-icon"
                onclick="{return confirm('Jeżeli usuwasz kategorię która zawiera podkategorię, pamiętaj, że podkategorie zostaną również usunięte')}"><i class="fa-solid fa-trash-can"></i></button>
            </form>
        </div>

    </div>

     {{-- FORMULARZ EDYCJI (DOMYŚLNIE UKRYTY) --}}
    <div id="edit-{{ $item->id }}" class="mt-3 p-3 border rounded d-none bg-light">
        @include('panel.menu.form',[
            'action' => route('panel.menu.update', $item->id),
            'method' => 'PUT',
            'submitLabel' => __('menu.edit_menu_item'),
        ])

    </div>


    @if ($item->childrenRecursive->count())
        <ul class="list-group mt-2 ms-4">
            @foreach ($item->childrenRecursive as $child)
                @include('components.menu-item-panel', ['item' => $child])
            @endforeach
        </ul>
    @endif
</li>


<script>
    function toggleEdit(id) {
        document.getElementById('edit-' + id).classList.toggle('d-none');
    }
</script>
