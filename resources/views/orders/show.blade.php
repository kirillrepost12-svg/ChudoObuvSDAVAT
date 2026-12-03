<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Заказ №') }} {{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <p><strong>Дата:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
                <p><strong>Клиент:</strong> {{ $order->client_surname }} {{ $order->client_name }} {{ $order->client_patronymic }}</p>
                <p><strong>Сумма:</strong> {{ number_format($order->total, 2, ',', ' ') }} ₽</p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-bold text-lg mb-4">Состав заказа</h3>
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Товар</th>
                            <th class="py-2">Размер</th>
                            <th class="py-2">Кол-во</th>
                            <th class="py-2">Цена за ед.</th>
                            <th class="py-2">Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr class="border-b">
                                <td class="py-4">{{ $item->productSize->product->title }}</td>
                                <td class="py-4">{{ $item->productSize->size->value }}</td>
                                <td class="py-4">{{ $item->quantity }}</td>
                                <td class="py-4">{{ number_format($item->price, 2, ',', ' ') }} ₽</td>
                                <td class="py-4">{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} ₽</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6">
                <a href="{{ auth()->user()->role === 'user' ? route('profile.orders') : route('orders.index') }}" class="text-blue-600 hover:underline">← Назад к списку заказов</a>
            </div>
        </div>
    </div>
</x-app-layout>