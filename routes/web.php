<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\IncomingItemController;
use App\Http\Controllers\OutgoingItemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

Route::resource('employees', EmployeeController::class);
Route::resource('items', ItemController::class);
Route::resource('categories', CategoryController::class)->except(['show']);
Route::resource('incoming', IncomingItemController::class)
    ->parameters(['incoming' => 'incomingItem']);
Route::resource('outgoing', OutgoingItemController::class)
    ->parameters(['outgoing' => 'outgoingItem']);
Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('reports/incoming/pdf', [ReportController::class, 'incomingPdf'])->name('reports.incoming.pdf');
Route::get('reports/outgoing/pdf', [ReportController::class, 'outgoingPdf'])->name('reports.outgoing.pdf');
