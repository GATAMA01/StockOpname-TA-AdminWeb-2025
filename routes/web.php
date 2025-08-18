<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\StockOpnameAdminController;

/*
|--------------------------------------------------------------------------
| Auth Routes (Login & Logout)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Redirect Root to Login
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Protected Routes (Hanya bisa diakses jika sudah login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Item / Barang
    |--------------------------------------------------------------------------
    */
    Route::get('/items/import', [ItemController::class, 'showImportForm'])->name('items.import.form');
    Route::post('/items/import', [ItemController::class, 'import'])->name('items.import');
    Route::resource('items', ItemController::class);

    /*
    |--------------------------------------------------------------------------
    | Stock Opname (Untuk User Biasa)
    |--------------------------------------------------------------------------
    */
    Route::get('/stock-opname', [StockOpnameController::class, 'index'])->name('stock-opname.index');

    /*
    |--------------------------------------------------------------------------
    | Stock Opname (Untuk Admin)
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/stock-opname', [StockOpnameAdminController::class, 'index'])->name('admin.stock-opname.index');

    // Finalisasi batch opname (update stock)
    Route::post('/stock-opname/finalize/{batchId}', [StockOpnameController::class, 'finalizeBatch'])->name('stock-opname.finalize');

    // Hapus seluruh batch
    Route::delete('/stock-opname/batch/{batchId}', [StockOpnameAdminController::class, 'destroyBatch'])->name('stock-opname.delete-batch');

    // Lihat detail batch
    Route::get('/stock-opname/batch/{batchId}', [StockOpnameAdminController::class, 'show'])->name('stock-opname.show');

    // Simpan perubahan item dalam batch
    Route::post('/stock-opname/batch/{batchId}/update', [StockOpnameAdminController::class, 'update'])->name('stock-opname.update');

    /*
    |--------------------------------------------------------------------------
    | Export PDF
    |--------------------------------------------------------------------------
    */
    Route::get('/stock-opname/export/{batchId}', [StockOpnameAdminController::class, 'exportPDF'])->name('stock-opname.export');
    Route::get('/stock-opname/export', [StockOpnameAdminController::class, 'exportPage'])->name('stock-opname.export-page');

    /*
    |--------------------------------------------------------------------------
    | User Management
    |--------------------------------------------------------------------------
    */
    Route::resource('users', UserController::class);
    
    
    /*
    |--------------------------------------------------------------------------
    | Data Master (Kategori, Satuan, Lokasi)
    |--------------------------------------------------------------------------
    */
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    Route::resource('units', \App\Http\Controllers\UnitController::class);
    Route::resource('locations', \App\Http\Controllers\LocationController::class);


    /*
    |--------------------------------------------------------------------------
    | Admin Section
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
    });

    
     /*
    |--------------------------------------------------------------------------
    | Master Data
    |--------------------------------------------------------------------------
    */

    Route::get('/master-data', function () {
    return view('master-data.index');
})->name('master-data.index');

});
