<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Models\Page;
use App\Models\Home;
use App\Models\Post;
use App\Models\Section;
use Throwable;

class SectionController extends Controller
{
    /**
     * Dodawanie nowej sekcji do Page, Home lub Post.
     */
    public function store(Request $request, string $ownerType, int $ownerId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'type' => 'required|in:text,cards,image,cta',
            'title' => 'nullable|string|max:255',
        ]);

        $models = [
            'page' => Page::class,
            'home' => Home::class,
            'post' => Post::class,
        ];

        abort_unless(array_key_exists($ownerType, $models), 404);

        $owner = $models[$ownerType]::findOrFail($ownerId);

        $owner->sections()->create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'title' => $validated['title'] ?? null,
            'sort_order' => ($owner->sections()->max('sort_order') ?? -1) + 1,
            'is_active' => true,
        ]);

        return back()->with('success', 'Sekcja została dodana.');
    }

    /**
     * Aktualizacja sekcji i jej kart.
     */
    public function update(Request $request, Section $section)
    {
        // 1. Walidacja danych sekcji.
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'type' => 'required|in:text,cards,image,cta',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',

            'settings' => 'nullable|array',
            'styles' => 'nullable|array',

            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',

            // 2. Walidacja kart.
            'cards' => 'nullable|array',
            'cards.*.id' => 'nullable|integer',
            'cards.*.title' => 'nullable|string|max:255',
            'cards.*.subtitle' => 'nullable|string|max:255',
            'cards.*.description' => 'nullable|string',

            'cards.*.image' => 'nullable|image|max:5120',
            'cards.*.image_alt' => 'nullable|string|max:255',
            'cards.*.icon' => 'nullable|string|max:100',

            'cards.*.link_url' => 'nullable|string|max:2048',
            'cards.*.link_label' => 'nullable|string|max:100',
            'cards.*.link_target' => 'nullable|in:_self,_blank',

            'cards.*.styles' => 'nullable|array',
            'cards.*.styles.background_color' => 'nullable|string|max:50',
            'cards.*.styles.text_color' => 'nullable|string|max:50',
            'cards.*.styles.text_align' => 'nullable|in:left,center,right',
            'cards.*.styles.border_radius' => 'nullable|numeric|min:0',
            'cards.*.styles.padding' => 'nullable|string|max:50',
        ]);

        // 3. Przygotowanie ścieżek zdjęć.
        // Nowe pliki usuniemy w przypadku błędu transakcji.
        $newImages = [];

        // Stare pliki usuniemy dopiero po poprawnym zapisie.
        $oldImages = [];

        try {
            DB::transaction(function () use (
                $request,
                $section,
                $validated,
                &$newImages,
                &$oldImages
            ) {
                // 4. Aktualizacja podstawowych danych sekcji.
                $section->update([
                    'name' => $validated['name'],
                    'type' => $validated['type'],
                    'title' => $validated['title'] ?? null,
                    'subtitle' => $validated['subtitle'] ?? null,
                    'content' => $validated['content'] ?? null,
                    'settings' => $validated['settings'] ?? $section->settings,
                    'styles' => $validated['styles'] ?? $section->styles,
                    'sort_order' => $validated['sort_order'] ?? $section->sort_order,
                    'is_active' => $validated['is_active'] ?? $section->is_active,
                ]);

                // 5. Obsługujemy karty tylko dla sekcji typu cards.
                if ($section->type !== 'cards') {
                    return;
                }

                $cards = $validated['cards'] ?? [];

                // Zapamiętujemy ID kart przesłanych z formularza.
                $submittedCardIds = [];

                // 6. Dodawanie nowych i aktualizacja istniejących kart.
                foreach ($cards as $index => $cardData) {

                    $card = null;

                    // Jeżeli karta ma ID, musi należeć do aktualnej sekcji.
                    if (!empty($cardData['id'])) {
                        $card = $section->cards()->find($cardData['id']);

                        if (!$card) {
                            throw ValidationException::withMessages([
                                'cards' => 'Jedna z kart nie należy do tej sekcji.',
                            ]);
                        }

                        $submittedCardIds[] = $card->id;
                    }

                    // 7. Przygotowanie danych karty.
                    $data = [
                        'type' => 'card',
                        'title' => $cardData['title'] ?? null,
                        'subtitle' => $cardData['subtitle'] ?? null,
                        'description' => $cardData['description'] ?? null,
                        'image_alt' => $cardData['image_alt'] ?? null,
                        'icon' => $cardData['icon'] ?? null,
                        'link_url' => $cardData['link_url'] ?? null,
                        'link_label' => $cardData['link_label'] ?? null,
                        'link_target' => $cardData['link_target'] ?? '_self',
                        'styles' => $cardData['styles'] ?? [],
                        'sort_order' => $index,
                        'is_active' => true,
                    ];

                    // 8. Obsługa nowego zdjęcia.
                    if ($request->hasFile("cards.$index.image")) {

                        $imagePath = $request
                            ->file("cards.$index.image")
                            ->store('section_card', 'public');

                        $newImages[] = $imagePath;

                        // Zapamiętujemy poprzednie zdjęcie do usunięcia.
                        if ($card && $card->image_path) {
                            $oldImages[] = $card->image_path;
                        }

                        $data['image_path'] = $imagePath;
                    }

                    // 9. Zapis karty.
                    if ($card) {
                        $card->update($data);
                    } else {
                        $newCard = $section->cards()->create($data);

                        // Nowa karta również znajduje się na liście przesłanych kart.
                        $submittedCardIds[] = $newCard->id;
                    }
                }

                // 10. Usuwanie kart, których nie ma już w formularzu.
                $cardsQuery = $section->cards();

                if (!empty($submittedCardIds)) {
                    $cardsQuery->whereNotIn('id', $submittedCardIds);
                }

                $cardsToDelete = $cardsQuery->get();

                foreach ($cardsToDelete as $cardToDelete) {
                    if ($cardToDelete->image_path) {
                        $oldImages[] = $cardToDelete->image_path;
                    }

                    $cardToDelete->delete();
                }
            });

            // 11. Po udanej transakcji usuwamy stare zdjęcia.
            foreach (array_unique($oldImages) as $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }

        } catch (Throwable $exception) {

            // Jeżeli zapis się nie udał, usuwamy nowe pliki.
            foreach ($newImages as $newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        return back()->with(
            'success',
            'Sekcja i jej karty zostały zapisane.'
        );
    }
}
