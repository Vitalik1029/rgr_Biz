<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Редактировать клиента</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('clients.update', $client) }}" method="POST">
                    @csrf @method('PUT')
                    
                    <!-- Имя -->
                    <div class="mb-4">
                        <label class="block font-bold mb-2 text-gray-700">ФИО Клиента</label>
                        <input type="text" name="name" value="{{ old('name', $client->name) }}" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Телефон -->
                    <div class="mb-4">
                        <label class="block font-bold mb-2 text-gray-700">Телефон</label>
                        <input type="text" name="phone" value="{{ old('phone', $client->phone) }}" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Авто -->
                    <div class="mb-6">
                        <label class="block font-bold mb-2 text-gray-700">Автомобиль</label>
                        <input type="text" name="car_model" value="{{ old('car_model', $client->car_model) }}" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('car_model') border-red-500 @enderror">
                        @error('car_model')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('clients.index') }}" class="text-gray-600 hover:text-gray-900">Отмена</a>
                        <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Обновить
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>