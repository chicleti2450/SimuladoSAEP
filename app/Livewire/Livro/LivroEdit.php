<?php

namespace App\Livewire\Livro;

use App\Models\Livro;
use Livewire\Component;

class LivroEdit extends Component
{

    public $titulo;
    public $autor;
    public $genero;
    public $ano_publicacao;
    public $livroId;

    public function mount($id)
    {
        $livro = Livro::find($id);

        $this->livroId = $livro->id;
        $this->titulo = $livro->titulo;
        $this->autor = $livro->autor;
        $this->genero = $livro->genero;
        $this->ano_publicacao = $livro->ano_publicacao;
    }

    public function uptade()
    {
        $livro = Livro::find($this->livroId);

        $livro->titulo = $this->titulo;
        $livro->autor = $this->autor;
        $livro->genero = $this->genero;
        $livro->ano_publicacao = $this->ano_publicacao;

        $livro->save();

        session()->flash('sucesso', 'Atualizado');
        return redirect()->route('livro.LivroEdit');
    }

    public function render()
    {
        return view('livewire.livro.livro-edit');
    }
}
