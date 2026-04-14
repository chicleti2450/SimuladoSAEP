<?php

namespace App\Livewire\Livro;

use App\Models\Livro;
use Livewire\Component;

class LivroCreate extends Component
{
    public $titulo;
    public $autor;
    public $genero;
    public $ano_publicacao;

    public function store()
    {
        Livro::create([
            'titulo' => $this->titulo,
            'autor' => $this->autor,
            'genero' => $this->genero,
            'ano_publicação' => $this->ano_publicacao
        ]);

        session()->flash('sucesso', 'Cadastrado');
        return redirect()->route('livro.LivroCreate');
    }

    public function render()
    {
        return view('livewire.livro.livro-create');
    }
}
