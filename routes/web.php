<?php

use App\Http\Controllers\PerawatanController;
use Illuminate\Support\Facades\Route;

Route::match(['get', 'post'], '/', [PerawatanController::class, 'index'])->name('perawatan.index');
Route::get('/export-csv', [PerawatanController::class, 'exportCsv'])->name('perawatan.export');