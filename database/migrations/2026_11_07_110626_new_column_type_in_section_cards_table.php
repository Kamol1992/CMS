
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('section_cards', function (Blueprint $table) {
            $table->string('type', 50)
                ->default('card')
                ->after('section_id');
        });
    }

    public function down(): void
    {
        Schema::table('section_cards', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
