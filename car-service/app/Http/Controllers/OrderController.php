<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Client;
use App\Models\Mechanic;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class OrderController extends Controller
{
    public static function middleware(): array
    {
        return [
            // Разрешаем смотреть список и историю всем, остальное - только админу
            new Middleware('admin', except: ['index', 'history']),
        ];
    }

    // Список заказов
    public function index(Request $request)
    {
        $query = Order::with(['client', 'mechanic', 'services']);

        // Фильтрация по статусу
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Сортировка и пагинация
        $orders = $query->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // Форма создания
    public function create()
    {
        $clients = Client::all();
        $mechanics = Mechanic::all();
        $services = Service::all();
        return view('orders.create', compact('clients', 'mechanics', 'services'));
    }

    // Сохранение заказа
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'mechanic_id' => 'required|exists:mechanics,id',
            'services' => 'required|array',
            'services.*' => 'exists:services,id',
        ]);

        // 1. Создаем заказ
        $order = Order::create([
            'client_id' => $validated['client_id'],
            'mechanic_id' => $validated['mechanic_id'],
            'status' => 'new',
            'total_cost' => 0,
        ]);

        // 2. Привязываем услуги
        $order->services()->attach($validated['services']);

        // 3. Считаем стоимость через коллекции
        $total = Service::whereIn('id', $validated['services'])->sum('price');
        $order->update(['total_cost' => $total]);

        return redirect()->route('orders.index')->with('success', 'Заказ успешно создан!');
    }
    
    // Удаление
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Заказ удален');
    }

        // Добавить этот метод в конец класса OrderController
    public function history()
    {
        // Показываем только выполненные заказы (status = done)
        $orders = Order::with(['client', 'mechanic', 'services'])
            ->where('status', 'done')
            ->latest() // Сортировка: новые сверху
            ->paginate(10);

        return view('orders.history', compact('orders'));
    }
}