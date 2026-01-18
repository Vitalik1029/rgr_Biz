<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Создание заказа</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf

                    <!-- Клиент -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Клиент</label>
                        <select name="client_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->car_model }})</option>
                            @endforeach
                        </select>
                        @error('client_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Мастер -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Мастер</label>
                        <select name="mechanic_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @foreach($mechanics as $mechanic)
                                <option value="{{ $mechanic->id }}">{{ $mechanic->name }} ({{ $mechanic->specialization }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Услуги (Множественный выбор) -->
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Услуги (Зажмите Ctrl для выбора нескольких)</label>
                        <select name="services[]" multiple class="block w-full h-40 rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">
                                    {{ $service->name }} — {{ $service->price }} ₽ ({{ $service->duration_minutes }} мин)
                                </option>
                            @endforeach
                        </select>
                        @error('services') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end">
                        <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">Отмена</a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Оформить заказ
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>