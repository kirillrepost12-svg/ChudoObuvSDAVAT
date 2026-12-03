<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Управление заказами') }}
            </h2>
            <a href="{{ route('orders.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm">
                Создать заказ
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 mb-4 rounded-md">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">№</th>
                            <th class="py-2">Дата</th>
                            <th class="py-2">Клиент</th>
                            <th class="py-2">Сумма</th>
                            <th class="py-2 text-right">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr class="border-b">
                                <td class="py-4">{{ $order->id }}</td>
                                <td class="py-4">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                <td class="py-4">{{ $order->client_surname }} {{ $order->client_name }} {{ $order->client_patronymic }}</td>
                                <td class="py-4">{{ number_format($order->total, 2, ',', ' ') }} ₽</td>
                                <td class="py-4 text-right">
                                    <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:underline mr-2">Состав</a>
                                    
                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('orders.edit', $order) }}" class="text-yellow-600 hover:underline mr-2">Изменить</a>
                                    @endif

                                    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="inline-block" onsubmit="return confirm('Удалить заказ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $orders->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>