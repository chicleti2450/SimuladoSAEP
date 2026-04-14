<?php

namespace Database\Seeders;

use App\Models\Livro;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LivroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Livro::create([
            'titulo'=> 'A biblioteca da meia-noite',
            'autor'=> 'Matt Haig',
            'genero'=> 'Romance, Literatura fantástica, Ficção científica, Ficção filosófica',
            'ano_publicacao'=> '2020/08/13'
            
        ]);
    }
}
