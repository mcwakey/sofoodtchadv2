<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (config('control-room.role_defaults') as $name => $permissions) {
            Role::updateOrCreate(['name' => $name], ['permissions' => $permissions]);
        }
    }
}
