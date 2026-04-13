<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LinkTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('link_types')->insert([
            ['name' =>'Page', 'slug' => 'page'],
            ['name' =>'Blog', 'slug' => 'blog'],
            ['name' =>'Link', 'slug' => 'link'],
        ]);
    }
}
