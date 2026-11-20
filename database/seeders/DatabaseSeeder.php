<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // The shelter's staff. Every password is "password".
        $staff = [
            ['Dana Brooks', 'dana@example.com'],      // shelter director
            ['Marcus Reid', 'marcus@example.com'],    // shelter manager
            ['Priya Shah', 'priya@example.com'],      // adoption counselor
            ['Leo Martinez', 'leo@example.com'],      // vet tech
            ['Emma Clarke', 'emma@example.com'],      // volunteer
            ['Sam Okafor', 'sam@example.com'],        // volunteer
            ['Nora Patel', 'nora@example.com'],       // new adoption counselor, starts next week
        ];

        foreach ($staff as [$name, $email]) {
            User::factory()->create(['name' => $name, 'email' => $email]);
        }

        $this->call(ShelterSeeder::class);
    }
}
