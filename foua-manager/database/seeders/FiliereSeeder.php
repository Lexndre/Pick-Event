<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Filiere::create(['title' => 'Marketing']);
        Filiere::create(['title' => 'Administration des entreprises']);
        Filiere::create(['title' => 'Informatique']);
        Filiere::create(['title' => 'Finance Comptabilite']);
    }
}
