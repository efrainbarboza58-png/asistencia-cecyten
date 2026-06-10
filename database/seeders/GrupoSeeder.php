<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grupo;

class GrupoSeeder extends Seeder
{
    public function run(): void
    {
        $grupos = [
            '1A','1B',
            '2A','2B',
            '3A','3B',
            '4A','4B',
            '5A','5B',
            '6A','6B'
        ];

        foreach ($grupos as $g) {
            Grupo::firstOrCreate([
                'nombre' => $g
            ]);
        }
    }
}