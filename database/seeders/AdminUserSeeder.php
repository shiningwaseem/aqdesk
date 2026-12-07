<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->firstOrFail();

        $admin = User::updateOrCreate(
            [
                'email' => 'admin@aqdesk.test',
            ],
            [
                'role_id' => $adminRole->id,
                'name' => 'AQDesk Administrator',
                'password' => Hash::make(env('ADMIN_SEED_PASSWORD', 'change-me-before-seeding')),
                'is_active' => true,
            ]
        );

        UserProfile::firstOrCreate([
            'user_id' => $admin->id,
        ]);
    }
}