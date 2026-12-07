<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->updateOrInsert(
            ['slug' => 'admin'],
            [
                'name' => 'Administrator',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('roles')->updateOrInsert(
            ['slug' => 'user'],
            [
                'name' => 'User',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}