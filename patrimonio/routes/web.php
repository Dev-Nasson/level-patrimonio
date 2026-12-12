<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AccessLogController;
use App\Http\Controllers\DashboardController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {

    // Logout deve estar sempre disponível (mesmo para quem não tem permissões)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Página "Sem Permissão" (após login)
    Route::get('/sem-permissao', function () {
        return view('pages.no-permission', ['hideSidebar' => true]);
    })->name('no-permission');


    Route::get('/perfil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/acessos', [AccessLogController::class, 'index'])->name('access-logs.index');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // A partir daqui, só entra quem tem pelo menos 1 permissão (SuperAdmin passa sempre)
    Route::middleware('acl.any')->group(function () {

        // Usuários
        require __DIR__ . '/usuarios.php';

        // ACL
        require __DIR__ . '/acl.php';

        // Património
        require __DIR__ . '/patrimonio.php';

    });
});
