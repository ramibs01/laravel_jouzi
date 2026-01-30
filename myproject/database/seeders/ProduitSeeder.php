<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        public function run()
{
    Produit::create([
        'nom' => 'Ordinateur Portable',
        'prix' => 2499.99,
        'description' => 'Un PC performant pour le travail.',
    ]);

    Produit::create([
        'nom' => 'Smartphone',
        'prix' => 1299.00,
        'description' => 'Téléphone dernière génération.',
    ]);

    Produit::create([
        'nom' => 'Casque Audio',
        'prix' => 199.50,
        'description' => 'Casque haute qualité sonore.',
    ]);
    }
}
