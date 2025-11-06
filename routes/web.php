<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoIndex;
use App\Livewire\User\UserCreate;
use App\Livewire\User\UserEdit;
use App\Livewire\User\UserIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', Login::class)->name('login');

Route::get('/dashboard', Dashboard::class)->middleware('auth')->name('dashboard');

Route::get('/user/create', UserCreate::class)->name('CreateUser');

Route::get('/user', UserIndex::class)->middleware('auth')->name('IndexUser');

Route::get('/user/edit{id}', UserEdit::class)->middleware('auth')->name('EditUser');

Route::get('/produto/create', ProdutoCreate::class)->name('ProdutoCreate');

Route::get('/produto', ProdutoIndex::class)->name('Produto');