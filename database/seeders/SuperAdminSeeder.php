<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class SuperAdminSeeder extends Seeder
{
    /**
     * Create the first Super Admin from private environment variables.
     */
    public function run(): void
    {
        $name = trim((string) config('superadmin.name'));
        $email = trim((string) config('superadmin.email'));
        $password = (string) config('superadmin.password');

        if ($name === '' || $email === '' || $password === '') {
            throw new RuntimeException(
                'Set SUPERADMIN_NAME, SUPERADMIN_EMAIL, and SUPERADMIN_PASSWORD in .env before seeding.'
            );
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('SUPERADMIN_EMAIL must be a valid email address.');
        }

        if (strlen($password) < 12) {
            throw new RuntimeException('SUPERADMIN_PASSWORD must contain at least 12 characters.');
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
            ]
        );

        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $user->syncRoles(['superAdmin']);
    }
}
