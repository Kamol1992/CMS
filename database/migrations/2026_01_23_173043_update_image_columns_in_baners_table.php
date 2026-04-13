<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('baners', function (Blueprint $table) {
            $table->renameColumn('image_path', 'image');
            $table->string('image_alt')->nullable();
        });
    }

    public function down()
    {
        Schema::table('baners', function (Blueprint $table) {
            $table->renameColumn('image', 'image_path');
            $table->dropColumn('image_alt');
        });
    }

};
