<?php

use App\Http\Controllers\BooksController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BooksController::class, 'index'])->name('book.index');

Route::post('/actualizar', [BooksController::class, 'update'])->name('book.update');

Route::post('/guardar', [BooksController::class, 'create'])->name('book.create');

Route::get('/editar/{id}', [BooksController::class, 'edit'])->name('book.edit');

Route::get('/eliminar/{id}', [BooksController::class, 'delete'])->name('book.delete');

