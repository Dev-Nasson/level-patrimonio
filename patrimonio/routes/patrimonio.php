<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\SubcategoriaController;
use App\Http\Controllers\AtivoController;
use App\Http\Controllers\MarcaModeloController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ModeloController;
use App\Http\Controllers\PoloController;
use App\Http\Controllers\FuncaoController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\AreaPorPoloController;
use App\Http\Controllers\FornecedoreController;
use App\Http\Controllers\MovimentacoeController;
use App\Http\Controllers\RentabilizacaoController;
use App\Http\Controllers\RacionalizacaoController;
use App\Http\Controllers\ProgramaController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\Select2Controller;



Route::get('select2/{resource}', [Select2Controller::class, 'options'])
    ->whereIn('resource', [
        'categorias',
        'subcategorias',
        'marcas',
        'modelos',
        'areas',
        'areas-polo',
        'fornecedores',
        'responsaveis',
        'ativos',
    ])
    ->name('select2.options');

Route::resource('ativos', AtivoController::class)
->only(['index','store','show','edit','create','update','destroy']);

Route::resource('marcarmodelos', MarcaModeloController::class)
->only(['index','store','show','update','destroy']);

// Route::resource('categorias', CategoriaController::class);
Route::resource('categorias', CategoriaController::class)
->only(['index','store','show','update','destroy']);


Route::resource('subcategorias', SubcategoriaController::class)
->only(['index','store','show','update','destroy']);

/* Marcas */
Route::resource('marcas', MarcaController::class)
->only(['index','store','show','update','destroy']);

/* Modelos */
Route::resource('modelos', ModeloController::class)
->only(['index','store','show','update','destroy']);


/* Polos */
Route::resource('polos', PoloController::class)
->only(['index','store','show','update','destroy']);

/* Area */
Route::resource('areas', AreaController::class)
->only(['index','store','show','update','destroy']);

Route::resource('areas-por-polo', AreaPorPoloController::class)
->parameters(['areas-por-polo' => 'areasPorPolo'])
->only(['index','store','show','update','destroy']);

/* Fornecedores */
Route::resource('fornecedores', FornecedoreController::class)
->only(['index','store','show','update','destroy']);


/* Movimentação */
Route::resource('movimentacaos', MovimentacoeController::class)
->only(['index','store','show','update','destroy']);


/* Rentabilização */
Route::resource('rentabilizacaos', RentabilizacaoController::class)
->only(['index','store','show','update','destroy']);


/* Racionalizacaos */
Route::resource('racionalizacaos', RacionalizacaoController::class)
->only(['index','store','show','update','destroy']);

/* Programas */
Route::resource('programas', ProgramaController::class)
->only(['index','store','show','update','destroy']);


/* Registro de Compras */
// Route::resource('compras', CompraController::class)
// ->only(['index','store','show','update','destroy']);
// Route::get('compras/form-data', [CompraController::class, 'formData'])->name('compras.formData');
// Registro de Compras  (web.php)

// ✅ 1) tem que vir ANTES do resource
Route::get('compras/form-data', [CompraController::class, 'formData'])
    ->name('compras.formData');


// ✅ 2) restringe /compras/{compra} para aceitar apenas números
Route::resource('compras', CompraController::class)
    ->only(['index','store','show','update','destroy'])
    ->where(['compra' => '[0-9]+']);


// Route::resource('compras', CompraController::class)
//     ->only(['index','store','show','update','destroy']);

/* Funções */
// Route::resource('funcaos', FuncaoController::class)
// ->only(['index','store','show','update','destroy']);

// Route::resource('funcoes', FuncaoController::class)
//     ->only(['index', 'store', 'update', 'destroy']);

// Route::resource('funcoes', FuncaoController::class)
//     ->only(['index', 'store', 'update', 'destroy']);


Route::resource('funcaos', FuncaoController::class)
    ->only(['index', 'store', 'update', 'destroy']);


Route::get('relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');
Route::get('relatorios/pdf', [RelatorioController::class, 'pdf'])->name('relatorios.pdf');

Route::get('/tabela', function () {
    return view('pages.tabela.index');
})->name('tabela.index');



