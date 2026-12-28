<?php

use App\Http\Controllers\Administrator_Client_Controller;
use App\Http\Controllers\Administrator_Serve_Controller;
use App\Http\Controllers\AuthController;
use App\Services\AdministratorClientAccess;
use App\Services\AdministratorServeAccess;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function (AdministratorServeAccess $serveAccess, AdministratorClientAccess $clientAccess) {
    $user = Auth::user();

    if ($user && $serveAccess->allows($user->getAuthIdentifier())) {
        return redirect()->route('administrator_serve.home');
    }

    if ($user && $clientAccess->companyFor($user)) {
        return redirect()->route('administrator_client.home');
    }

    return view('pages.landing.index');
})->name('home');

Route::get('/login', [AuthController::class, 'index_login'])->name('login');
Route::post('/login', [AuthController::class, 'store_login'])->name('login.store');
Route::get('/register', [AuthController::class, 'index_register'])->name('register');
Route::post('/register', [AuthController::class, 'store_register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'administrator.serve'])
    ->prefix('/administrator-serve')
    ->name('administrator_serve.')
    ->group(function () {
        Route::get('/', [Administrator_Serve_Controller::class, 'index_home'])->name('home');
        Route::get('/perusahaan', [Administrator_Serve_Controller::class, 'index_perusahaan'])->name('perusahaan');
        Route::patch('/perusahaan/{perusahaan}/status', [Administrator_Serve_Controller::class, 'update_status_operasional'])->name('perusahaan.status');
        Route::get('/users', [Administrator_Serve_Controller::class, 'index_user'])->name('users');
        Route::get('/role', [Administrator_Serve_Controller::class, 'index_role'])->name('role');
    });

Route::middleware(['auth', 'administrator.client'])
    ->prefix('/administrator-client')
    ->name('administrator_client.')
    ->group(function () {
        Route::get('/', [Administrator_Client_Controller::class, 'index_home'])->name('home');
        Route::get('/perusahaan', [Administrator_Client_Controller::class, 'index_perusahaan'])->name('perusahaan');
        Route::get('/users', [Administrator_Client_Controller::class, 'index_user'])->name('users');
        Route::get('/role', [Administrator_Client_Controller::class, 'index_role'])->name('role');
        Route::get('/inventory/in', [Administrator_Client_Controller::class, 'in_index_inventory'])->name('inventory.in');
        Route::get('/inventory/out', [Administrator_Client_Controller::class, 'out_index_inventory'])->name('inventory.out');
        Route::get('/accounting', [Administrator_Client_Controller::class, 'index_accounting'])->name('accounting');
    });
