<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ClientController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('admin', except: ['index']),
        ];
    }

    public function index()
    {
        $clients = Client::latest()->paginate(10);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'min:6', 'max:20', 'regex:/^[\d\+\-\(\)\s]*$/'],
            'car_model' => 'required|string|max:255',
        ], [
            'name.required' => 'Поле ФИО обязательно для заполнения.',
            'phone.required' => 'Укажите телефон.',
            'phone.regex' => 'Телефон содержит недопустимые символы.',
            'car_model.required' => 'Укажите модель автомобиля.',
        ]);

        Client::create($validated);
        return redirect()->route('clients.index')->with('success', 'Клиент создан');
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'min:6', 'max:20', 'regex:/^[\d\+\-\(\)\s]*$/'],
            'car_model' => 'required|string|max:255',
        ], [
            'name.required' => 'Поле ФИО обязательно для заполнения.',
            'phone.required' => 'Укажите телефон.',
            'phone.regex' => 'Телефон содержит недопустимые символы.',
            'car_model.required' => 'Укажите модель автомобиля.',
        ]);

        $client->update($validated);
        return redirect()->route('clients.index')->with('success', 'Клиент обновлен');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Клиент удален');
    }
}