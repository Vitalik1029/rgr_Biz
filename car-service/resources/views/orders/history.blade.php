<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">История обслуживания</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-700">Выполненные заказы</h3>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Клиент / Авто</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Услуги</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Итого</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($orders as $order)
                        <tr>
                            <td class="px-6 py-4">{{ $order->id }}</td>
                            <td class="px-6 py-4">{{ $order->updated_at->format('d.m.Y H:i') }}</td>
                            <td class="px-6 py-4">
                                {{ $order->client->name }} <br>
                                <span class="text-xs text-gray-500">{{ $order->client->car_model }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @foreach($order->services as $service)
                                    <span class="bg-gray-100 px-2 py-1 rounded text-xs">{{ $service->name }}</span>
                                @endforeach
                            </td>
                            <td class="px-6 py-4 font-bold text-green-600">{{ $order->total_cost }} ₽</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $orders->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>