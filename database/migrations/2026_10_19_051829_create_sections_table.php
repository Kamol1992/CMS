
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();

            // Relacja polimorficzna: Page, Home, Post
            $table->morphs('sectionable');

            // Informacje o sekcji
            $table->string('name', 150);
            $table->string('type', 50);

            // Treść sekcji
            $table->string('title', 255)->nullable();
            $table->string('subtitle', 255)->nullable();
            $table->longText('content')->nullable();

            // Konfiguracja i style JSON
            $table->json('settings')->nullable();
            $table->json('styles')->nullable();

            // Kolejność i widoczność
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Optymalizacja pobierania sekcji
            $table->index(
                ['sectionable_type', 'sectionable_id', 'sort_order'],
                'sections_owner_order_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
