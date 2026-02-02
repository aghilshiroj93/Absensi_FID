<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('dashboard.index');
})->name('dashboard');

Route::post('/karyawan', [KaryawanController::class, 'store'])
    ->middleware('permission:karyawan.create');

Route::get('/karyawan', [KaryawanController::class, 'index'])
    ->middleware('permission:karyawan.read');

Route::delete('/karyawan/{id}', [KaryawanController::class, 'destroy'])
    ->middleware('permission:karyawan.delete');

    use App\Http\Controllers\RbacController;

Route::get('/rbac', [RbacController::class, 'index'])->name('rbac.index');
Route::post('/rbac/update', [RbacController::class, 'update'])->name('rbac.update');

