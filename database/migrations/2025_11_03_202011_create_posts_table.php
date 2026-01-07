<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('content');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // autor wpisu
            $table->string('url')->unique();
            $table->string('excerpt')->nullable();
            $table->integer('status')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description')->nullable();
            $table->string('path');
            $table->string('alt')->nullable();
            $table->timestamp('withdrawn_on')->nullable();
            $table->foreignId('withdrawn_who')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            // $table->softDeletes(); // odkomentuj jeśli chcesz soft delete
        });
    }

    public function down()
    {
        Schema::dropIfExists('posts');
    }
};
