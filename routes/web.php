<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('index');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])
    ->name('admin.index')
    ->middleware(['auth','profesor']);
//usuarios
Route::get('/admin/usuarios', [App\Http\Controllers\UsuarioController::class, 'index'])->name('admin.usuarios.index')->middleware(middleware:'auth');
Route::get('/admin/usuarios/create', [App\Http\Controllers\UsuarioController::class, 'create'])->name('admin.usuarios.create')->middleware(middleware:'auth');
Route::post('/admin/usuarios/create', [App\Http\Controllers\UsuarioController::class, 'store'])->name('admin.usuarios.store')->middleware(middleware:'auth');
Route::get('/admin/usuarios/{id}/edit', [App\Http\Controllers\UsuarioController::class, 'edit'])->name('admin.usuarios.edit')->middleware(middleware:'auth');
Route::delete('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioController::class, 'destroy'])->name('admin.usuarios.destroy');
Route::put('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioController::class, 'update'])->name('admin.usuarios.update')->middleware(middleware:'auth');

Route::delete('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioController::class, 'destroy'])->name('admin.usuarios.destroy')->middleware(middleware:'auth');
//pacientes

Route::get('/admin/carreras', [App\Http\Controllers\CarreraController::class, 'index'])->name('admin.carreras.index')->middleware(middleware:'auth');
Route::get('/admin/carreras/create', [App\Http\Controllers\CarreraController::class, 'create'])->name('admin.carreras.create')->middleware(middleware:'auth');
Route::post('/admin/carreras/create', [App\Http\Controllers\CarreraController::class, 'store'])->name('admin.carreras.store')->middleware(middleware:'auth');
Route::get('/admin/carreras/{id}', [App\Http\Controllers\CarreraController::class, 'show'])->name('admin.carreras.show')->middleware(middleware:'auth');
Route::get('/admin/carreras/{id}/edit', [App\Http\Controllers\CarreraController::class, 'edit'])->name('admin.carreras.edit')->middleware(middleware:'auth');
Route::put('/admin/carreras/{id}', [App\Http\Controllers\CarreraController::class, 'update'])->name('admin.carreras.update')->middleware(middleware:'auth');
Route::get('/admin/carreras/{id}/confirm-delete', [App\Http\Controllers\CarreraController::class, 'confirmDelete'])->name('admin.carreras.confirmDelete')->middleware(middleware:'auth');
Route::delete('/admin/carreras/{id}', [App\Http\Controllers\CarreraController::class, 'destroy'])->name('admin.carreras.destroy')->middleware(middleware:'auth');
Route::get('/admin/materiales', [App\Http\Controllers\MaterialController::class, 'index'])->name('admin.materiales.index')->middleware(middleware:'auth');
Route::get('/admin/materiales/create', [App\Http\Controllers\MaterialController::class, 'create'])->name('admin.materiales.create')->middleware(middleware:'auth');
Route::post('/admin/materiales/create', [App\Http\Controllers\MaterialController::class, 'store'])->name('admin.materiales.store')->middleware(middleware:'auth');
Route::get('/admin/materiales/{id}', [App\Http\Controllers\MaterialController::class, 'show'])->name('admin.materiales.show')->middleware(middleware:'auth');
Route::get('/admin/materiales/{id}/edit', [App\Http\Controllers\MaterialController::class, 'edit'])->name('admin.materiales.edit')->middleware(middleware:'auth');
Route::put('/admin/materiales/{id}', [App\Http\Controllers\MaterialController::class, 'update'])->name('admin.materiales.update')->middleware(middleware:'auth');
Route::get('/admin/materiales/{id}/confirm-delete', [App\Http\Controllers\MaterialController::class, 'confirmDelete'])->name('admin.materiales.confirmDelete')->middleware(middleware:'auth');
Route::delete('/admin/materiales/{id}', [App\Http\Controllers\MaterialController::class, 'destroy'])->name('admin.materiales.destroy')->middleware(middleware:'auth');

//alumno ingresa
Route::get('/alumno', [App\Http\Controllers\AlumnoController::class, 'index'])
    ->name('alumno.index')
    ->middleware('auth');
