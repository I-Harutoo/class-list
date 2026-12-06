<?php

use App\Http\Controllers\TimetableEntryController;
use Illuminate\Support\Facades\Route;

Route::get('/entries/create', [TimetableEntryController::class, 'create'])->name('entries.create');
Route::post('/entries', [TimetableEntryController::class, 'store'])->name('entries.store');
Route::get('/entries', [TimetableEntryController::class, 'index'])->name('entries.index');
