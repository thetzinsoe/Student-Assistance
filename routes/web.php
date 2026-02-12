<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudyNoteController;

Route::get('/', [StudyNoteController::class, 'index'])->name('home');
Route::post('/notes', [StudyNoteController::class, 'store'])->name('notes.store');
Route::post('/chat', [StudyNoteController::class, 'chat'])->name('chat');
