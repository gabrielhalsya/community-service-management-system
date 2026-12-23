<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BootstrapAdmin extends Command
{
    protected $signature = 'app:bootstrap-admin';

    protected $description = 'Create the first super administrator from environment settings.';

    public function handle(): int
    {
        $settings = config('community.bootstrap_admin', []);
        $name = trim((string) ($settings['name'] ?? ''));
        $email = Str::lower(trim((string) ($settings['email'] ?? '')));
        $password = (string) ($settings['password'] ?? '');

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 14) {
            $this->error('Set BOOTSTRAP_ADMIN_NAME, a valid BOOTSTRAP_ADMIN_EMAIL, and a BOOTSTRAP_ADMIN_PASSWORD of at least 14 characters.');
            return self::FAILURE;
        }

        if (User::query()->exists()) {
            $this->warn('Users already exist. No administrator was created or changed.');
            return self::SUCCESS;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $this->info('Initial super administrator created. Remove the bootstrap credentials from the environment and rotate any secret used during setup.');

        return self::SUCCESS;
    }
}
