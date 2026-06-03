<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpacecraftController;

// Перенаправляем главную страницу сразу на наш реестр
Route::get('/', function () {
    return redirect('/spacecrafts');
});

// Маршрут для отображения списка (Шаг 7)
Route::get('/spacecrafts', [SpacecraftController::class, 'index']);

// Маршрут для добавления объекта (Шаг 10)
Route::post('/spacecrafts', [SpacecraftController::class, 'store']);

// Маршрут для удаления объекта (Шаг 10)
Route::delete('/spacecrafts/{id}', [SpacecraftController::class, 'destroy']);