<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('link_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // np. Strona, Wpis, Własny link
            $table->string('slug')->unique(); // np. strona, wpis, custom
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('link_types');
    }
};
