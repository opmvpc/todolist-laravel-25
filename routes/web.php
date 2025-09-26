<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect("/todo");
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get("/todo", [TodoController::class, "index"])->name("todo.index");
    Route::post("/todo", [TodoController::class, "store"])->name("todo.store");
    Route::post("/todo/{id}", [TodoController::class, "toggleAsDone"])->name("todo.toggle");
    Route::delete("/todo/{id}", [TodoController::class, "destroy"])->name("todo.delete");
});

require __DIR__ . '/auth.php';
