<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Управление автосервисом') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Список заказов</h3>
                    
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('orders.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            + Новый заказ
                        </a>
                    @endif
                </div>

                <!-- Фильтр -->
                <form method="GET" class="mb-6 flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Статус</label>
                        <select name="status" class="border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Все статусы</option>
                            <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Новые</option>
                            <option value="work" {{ request('status') == 'work' ? 'selected' : '' }}>В работе</option>
                            <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Готовые</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded text-sm hover:bg-gray-600">Фильтр</button>
                    <a href="{{ route('orders.index') }}" class="text-blue-500 py-2 text-sm">Сброс</a>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 uppercase text-xs font-semibold">
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Клиент</th>
                                <th class="px-6 py-3">Мастер</th>
                                <th class="px-6 py-3">Услуги</th>
                                <th class="px-6 py-3">Сумма</th>
                                <th class="px-6 py-3">Статус</th>
                                <th class="px-6 py-3 text-right">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach($orders as $order)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-6 py-4">{{ $order->id }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-medium">{{ $order->client->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $order->client->car_model }}</div>
                                </td>
                                <td class="px-6 py-4">{{ $order->mechanic->name }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @foreach($order->services as $service)
                                        <span class="inline-block bg-gray-100 rounded px-2 py-1 text-xs mb-1">
                                            {{ $service->name }}
                                        </span>
                                    @endforeach
                                </td>
                                <td class="px-6 py-4 font-bold">{{ number_format($order->total_cost, 0, '.', ' ') }} ₽</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $order->status == 'new' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if(auth()->user()->is_admin)
                                        <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Удалить?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-gray-500 hover:text-red-600 transition" title="Удалить">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>