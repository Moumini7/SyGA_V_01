<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\StructureController;
use App\Http\Controllers\DomaineController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\HistoireController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\StructureFormeeController;
use App\Http\Controllers\SuiviController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\AccompagnementController;

use App\Livewire\StatRechStructures;
use App\Livewire\Compteur;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/statistiques/recherche-structures', StatRechStructures::class)->middleware('auth')->name('statistiques.recherche.structures');


Route::get('/compteur', Compteur::class);

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/parametres', function () {
    return view('parametres');
})->name('parametres');

Route::get('/statistiques', function () {
    return view('statistiques');
})->name('statistiques');

Auth::routes();

// CRUD sécurisé des structures
Route::get('/structures', [StructureController::class, 'index'])->name('structures.index')->middleware('auth');
Route::get('/structures/create', [StructureController::class, 'create'])->name('structures.create')->middleware('auth');
Route::post('/structures', [StructureController::class, 'store'])->name('structures.store')->middleware('auth');
Route::get('/structures/{id}', [StructureController::class, 'show'])->name('structures.show')->middleware('auth');
Route::get('/structures/{id}/edit', [StructureController::class, 'edit'])->name('structures.edit')->middleware('auth');
Route::put('/structures/{structure}', [StructureController::class, 'update'])->name('structures.update')->middleware('auth');
Route::delete('/structures/{id}', [StructureController::class, 'destroy'])->name('structures.destroy')->middleware('auth');



Route::get('/domaines', [DomaineController::class, 'index'])->name('domaines.index')->middleware('auth');
Route::get('/domaines/create', [DomaineController::class, 'create'])->name('domaines.create')->middleware('auth');
Route::post('/domaines', [DomaineController::class, 'store'])->name('domaines.store')->middleware('auth');
Route::get('/domaines/{id}', [DomaineController::class, 'show'])->name('domaines.show')->middleware('auth');
Route::get('/domaines/{id}/edit', [DomaineController::class, 'edit'])->name('domaines.edit')->middleware('auth');
Route::put('/domaines/{id}', [DomaineController::class, 'update'])->name('domaines.update')->middleware('auth');
Route::delete('/domaines/{id}', [DomaineController::class, 'destroy'])->name('domaines.destroy')->middleware('auth');


Route::middleware(['auth'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/users/profil', [UserController::class, 'editSelf'])->name('profil.edit');
    Route::post('/users/profil', [UserController::class, 'updateSelf'])->name('profil.update');
});

Route::get('/stats', [StatistiqueController::class, 'index'])->name('stats.index')->middleware(['auth', 'profil:Root']);




Route::get('/histoires/create', [HistoireController::class, 'create'])->name('histoires.create');
Route::post('/histoires/store', [HistoireController::class, 'store'])->name('histoires.store');

// Admin
Route::get('/histoires/index', [HistoireController::class, 'index'])->name('histoires.index');
Route::patch('/histoires/{id}/approuver', [HistoireController::class, 'approuver'])->name('histoires.approuver');


Route::prefix('structures-formees')->name('structures-formees.')->middleware('auth')->group(function () {
    Route::get('/', [StructureFormeeController::class, 'index'])->name('index');
    Route::get('/create', [StructureFormeeController::class, 'create'])->name('create');
    Route::post('/', [StructureFormeeController::class, 'store'])->name('store');
    Route::get('/{structureFormee}', [StructureFormeeController::class, 'show'])->name('show');
    Route::get('/{structureFormee}/edit', [StructureFormeeController::class, 'edit'])->name('edit');
    Route::put('/{structureFormee}', [StructureFormeeController::class, 'update'])->name('update');
    Route::delete('/{structureFormee}', [StructureFormeeController::class, 'destroy'])->name('destroy');
});


// Toutes les routes du module "suivis" protégées par l’authentification
Route::middleware(['auth'])->group(function () {
    Route::get('/suivis', [SuiviController::class, 'index'])->name('suivis.index');
    Route::get('/suivis/create', [SuiviController::class, 'create'])->name('suivis.create');
    // Enregistrement du suivi en base
    Route::post('/suivis', [SuiviController::class, 'store'])->name('suivis.store');
    Route::get('/suivis/{suivi}', [SuiviController::class, 'show'])->name('suivis.show');
    Route::get('/suivis/{suivi}/edit', [SuiviController::class, 'edit'])->name('suivis.edit');
    Route::put('/suivis/{suivi}', [SuiviController::class, 'update'])->name('suivis.update');
    Route::delete('/suivis/{suivi}', [SuiviController::class, 'destroy'])->name('suivis.destroy');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/programmes', [ProgrammeController::class, 'index'])->name('programmes.index');
    Route::get('/programmes/create', [ProgrammeController::class, 'create'])->name('programmes.create');
    Route::post('/programmes', [ProgrammeController::class, 'store'])->name('programmes.store');
    Route::get('/programmes/{programme}', [ProgrammeController::class, 'show'])->name('programmes.show');
    Route::get('/programmes/{programme}/edit', [ProgrammeController::class, 'edit'])->name('programmes.edit');
    Route::put('/programmes/{programme}', [ProgrammeController::class, 'update'])->name('programmes.update');
    Route::delete('/programmes/{programme}', [ProgrammeController::class, 'destroy'])->name('programmes.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/accompagnements', [AccompagnementController::class, 'index'])->name('accompagnements.index');
    Route::get('/accompagnements/create', [AccompagnementController::class, 'create'])->name('accompagnements.create');
    Route::post('/accompagnements', [AccompagnementController::class, 'store'])->name('accompagnements.store');
    Route::get('/accompagnements/{accompagnement}', [AccompagnementController::class, 'show'])->name('accompagnements.show');
    Route::get('/accompagnements/{accompagnement}/edit', [AccompagnementController::class, 'edit'])->name('accompagnements.edit');
    Route::put('/accompagnements/{accompagnement}', [AccompagnementController::class, 'update'])->name('accompagnements.update');
    Route::delete('/accompagnements/{accompagnement}', [AccompagnementController::class, 'destroy'])->name('accompagnements.destroy');
});