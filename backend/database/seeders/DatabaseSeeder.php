<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Publication;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $user = User::factory()->create([
            'name' => 'Admin Digital One',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);


        Publication::factory(20)
            ->for($user)
            ->create();
    }
}
