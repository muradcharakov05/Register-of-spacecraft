<?php

namespace App\Http\Controllers;

use App\Models\Spacecraft;
use Illuminate\Http\Request;

class SpacecraftController extends Controller
{
    // Вывод списка объектов
    public function index()
    {
        // Получаем все аппараты из БД, сортируя по дате добавления
        $spacecrafts = Spacecraft::latest()->get();
        return view('spacecrafts.index', compact('spacecrafts'));
    }

    // Создание нового объекта
    public function store(Request $request)
    {
        // Валидация данных (опционально, но рекомендуется)
        $request->validate([
            'name' => 'required',
            'mission_type' => 'required',
            'destination' => 'required',
        ]);

        // Создание записи
        Spacecraft::create([
            'name' => $request->name,
            'mission_type' => $request->mission_type,
            'destination' => $request->destination
        ]);

        return redirect('/spacecrafts');
    }

    // Удаление объекта
    public function destroy($id)
    {
        $spacecraft = Spacecraft::findOrFail($id);
        $spacecraft->delete();

        return redirect('/spacecrafts');
    }
}