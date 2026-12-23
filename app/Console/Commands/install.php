<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Throwable;

class install extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install Rental Adhijasa';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $this->newLine();

        $this->components->info('ADHIJASARENTAL INSTALLER');

        $this->newLine();

        // 1. Check database connection
        $this->components->task('Checking database connection', function () {
            DB::connection()->getPdo();

            return true;
        });

        // 2. Run migrations
        $this->components->task('Running database migrations', function () {
            return $this->call('migrate', [
                    '--force' => true,
                ]) === self::SUCCESS;
        });

        // 3. Clear permission cache
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // 4. Create roles
        $roles = [
            'superAdmin',
            'admin',
            'manager',
            'gudang',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            $this->components->info("Role {$roleName} ready");
        }

        // 5. Assign all existing permissions to Super Admin
        $superAdminRole = Role::findByName('superAdmin', 'web');

        $permissions = Permission::where('guard_name', 'web')->get();

        $superAdminRole->syncPermissions($permissions);

        $this->components->info(
            'Existing permissions assigned to Super Admin'
        );

        // 6. Create Super Admin account
        $this->newLine();

        $this->components->info('SUPER ADMIN ACCOUNT SETUP');

        $email = $this->ask('Super Admin email');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->components->error('Invalid email address.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            if (!$this->confirm(
                'This email already exists. Assign Super Admin role to this user?'
            )) {
                $this->components->warn('Account setup skipped.');

                return self::SUCCESS;
            }
        } else {
            $name = $this->ask('Super Admin name');

            $password = $this->secret('Super Admin password');

            $passwordConfirmation = $this->secret('Confirm password');

            if (strlen($password) < 8) {
                $this->components->error(
                    'Password must contain at least 8 characters.'
                );

                return self::FAILURE;
            }

            if ($password !== $passwordConfirmation) {
                $this->components->error('Passwords do not match.');

                return self::FAILURE;
            }

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
            ]);
        }

        // 7. Assign role
        $user->assignRole('superAdmin');

        $this->newLine();

        $this->components->success('INSTALLATION COMPLETED');

        $this->table(
            ['Item', 'Status'],
            [
                ['Database migration', 'Completed'],
                ['Spatie roles', 'Completed'],
                ['Super Admin permissions', 'Synchronized'],
                ['Super Admin account', 'Ready'],
            ]
        );

        return self::SUCCESS;
    }
}
