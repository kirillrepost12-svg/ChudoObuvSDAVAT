<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('История заказов') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 mb-4 rounded-md">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($orders->isEmpty())
                    <p class="text-gray-500 text-center">У вас пока нет заказов.</p>
                @else
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">№ Заказа</th>
                                <th class="py-2">Дата</th>
                                <th class="py-2">Сумма</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr class="border-b">
                                    <td class="py-4">{{ $order->id }}</td>
                                    <td class="py-4">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                    <td class="py-4">{{ number_format($order->total, 2, ',', ' ') }} ₽</td>
                                    <td class="py-4 text-right">
                                        <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:underline">Состав заказа</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $orders->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>