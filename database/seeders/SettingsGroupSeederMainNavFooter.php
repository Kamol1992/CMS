<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Settings_groups;

class SettingsGroupSeederMainNavFooter extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Settings_groups::create([
            'name' => 'Main'
        ]);
        Settings_groups::create([
            'name' => 'Navigation'
        ]);
        Settings_groups::create([
            'name' => 'Footer'
        ]);
    }
}
