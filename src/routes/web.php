<?php

use App\Http\Controllers\TimetableEntryController;
use Illuminate\Support\Facades\Route;

Route::get('/entries/create', [TimetableEntryController::class, 'create'])->name('entries.create');
Route::post('/entries', [TimetableEntryController::class, 'store'])->name('entries.store');
Route::get('/entries', [TimetableEntryController::class, 'index'])->name('entries.index');
Route::get('/entries/{id}/edit', [TimetableEntryController::class, 'edit'])->name('entries.edit');
Route::put('/entries/{id}', [TimetableEntryController::class, 'update'])->name('entries.update');
Route::delete('/entries/{id}', [TimetableEntryController::class, 'destroy'])->name('entries.destroy');
Route::delete('/entries/{id}', [TimetableEntryController::class, 'destroy'])->name('entries.destroy');