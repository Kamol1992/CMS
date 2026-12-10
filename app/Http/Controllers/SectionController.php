<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Models\Page;
use App\Models\Home;
use App\Models\Post;
use App\Models\Section;
use App\Http\Requests\StoreSectionRequest;
use App\Http\Requests\UpdateSectionRequest;
use Throwable;

class SectionController extends Controller
{

    public function store(StoreSectionRequest $request, string $ownerType, int $ownerId)
    {
        $validated = $request->validated();
        Section::createSection($validated, $ownerType, $ownerId);
        return back()->with('success', 'Sekcja została dodana.');
    }

    /**
     * Aktualizacja sekcji i jej kart.
     */
    public function update(UpdateSectionRequest $request, Section $section)
    {
        $validated = $request->validated();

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

                // 4a. Obsługa zdjęcia tła sekcji.
                $styles = $section->styles ?? [];
                // Usuwanie aktualnego zdjęcia.
                if ($request->boolean('remove_background_image')) {
                    if (!empty($styles['background_image'])) {
                        $oldImages[] = $styles['background_image'];
                    }
                    unset($styles['background_image']);
                }
                // Upload nowego zdjęcia.
                if ($request->hasFile('background_image')) {
                    // Zapamiętujemy poprzednie zdjęcie.
                    if(!empty($styles['background_image'])) {
                        $oldImages[] = $styles['background_image'];
                    }
                    // Zapisujemy nowe zdjęcie.
                    $imagePath = $request->file('background_image')->store('sections', 'public');
                    $newImages[] = $imagePath;
                    $styles['background_image'] = $imagePath;
                }
                // Zapisujemy zaktualizowane styles.
                $section->update([
                    'styles' => $styles,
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

    public function destroy(Section $section)
    {
        $section = Section::removeSection($section);
        return back()->with('success', 'Sekcja i jej karty zostały usunięte.');
    }
}
