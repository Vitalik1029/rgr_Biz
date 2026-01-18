<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ServiceController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('admin', except: ['index']),
        ];
    }

    public function index()
    {
        $services = Service::latest()->paginate(10);
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1|max:1440',
        ], [
            'name.required' => 'Название услуги обязательно.',
            'price.required' => 'Укажите цену.',
            'price.numeric' => 'Цена должна быть числом.',
            'price.min' => 'Цена не может быть отрицательной.',
            'duration_minutes.required' => 'Укажите время выполнения.',
            'duration_minutes.integer' => 'Минуты должны быть целым числом.',
        ]);

        Service::create($validated);
        return redirect()->route('services.index')->with('success', 'Услуга создана');
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1|max:1440',
        ], [
            'name.required' => 'Название услуги обязательно.',
            'price.required' => 'Укажите цену.',
            'price.numeric' => 'Цена должна быть числом.',
            'price.min' => 'Цена не может быть отрицательной.',
            'duration_minutes.required' => 'Укажите время выполнения.',
            'duration_minutes.integer' => 'Минуты должны быть целым числом.',
        ]);

        $service->update($validated);
        return redirect()->route('services.index')->with('success', 'Услуга обновлена');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Услуга удалена');
    }
}