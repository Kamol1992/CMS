<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up()
    {
        // 1) dodajemy nullable status_id
        Schema::table('posts', function (Blueprint $table) {
            $table->foreignId('status_id')->nullable()->after('status')->constrained('statuses')->nullOnDelete();
        });

        // 2) mapujemy istniejące wartości status (string key) -> status_id
        $map = DB::table('statuses')->pluck('id', 'key')->toArray();

        foreach (DB::table('posts')->select('id','status')->get() as $post) {
            if ($post->status !== null && isset($map[$post->status])) {
                DB::table('posts')->where('id', $post->id)->update(['status_id' => $map[$post->status]]);
            }
        }

        // 3) (opcjonalnie) usuwamy starą kolumnę status (string)
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }

    public function down()
    {
        // 1) przywracamy kolumnę status (string)
        Schema::table('posts', function (Blueprint $table) {
            $table->string('status')->nullable()->after('status_id');
        });

        // 2) mapujemy z powrotem status_id -> status.key
        $mapIdToKey = DB::table('statuses')->pluck('key', 'id')->toArray();

        foreach (DB::table('posts')->select('id','status_id')->get() as $post) {
            if ($post->status_id !== null && isset($mapIdToKey[$post->status_id])) {
                DB::table('posts')->where('id', $post->id)->update(['status' => $mapIdToKey[$post->status_id]]);
            }
        }

        // 3) usuwamy FK i kolumnę status_id
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['status_id']);
            $table->dropColumn('status_id');
        });
    }
};
