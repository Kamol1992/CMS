<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();    // np. 'draft', 'published', 'archived'
            $table->string('name')->nullable();             // czytelna nazwa np. 'Szkic', 'Opublikowany'
            $table->timestamp('withdrawn_on')->nullable();
            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('statuses');
    }
};
