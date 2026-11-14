
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('section_cards', function (Blueprint $table) {
            $table->id();

            // Powiązanie z sekcją
            $table->foreignId('section_id')
                ->constrained('sections')
                ->cascadeOnDelete();

            // Treść karty
            $table->string('title', 255)->nullable();
            $table->string('subtitle', 255)->nullable();
            $table->text('description')->nullable();

            // Grafika i ikona
            $table->string('image_path', 500)->nullable();
            $table->string('image_alt', 255)->nullable();
            $table->string('icon', 100)->nullable();

            // Link
            $table->string('link_url', 2048)->nullable();
            $table->string('link_label', 100)->nullable();
            $table->string('link_target', 20)->default('_self');

            // Indywidualne style karty
            $table->json('styles')->nullable();

            // Kolejność i widoczność
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Optymalizacja pobierania kart
            $table->index(
                ['section_id', 'sort_order'],
                'section_cards_order_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('section_cards');
    }
};
