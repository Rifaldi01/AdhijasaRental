<?php

namespace Database\\Seeders;

use Illuminate\\Database\\Seeder;
use Spatie\\Permission\\Models\\Role;

class RoleSeeder extends Seeder
{
    /**
     * Create the application's standard roles without duplicating existing ones.
     */
    public function run(): void
    {
        foreach (['superAdmin', 'manager', 'admin', 'gudang'] as $roleName) {
            Role::findOrCreate($roleName, 'web');
        }
    }
}
