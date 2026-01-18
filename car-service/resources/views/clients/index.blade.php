<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Клиенты</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            <!-- Шапка с кнопкой добавления (Скрыта для обычных) -->
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-800">Список клиентов</h3>
                
                @if(auth()->user()->is_admin)
                    <a href="{{ route('clients.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Добавить клиента
                    </a>
                @endif
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-xs font-semibold">
                            <th class="py-3 px-4">Имя</th>
                            <th class="py-3 px-4">Телефон</th>
                            <th class="py-3 px-4">Авто</th>
                            <th class="py-3 px-4 text-right">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        @foreach($clients as $client)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium">{{ $client->name }}</td>
                            <td class="py-3 px-4">{{ $client->phone }}</td>
                            <td class="py-3 px-4">{{ $client->car_model }}</td>
                            <td class="py-3 px-4 text-right">
                                <!-- Кнопки действий (Скрыты для обычных) -->
                                @if(auth()->user()->is_admin)
                                <div class="flex items-center justify-end gap-3">
                                    <!-- Иконка Редактировать -->
                                    <a href="{{ route('clients.edit', $client) }}" class="text-gray-500 hover:text-blue-600 transition" title="Редактировать">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>
                                    
                                    <!-- Иконка Удалить -->
                                    <form action="{{ route('clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Удалить клиента?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-gray-500 hover:text-red-600 transition" title="Удалить">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $clients->links() }}</div>
        </div>
    </div></div>
</x-app-layout>