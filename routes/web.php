<?php

use App\Http\Controllers\AutorController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Symfony\Component\HttpFoundation\Request;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

//Route::get('/estudo', function(){
    //return Inertia::render('Estudo', ['nome' => 'João']);});


Route::get('/inicio', [AutorController::class, 'index']) -> name('Página inicial');


Route::middleware('auth')->group(function () {
    //Não permite que pessoa não cadastradas entrem no dashboard e no logout

    Route::inertia('/dashBoard', 'DashBoard') -> name('dashBoard');

    Route::post('/logout', [AutorController::class, 'logout'])->name('logout');

    Route::delete('/user/{user}', [AutorController::class, 'destroy'])->name('users.destroy');

    Route::get('/user/{user}/edit', [AutorController::class, 'edit'])->name('users.edit');

    Route::put('/user/{user}', [AutorController::class, 'update'])->name('users.update');

});

Route::middleware('guest')->group(function () {

    Route::inertia('/registro', 'Registro') -> name('registro');
    Route::post('/registro', [AutorController::class, 'registro']);

    Route::inertia('/login', 'Login') -> name('login');
    Route::post('/login', [AutorController::class, 'login']);

});

require __DIR__.'/settings.php';
