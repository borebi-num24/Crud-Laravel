<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AlunoController;
use App\Http\Controllers\Auth\GoogleController;

Route::get('/', function () {
    return view('welcome');
});

/*

 CRUD ALUNOS

*/

Route::get('/admin/alunos', [AlunoController::class, 'index'])
->name('admin.alunos');

Route::get('/admin/alunos/adicionar', [AlunoController::class, 'adicionar'])
->name('admin.alunos.adicionar');

Route::post('/admin/alunos/salvar', [AlunoController::class, 'salvar'])
->name('admin.alunos.salvar');

Route::get('/admin/alunos/editar/{id}', [AlunoController::class, 'editar'])
->name('admin.alunos.editar');

Route::put('/admin/alunos/atualizar/{id}', [AlunoController::class, 'atualizar'])
->name('admin.alunos.atualizar');

Route::get('/admin/alunos/excluir/{id}', [AlunoController::class, 'excluir'])
->name('admin.alunos.excluir');
// Redireciona o usuário para o Google
Route::get('/auth/google',
[GoogleController::class, 'redirectToGoogle'])->name('auth.google');
// Callback onde o Google retorna os dados do usuário
Route::get('/auth/google/callback',
[GoogleController::class, 'handleGoogleCallback']);