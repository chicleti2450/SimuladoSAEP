<?php

use App\Livewire\Livro\LivroCreate;
use App\Livewire\Livro\LivroEdit;
use App\Livewire\Livro\LivroIndex;
use Illuminate\Support\Facades\Route;

Route::get('Livro/LivroCreate', LivroCreate::class)->name('livro.create');

Route::get('Livro/LivroEdit', LivroEdit::class)->name('livro');

Route::get('Livro/LivroIndex', LivroIndex::class)->name('livro.index');