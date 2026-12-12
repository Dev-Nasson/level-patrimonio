<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ACL\RoleController;
use App\Http\Controllers\ACL\PermissionController;

/*
|--------------------------------------------------------------------------
| ACL (Roles & Permissions)
|--------------------------------------------------------------------------
| Rotas REST (resource) + JSON para edição via modal (show)
*/

// PAPEIS (Roles)
Route::resource('papeis', RoleController::class)
    ->parameters(['papeis' => 'role'])
    ->names([
        'index' => 'roles.index',
        'store' => 'roles.store',
        'show' => 'roles.show',     // usado no fetch do modal
        'update' => 'roles.update',
        'destroy' => 'roles.destroy',
    ])
    ->only(['index', 'store', 'show', 'update', 'destroy']);

// PERMISSOES (Permissions)
Route::resource('permissoes', PermissionController::class)
    ->parameters(['permissoes' => 'permission'])
    ->names([
        'index' => 'permissions.index',
        'store' => 'permissions.store',
        'show' => 'permissions.show', // usado no fetch do modal
        'update' => 'permissions.update',
        'destroy' => 'permissions.destroy',
    ])
    ->only(['index', 'store', 'show', 'update', 'destroy']);
