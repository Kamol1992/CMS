<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // wyczyść cache uprawnień
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // uprawnienia
        Permission::firstOrCreate(['name' => 'edit']);
        Permission::firstOrCreate(['name' => 'view panel']);

        // rola admin
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo(['edit', 'view panel']);

        // rola editor
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $editor->givePermissionTo(['edit']); // editor może edytować, ale nie ma pełnego panelu
    }
}
?>

