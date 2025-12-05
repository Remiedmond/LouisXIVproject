<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {$this->call([
        AdminSeeder::class,
    ]);
    }
}


for ($i = 0; $i < 50; $i++) {
    \App\Models\Evenement::create([
        'titre' => 'Événement Historique n°' . $i,
        'description' => 'Un grand moment pour le Royaume de France...',
        'date_evenement' => fake()->dateTimeBetween('1643-01-01', '1715-12-31'),
    ]);
}
