<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::create(["name" => "admin"]);
        $blogerRole = Role::create(["name" => "bloger"]);

        Permission::create(["name" => "admin.home"])->syncRoles([$adminRole, $blogerRole]);
        Permission::create(["name" => "admin.categories.index"])->assignRole($adminRole);
        Permission::create(["name" => "admin.categories.create"])->assignRole($adminRole);

        
        Permission::create(["name" => "admin.tags.index"])->assignRole($adminRole);
        Permission::create(["name" => "admin.tags.create"])->assignRole($adminRole);

        Permission::create(["name" => "admin.posts.index"])->syncRoles([$adminRole, $blogerRole]);
        Permission::create(["name" => "admin.posts.create"])->syncRoles([$adminRole, $blogerRole]);
    }
}
