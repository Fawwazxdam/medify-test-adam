<?php

use App\Http\Controllers\CategoryItemsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasterItemsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/master-items', [MasterItemsController::class, 'index']);
Route::get('/master-items/search', [MasterItemsController::class, 'search']);
Route::get('/master-items/export-excel', [MasterItemsController::class, 'exportExcel']);
Route::get('/master-items/form/{method}/{id?}', [MasterItemsController::class, 'formView']);
Route::post('/master-items/form/{method}/{id?}', [MasterItemsController::class, 'formSubmit']);

Route::get('/master-items/view/{kode}', [MasterItemsController::class, 'singleView']);
Route::get('/master-items/export-pdf/{kode}', [MasterItemsController::class, 'exportPdf']);
Route::get('/master-items/download-pdf/{kode}', [MasterItemsController::class, 'downloadPdf']);
Route::get('/master-items/delete/{id}', [MasterItemsController::class, 'delete']);

Route::get('/master-items/update-random-data', [MasterItemsController::class, 'updateRandomData']);

Route::get('/category-items', [CategoryItemsController::class, 'index']);
Route::get('/category-items/search', [CategoryItemsController::class, 'search']);
Route::get('/category-items/form/{method}/{id?}', [CategoryItemsController::class, 'formView']);
Route::post('/category-items/form/{method}/{id?}', [CategoryItemsController::class, 'formSubmit']);
Route::get('/category-items/delete/{id}', [CategoryItemsController::class, 'delete']);
Route::get('/category-items/view/{id}', [CategoryItemsController::class, 'singleView']);
Route::get('/category-items/export-pdf/{id}', [CategoryItemsController::class, 'exportPdf']);
Route::get('/category-items/download-pdf/{id}', [CategoryItemsController::class, 'downloadPdf']);
