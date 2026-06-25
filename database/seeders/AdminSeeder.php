<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ruststreet.com'],
            [
                'name'                 => 'Admin',
                'email'                => 'admin@ruststreet.com',
                'password'             => Hash::make(env('DEFAULT_ADMIN_PASSWORD')),
                'is_admin'             => true,
                'must_change_password' => true,
                'email_verified_at'    => now(),
                'ruststreet_uid'       => 'RS-ADMINUSER',
                'status'               => 'active',
            ]
        );

        // Create default profile
        User::where('email', 'admin@ruststreet.com')
            ->first()
            ->profile()
            ->updateOrCreate(
                [],
                ['display_name' => 'RustStreet Admin']
            );
    }
}