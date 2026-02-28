<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\EmailLogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TemplateController;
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





Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/', [HomeController::class, 'index'])
        ->name('dashboard');

    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');

    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');

    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');

    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');

    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');

    Route::get('/customers/delete/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

    Route::get('/customers/import/form', [CustomerController::class, 'importForm'])->name('customers.import.form');

    Route::post('/customers/import', [CustomerController::class, 'import'])->name('customers.import');

    Route::get('/export/customers', [CustomerController::class, 'export'])->name('customers.export');

    Route::resource('templates', TemplateController::class);

    
    Route::post('/send-email', [EmailController::class, 'send'])->name('emails.send');
});

// Email logs routes 

Route::prefix('email-logs')->name('email-logs.')->group(function () {
    Route::get('/', [EmailLogController::class, 'index'])->name('index');
    Route::get('/{emailLog}', [EmailLogController::class, 'show'])->name('show');
    Route::post('/{emailLog}/retry', [EmailLogController::class, 'retry'])->name('retry');
})->middleware(['auth', 'verified']);







require __DIR__ . '/auth.php';
