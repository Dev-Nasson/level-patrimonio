<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Usuários
|--------------------------------------------------------------------------
| CRUD completo no padrão resource, seguindo o modelo dos outros cadastros.
| - GET /usuarios (view ou JSON)
| - POST /usuarios (JSON)
| - GET /usuarios/{user} (JSON - detalhes/edição)
| - PUT /usuarios/{user} (JSON)
| - DELETE /usuarios/{user} (JSON)
*/

Route::resource('usuarios', UserController::class)
    ->parameters(['usuarios' => 'user'])
    ->names([
        'index' => 'users.index',
        'store' => 'users.store',
        'show' => 'users.show',
        'update' => 'users.update',
        'destroy' => 'users.destroy',
    ])
    ->only(['index', 'store', 'show', 'update', 'destroy']);
