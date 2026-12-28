<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Add a demo login and sample tickets. For local use only.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'demo@example.com'],
            ['name' => 'Demo Agent', 'password' => 'password'],
        );

        if (Ticket::doesntExist()) {
            Ticket::factory(12)->create();
        }
    }
}
