<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FamilyController;

Route::redirect('/', '/customers');

Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::get('/customers/{id}', [CustomerController::class, 'show'])->name('customers.show');
Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');

Route::post('/customers/{customerId}/families', [FamilyController::class,'store'])->name('families.store');
Route::put('/customers/{customerId}/families/{familyId}', [FamilyController::class,'update'])->name('families.update');
Route::delete('/customers/{customerId}/families/{familyId}', [FamilyController::class,'destroy'])->name('families.destroy');
