<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class MechanicController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('admin', except: ['index']),
        ];
    }

    public function index()
    {
        $mechanics = Mechanic::latest()->paginate(10);
        return view('mechanics.index', compact('mechanics'));
    }

    public function create()
    {
        return view('mechanics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'schedule' => 'required|string|max:255',
        ], [
            'name.required' => 'Введите имя мастера.',
            'specialization.required' => 'Укажите специализацию.',
            'schedule.required' => 'Заполните график работы.',
        ]);

        Mechanic::create($validated);
        return redirect()->route('mechanics.index')->with('success', 'Мастер создан');
    }

    public function edit(Mechanic $mechanic)
    {
        return view('mechanics.edit', compact('mechanic'));
    }

    public function update(Request $request, Mechanic $mechanic)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'schedule' => 'required|string|max:255',
        ], [
            'name.required' => 'Введите имя мастера.',
            'specialization.required' => 'Укажите специализацию.',
            'schedule.required' => 'Заполните график работы.',
        ]);

        $mechanic->update($validated);
        return redirect()->route('mechanics.index')->with('success', 'Мастер обновлен');
    }

    public function destroy(Mechanic $mechanic)
    {
        $mechanic->delete();
        return redirect()->route('mechanics.index')->with('success', 'Мастер удален');
    }
}