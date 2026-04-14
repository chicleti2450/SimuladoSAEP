<?php

namespace App\Livewire\Livro;

use App\Models\Livro;
use Livewire\Component;

class LivroIndex extends Component
{
    public function delete($id){
        Livro::find($id)->delete();

        session()->flash('sucesso', 'Livro excluido');
    }

    public function render()
    {
        return view('livewire.livro.livro-index');
        $livros = Livro::all();

        return view('livewire.livro.livro-index', compact('livros'));
    }
}
