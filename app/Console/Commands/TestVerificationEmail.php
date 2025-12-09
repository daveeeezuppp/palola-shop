<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestVerificationEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-verification-email {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test user and send verification email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        // Create a test user
        $user = User::create([
            'name' => 'Test User',
            'email' => $email,
            'password' => Hash::make('password123'),
        ]);
        
        // Send verification email
        $user->sendEmailVerificationNotification();
        
        $this->info("Test user created and verification email sent to {$email}");
        
        return 0;
    }
}
