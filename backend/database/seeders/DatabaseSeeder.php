<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Publication;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        // 1. Cria o usuário exigido no teste da Digital One
        $user = User::factory()->create([
            'name' => 'Admin Digital One',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // 2. Cria 20 publicações falsas amarradas a esse usuário
        // O método 'for' garante que o user_id seja preenchido corretamente
        Publication::factory(20)
            ->for($user)
            ->create();
    }
}
