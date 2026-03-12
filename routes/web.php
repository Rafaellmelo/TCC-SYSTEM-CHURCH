<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MembroController;
use App\Http\Controllers\FinanceiroController;
use App\Http\Controllers\DashboardController;
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {

    // Página principal (lista de membros)
    Route::get('/membros', [MembroController::class, 'index'])->name('membros.index');

    // Formulário de criação de novo membro
    Route::get('/membros/create', [MembroController::class, 'create'])->name('membros.create');

    // Enviar o formulário e salvar no banco
    Route::post('/membros', [MembroController::class, 'store'])->name('membros.store');

    // Formulário para editar membro existente
    Route::get('/membros/{id}/edit', [MembroController::class, 'edit'])->name('membros.edit');

    // Atualizar os dados do membro
    Route::put('/membros/{id}', [MembroController::class, 'update'])->name('membros.update');

    // Excluir um membro
    Route::delete('/membros/{id}', [MembroController::class, 'destroy'])->name('membros.destroy');

    Route::get('/membros/pdf', [MembroController::class, 'gerarPDF'])
    ->middleware(['auth'])
    ->name('membros.pdf');

    // Formulário de pesquisa
    Route::get('/membros/pesquisa', [MembroController::class, 'formPesquisa'])->name('membros.formPesquisa');

    // Resultados da pesquisa
    Route::get('/membros/resultados', [MembroController::class, 'resultadoPesquisa'])->name('membros.resultadoPesquisa');

    Route::get('/membros/pesquisa/pdf', [MembroController::class, 'gerarPDFPesquisa'])->name('membros.gerarPDFPesquisa');


    // ROTAS FINANCEIRO
    Route::get('/financeiro', [FinanceiroController::class, 'index'])->name('financeiro.index');
    Route::get('/financeiro/create', [FinanceiroController::class, 'create'])->name('financeiro.create');
    Route::post('/financeiro', [FinanceiroController::class, 'store'])->name('financeiro.store');
    Route::get('/financeiro/{id}/edit', [FinanceiroController::class, 'edit'])->name('financeiro.edit');
    Route::put('/financeiro/{id}', [FinanceiroController::class, 'update'])->name('financeiro.update');
    Route::delete('/financeiro/{id}', [FinanceiroController::class, 'destroy'])->name('financeiro.destroy');

   // Rotas de PDF (estáticas primeiro)
    Route::get('/financeiro/pdf', [FinanceiroController::class, 'gerarPDFGeral'])->name('financeiro.pdfGeral');
    Route::get('/financeiro/{id}/pdf', [FinanceiroController::class, 'gerarPDFDetalhes'])->name('financeiro.pdfDetalhes');


     // Página do formulário de pesquisa financeira
    Route::get('/financeiro/pesquisa', [FinanceiroController::class, 'formPesquisa'])->name('financeiro.formPesquisa');
    
    // Resultados da pesquisa financeira
    Route::get('/financeiro/resultados', [FinanceiroController::class, 'resultadoPesquisa'])->name('financeiro.resultadoPesquisa');

    // Gera PDF da pesquisa filtrada
    Route::get('/financeiro/pdf/pesquisa', [FinanceiroController::class, 'gerarPDFPesquisa'])->name('financeiro.pdfPesquisa');

    // Rotas CRUD ou show
    Route::get('/financeiro/{id}', [FinanceiroController::class, 'show'])->name('financeiro.show');


    

});




require __DIR__.'/auth.php';
