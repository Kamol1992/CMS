<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {

            // Typ linku (page / post / custom)
            $table->foreignId('link_type_id')
                ->nullable()
                ->after('parent_id')
                ->constrained('link_types');

            // Relacja do tabeli pages
            $table->foreignId('page_id')
                ->nullable()
                ->after('link_type_id')
                ->constrained('pages')
                ->nullOnDelete();

            // Relacja do tabeli posts
            $table->foreignId('post_id')
                ->nullable()
                ->after('page_id')
                ->constrained('posts')
                ->nullOnDelete();
            $table->string('url')->nullable()->after('post_id');
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropForeign(['link_type_id']);
            $table->dropForeign(['page_id']);
            $table->dropForeign(['post_id']);
            $table->dropColumn(['link_type_id', 'page_id', 'post_id','url']);
        });
    }
};
