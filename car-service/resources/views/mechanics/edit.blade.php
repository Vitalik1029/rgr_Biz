<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Редактировать мастера</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('mechanics.update', $mechanic) }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block font-bold mb-2 text-gray-700">ФИО Мастера</label>
                        <input type="text" name="name" value="{{ old('name', $mechanic->name) }}" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-500 @enderror">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2 text-gray-700">Специализация</label>
                        <input type="text" name="specialization" value="{{ old('specialization', $mechanic->specialization) }}" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('specialization') border-red-500 @enderror">
                        @error('specialization') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-bold mb-2 text-gray-700">График работы</label>
                        <input type="text" name="schedule" value="{{ old('schedule', $mechanic->schedule) }}" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('schedule') border-red-500 @enderror">
                        @error('schedule') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('mechanics.index') }}" class="text-gray-600 hover:text-gray-900">Отмена</a>
                        <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Обновить</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>