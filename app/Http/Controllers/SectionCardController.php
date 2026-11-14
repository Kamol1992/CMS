<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\SectionCard;
use Illuminate\Http\Request;

class SectionCardController extends Controller
{
    /**
 * Wyświetlenie elementów przypisanych do sekcji.
 */
    public function index(Section $section)
    {
        $cards = $section->cards()->get();

        return view('panel.sections.cards.index', compact(
            'section',
            'cards'
        ));
    }
    /**
     * Dodawanie elementu do sekcji.
     */
    public function store(Request $request, Section $section)
    {
        // Typ elementu zależy od typu sekcji.
        $allowedTypes = [
            'text' => 'text',
            'cards' => 'card',
            'image' => 'image',
            'cta' => 'cta',
        ];

        abort_unless(isset($allowedTypes[$section->type]), 422);

        $validated = $request->validate([
            'type' => 'required|in:text,card,image,cta',

            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',

            'image_path' => 'nullable|string|max:500',
            'image_alt' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:100',

            'link_url' => 'nullable|string|max:2048',
            'link_label' => 'nullable|string|max:100',
            'link_target' => 'nullable|in:_self,_blank',

            'styles' => 'nullable|array',

            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Nie pozwalamy dodać elementu innego typu
        // niż przewidziany dla danej sekcji.
        abort_unless(
            $validated['type'] === $allowedTypes[$section->type],
            422
        );

        // Automatyczne ustalenie kolejności.
        $sortOrder = $validated['sort_order']
            ?? (($section->cards()->max('sort_order') ?? 0) + 1);

        $validated['sort_order'] = $sortOrder;
        $validated['is_active'] = $validated['is_active'] ?? true;

        // section_id zostanie przypisane automatycznie.
        $section->cards()->create($validated);

        return back()->with(
            'success',
            'Element został dodany do sekcji.'
        );
    }


    /**
     * Aktualizacja elementu.
     */
    public function update(
        Request $request,
        Section $section,
        SectionCard $card
    ) {
        // Sprawdzamy, czy element należy do tej sekcji.
        $card = $section->cards()->findOrFail($card->id);

        $allowedTypes = [
            'text' => 'text',
            'cards' => 'card',
            'image' => 'image',
            'cta' => 'cta',
        ];

        abort_unless(isset($allowedTypes[$section->type]), 422);

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',

            'image_path' => 'nullable|string|max:500',
            'image_alt' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:100',

            'link_url' => 'nullable|string|max:2048',
            'link_label' => 'nullable|string|max:100',
            'link_target' => 'nullable|in:_self,_blank',

            'styles' => 'nullable|array',

            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $card->update($validated);

        return back()->with(
            'success',
            'Element został zaktualizowany.'
        );
    }


    /**
     * Usuwanie elementu.
     */
    public function destroy(
        Section $section,
        SectionCard $card
    ) {
        // Element musi należeć do wskazanej sekcji.
        $card = $section->cards()->findOrFail($card->id);

        $card->delete();

        return back()->with(
            'success',
            'Element został usunięty.'
        );
    }
}
